<?php
$titulo_pagina = "Editar Jogo";
include("includes/header.php");
require_once("thumbnail_images.class.php");

// Todas as Categorias
$consulta_categoria = "SELECT * FROM Categoría_jogo ORDER BY category_name";
$resultado_categoria = mysqli_query($mysqli, $consulta_categoria);

$consulta_autor = "SELECT * FROM Autores_jogo ORDER BY author_name";
$resultado_autor = mysqli_query($mysqli, $consulta_autor);

$consulta = "SELECT * FROM Jogos WHERE id='" . $_GET['jogo_id'] . "'";
$resultado = mysqli_query($mysqli, $consulta);
$linha = mysqli_fetch_assoc($resultado);

if ($_GET['jogo_id'] != "") {
    $quantidade = $resultado->num_rows;
} else {
    $quantidade = 0;
}

if ($quantidade == 0) {
    $_SESSION['msg'] = "15";
    $_SESSION['class'] = 'erro';
    header("Location:add_jogo.php");
    exit;
}

if (isset($_POST['submit']) && PURCHASE == '') {

    $book_id = $_POST['book_id'];
    $exercise_file_type = $_POST['book_file_type'];

    // Obtendo dados sem escape inicial
    $book_title = $_POST['book_title'];
    $book_description = $_POST['book_description'];

    if (
        (!isset($_POST['cat_id']) || count($_POST['cat_id']) <= 0) ||
        empty(validate_input($_POST['aid'])) ||
        empty(validate_input($book_title)) ||
        empty(validate_input($book_description, true))
    ) {
        $_SESSION['msg'] = "11";
        $_SESSION['class'] = "error";
        header("Location:edit_jogo.php?book_id=" . $book_id);
        exit;
    }

    if ($exercise_file_type == 'server_url') {
        $url_arquivo_site = $_POST['book_file_server_url'];
    }
    if ($exercise_file_type == 'local') {
        if ($_FILES['book_file_local']['name'] != "") {
            $caminho = "uploads/"; // Defina o caminho da pasta
            $arquivo_local = rand(0, 99999) . "_" . str_replace(" ", "-", $_FILES['book_file_local']['name']);

            $tmp = $_FILES['book_file_local']['tmp_name'];
            move_uploaded_file($tmp, $caminho . $arquivo_local);

            $caminho_arquivo = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/uploads/';
            $url_arquivo_site = $caminho_arquivo . $arquivo_local;
        } else {
            $url_arquivo_site = $linha['book_file_url'];
        }
    }

    if ($exercise_file_type == 'ludo_educativo') {
        $ludo_url = $_POST['ludo_game_url'];
        // Extrair o ID do jogo da URL do Ludo Educativo
        if (preg_match('/\/embed\/([^\/]+)$/', $ludo_url, $matches)) {
            $game_id = $matches[1];
            $ludo_url = "https://www.ludoeducativo.com.br/pt/embed/" . $game_id;
            
            // Criar diretório jogos se não existir
            if (!file_exists('jogos')) {
                mkdir('jogos', 0777, true);
            }
            
            // Usar o nome do arquivo baseado no ID do jogo
            $html_filename = $game_id . '.html';
            
            // Verificar se o arquivo HTML já existe
            if (!file_exists('jogos/' . $html_filename)) {
                // Se for uma edição e o arquivo não existir, vamos criá-lo
                // Criar arquivo HTML simples apenas com o iframe
                $html_content = '<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $book_title . '</title>
    <style>
      body, html {
        margin: 0;
        padding: 0;
        background: #000;
        height: 100%;
        width: 100%;
        overflow: auto;
      }
      iframe {
        width: 100%;
        height: 100vh;
        border: none;
        min-height: 600px;
      }
      @media screen and (max-width: 768px) {
        iframe {
          height: 100vh;
          min-height: 400px;
        }
      }
    </style>
  </head>
  <body>
    <iframe src="' . $ludo_url . '" title="' . $book_title . '"></iframe>
  </body>
</html>';
                
                // Salvar arquivo HTML
                $html_path = 'jogos/' . $html_filename;
                file_put_contents($html_path, $html_content);
            }
            
            // Atualizar URL para apontar para o arquivo HTML local
            $url_arquivo_site = 'jogos/' . $html_filename;
        } else {
            $_SESSION['msg'] = "16";
            $_SESSION['class'] = 'error';
            header("Location:edit_jogo.php?jogo_id=" . $book_id);
            exit;
        }
    }

    if ($_FILES['book_cover_img']['name'] != "") {
        $nome_arquivo = str_replace(" ", "-", $_FILES['book_cover_img']['name']);
        // Garantir que a extensão seja .jpg
        $nome_arquivo = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $nome_arquivo);
        $imagem_capa_site = rand(0, 99999) . "_" . $nome_arquivo;

        // Imagem principal
        $caminho_img = 'images/' . $imagem_capa_site;
        $pic1 = compress_image($_FILES["book_cover_img"]["tmp_name"], $caminho_img, 80);

        // Miniatura
        $caminho_thumb = 'images/thumbs/' . $imagem_capa_site;
        $thumb_pic1 = create_thumb_image($caminho_img, $caminho_thumb, '250', '350');
    } else {
        $imagem_capa_site = $linha['book_cover_img'];
    }

    // Preparando dados para atualização
    $data = array(
        'cat_id'  =>  implode(',', $_POST['cat_id']),
        'aid'  =>  validate_input($_POST['aid']),
        'book_title'  =>  $book_title,
        'book_description'  =>  validate_input($book_description, true), // Preserva HTML e quebras de linha
        'book_cover_img'  =>  validate_input($imagem_capa_site),
        'book_file_type'  =>  validate_input($_POST['book_file_type']),
        'book_file_url'  =>  validate_input($url_arquivo_site)
    );

    $editar_jogo = Update('Jogos', $data, "WHERE id = '" . $book_id . "'");
    $_SESSION['msg'] = "11";
    header("Location:manage_jogo.php");
    exit;
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><?php echo $titulo_pagina; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                <li class="breadcrumb-item"><a href="manage_jogo.php">Gerenciar Jogos</a></li>
                <li class="breadcrumb-item active"><?php echo $titulo_pagina; ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Editar Informações do Jogo</h5>
                        <form action="" name="addeditlibro" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="book_id" value="<?php echo $_GET['jogo_id']; ?>">

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Categoria(s)</label>
                                <div class="col-sm-10">
                                    <select name="cat_id[]" class="form-control js-select2" multiple required>
                                        <?php
                                        $ids_categorias = explode(',', $linha['cat_id']);
                                        while ($categoria_dados = mysqli_fetch_array($resultado_categoria)) {
                                        ?>
                                            <option value="<?php echo $categoria_dados['cid']; ?>" <?php if (in_array($categoria_dados['cid'], $ids_categorias)) { echo 'selected="selected"'; } ?>><?php echo $categoria_dados['category_name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Autor</label>
                                <div class="col-sm-10">
                                    <select name="aid" class="form-control" required>
                                        <option value="">--Selecione Autor--</option>
                                        <?php
                                        while ($autor_dados = mysqli_fetch_array($resultado_autor)) {
                                        ?>
                                            <option value="<?php echo $autor_dados['author_id']; ?>" <?php if ($autor_dados['author_id'] == $linha['aid']) { echo 'selected="selected"'; } ?>><?php echo $autor_dados['author_name']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Título do Jogo</label>
                                <div class="col-sm-10">
                                    <input type="text" name="book_title" id="book_title" value="<?php echo $linha['book_title']; ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Descrição</label>
                                <div class="col-sm-10">
                                    <textarea name="book_description" id="book_description" class="form-control" required><?php echo $linha['book_description']; ?></textarea>
                                    <script>CKEDITOR.replace('book_description');</script>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Imagem de Capa</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control-file d-none" name="book_cover_img" id="file" accept=".png, .jpg, .JPG, .PNG, .jpeg, .JPEG">
                                    <label for="file" class="btn-bs-file btn btn-lg btn-info">Escolher Imagem</label>
                                    <br>
                                    <div class="fileupload_img">
                                        <img class="img-thumbnail" id="book_cover_img" type="image" src="images/<?php echo $linha['book_cover_img']; ?>" alt="Capa do Jogo" style="width: 130px; height: 150px;" />
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Tipo de Arquivo</label>
                                <div class="col-sm-10">
                                    <div class="form-check">
                                        <input class="form-check-input book_file_type" type="radio" name="book_file_type" id="server_url" value="server_url" <?php if ($linha['book_file_type'] == 'server_url') { echo 'checked'; } ?>>
                                        <label class="form-check-label">URL do Servidor</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input book_file_type" type="radio" name="book_file_type" id="local" value="local" <?php if ($linha['book_file_type'] == 'local') { echo 'checked'; } ?>>
                                        <label class="form-check-label">Arquivo Local</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input book_file_type" type="radio" name="book_file_type" id="ludo_educativo" value="ludo_educativo" <?php if ($linha['book_file_type'] == 'ludo_educativo') { echo 'checked'; } ?>>
                                        <label class="form-check-label">Jogo Ludo Educativo</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3" id="serverURL" style="<?php if ($linha['book_file_type'] == 'server_url') { echo 'display:block'; } else { echo 'display:none'; } ?>">
                                <label class="col-sm-2 col-form-label">URL do Jogo</label>
                                <div class="col-sm-10">
                                    <input type="text" name="book_file_server_url" id="book_file_server_url" value="<?php echo $linha['book_file_url']; ?>" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3" id="localFile" style="<?php if ($linha['book_file_type'] == 'local') { echo 'display:block'; } else { echo 'display:none'; } ?>">
                                <label class="col-sm-2 col-form-label">Arquivo Local</label>
                                <div class="col-sm-10">
                                    <div class="info">
                                        (<?php echo $linha['book_file_url']; ?>)
                                    </div>
                                    <br>
                                    <input type="file" class="form-control-file d-none" name="book_file_local" id="book_file_local" accept=".pdf, .epub">
                                    <label for="book_file_local" class="btn-bs-file btn btn-lg btn-info">Escolher Arquivo</label>
                                </div>
                            </div>

                            <div class="row mb-3" id="ludoGame" style="<?php if ($linha['book_file_type'] == 'ludo_educativo') { echo 'display:block'; } else { echo 'display:none'; } ?>">
                                <label class="col-sm-2 col-form-label">URL do Jogo Ludo Educativo</label>
                                <div class="col-sm-10">
                                    <input type="text" name="ludo_game_url" id="ludo_game_url" value="<?php echo $linha['book_file_url']; ?>" class="form-control" placeholder="Ex: https://www.ludoeducativo.com.br/pt/embed/contra-dengue-3">
                                    <br><span class="badge bg-info">Cole a URL completa do jogo do Ludo Educativo</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" name="submit" class="btn btn-primary">Atualizar</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script type="text/javascript">
    $("input[name='book_file_type']").on("click", function(e) {
        var val = $(this).val();
        if (val == "server_url") {
            $("#serverURL").show();
            $("#localFile").hide();
            $("#ludoGame").hide();
        } else if (val == "local") {
            $("#localFile").show();
            $("#serverURL").hide();
            $("#ludoGame").hide();
        } else if (val == "ludo_educativo") {
            $("#ludoGame").show();
            $("#serverURL").hide();
            $("#localFile").hide();
        }
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#book_cover_img').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#file").change(function() {
        readURL(this);
    });
</script>

<?php include("includes/footer.php"); ?> 