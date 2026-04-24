<?php
header('Content-Type: text/html; charset=utf-8');
$page_title = "Adicionar Jogo";
include("includes/header.php");
require_once("thumbnail_images.class.php");

$cat_qry = "SELECT * FROM Categoría_jogo ORDER BY category_name";
$cat_result = mysqli_query($mysqli, $cat_qry);

$author_qry = "SELECT * FROM Autores_jogo ORDER BY author_name";
$author_result = mysqli_query($mysqli, $author_qry);

if (isset($_POST['submit']) && PURCHASE == '') {
    $exercise_file_type = $_POST['book_file_type'];
    if (
        (!isset($_POST['cat_id']) || count($_POST['cat_id']) <= 0) ||
        empty(validate_input($_POST['aid'])) ||
        empty(validate_input($_POST['book_title'])) ||
        empty(validate_input($_POST['book_description'], true)) ||
        (!isset($_FILES['book_cover_img']['size']) || $_FILES['book_cover_img']['size'] == 0) ||
        empty(validate_input($_POST['book_file_type'])) ||
        ($exercise_file_type == 'server_url' && empty($_POST['book_file_server_url'])) ||
        ($exercise_file_type == 'local' && (!isset($_FILES['book_file_local']) || $_FILES['book_file_local']['size'] == 0))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_jogo.php?add=yes");
        exit;
    }
    $nome_arquivo = str_replace(" ", "-", $_FILES['book_cover_img']['name']);
    // Garantir que a extensão seja .jpg
    $nome_arquivo = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $nome_arquivo);
    $imagem_capa_livro = rand(0, 99999) . "_" . $nome_arquivo;

    $caminho_img = 'images/' . $imagem_capa_livro;
    $pic1 = compress_image($_FILES["book_cover_img"]["tmp_name"], $caminho_img, 80);

    //Imagem Miniatura
    $thumbpath = 'images/thumbs/' . $imagem_capa_livro;
    $thumb_pic1 = create_thumb_image($caminho_img, $thumbpath, '250', '350');


    if ($exercise_file_type == 'server_url') {
        $book_file_url = mysqli_real_escape_string($mysqli, $_POST['book_file_server_url']);
    }

    if ($exercise_file_type == 'local') {
        $path = "uploads/"; //defina o caminho da pasta
        $book_file_local = rand(0, 99999) . "_" . str_replace(" ", "-", $_FILES['book_file_local']['name']);

        $tmp = $_FILES['book_file_local']['tmp_name'];
        move_uploaded_file($tmp, $path . $book_file_local);

        $file_path = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/uploads/';

        $book_file_url = $file_path . $book_file_local;
    }

    if ($exercise_file_type == 'ludo_educativo') {
        $ludo_url = mysqli_real_escape_string($mysqli, $_POST['ludo_game_url']);
        // Extrair o ID do jogo da URL do Ludo Educativo
        if (preg_match('/\/embed\/([^\/]+)$/', $ludo_url, $matches)) {
            $game_id = $matches[1];
            $ludo_url = "https://www.ludoeducativo.com.br/pt/embed/" . $game_id;
            
            // Usar o nome do arquivo que foi criado pelo JavaScript
            $html_filename = $game_id . '.html';
            
            // Não vamos criar o arquivo HTML aqui, pois já foi criado pelo JavaScript
            // quando o usuário colou o iframe no campo
            
            // Atualizar URL para apontar para o arquivo HTML local
            $book_file_url = 'https://ebook.alenxandriaglobaltec.com/jogos/' . $html_filename;
        } else {
            $_SESSION['msg'] = "16";
            $_SESSION['class'] = 'error';
            header("Location:add_jogo.php?add=yes");
            exit;
        }
    }

    // Tratamento de caracteres especiais - obtém dados diretos sem escape inicial
    $book_title = $_POST['book_title'];
    $book_description = $_POST['book_description'];

    $data = array(
        'cat_id'  =>  implode(',', $_POST['cat_id']),
        'aid'  =>  validate_input($_POST['aid']),
        'book_title'  =>  $book_title,
        'book_description'  =>  validate_input($book_description, true), // Preserva formatação HTML
        'book_cover_img'  =>  validate_input($imagem_capa_livro),
        'book_file_type'  =>  validate_input($_POST['book_file_type']),
        'book_file_url'  =>  validate_input($book_file_url)
    );

    $qry = Insert('Jogos', $data);
    $_SESSION['msg'] = "10";
    header("Location:manage_jogo.php");
    exit;
}
?>
<main id="main" class="main">
    <section class="section">
        <div class="row  g-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body g-3"><br>
                        <div class="pagetitle mb-5">
                            <h1><?php _e($page_title); ?></h1>

                        </div><!-- End Page Title -->
                        <!-- Floating Labels Form -->
                        <form class="row g-3" action="" name="addeditcategory" method="post"  enctype="multipart/form-data">
                            <br><br>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Categoria</label>
                                <select name="cat_id[]" multiple="" class="form-control label ui selection fluid dropdown">
                                    <option value="" disabled>--Selecione a Categoria--</option>
                                    <?php
                                    while ($cat_row = mysqli_fetch_array($cat_result)) {
                                    ?>
                                        <option value="<?php _e($cat_row['cid']); ?>"><?php _e($cat_row['category_name']); ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Autor</label>
                                <select name="aid" class="form-control label ui selection fluid dropdown">
                                    <option value="" disabled>--Selecione o Autor--</option>
                                    <?php
                                    while ($author_row = mysqli_fetch_array($author_result)) {
                                    ?>
                                        <option value="<?php _e($author_row['author_id']); ?>"><?php _e($author_row['author_name']); ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Título do Jogo</label>
                                <input type="text" class="form-control" name="book_title" id="floatingName" placeholder="Preencha o título do Jogo" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Descrição do Jogo</label>
                                <textarea name="book_description" id="author_description" class="form-control"></textarea>
                                <script>
                                    CKEDITOR.replace('book_description');
                                </script>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Imagem de Capa do Jogo</label>
                                <input type="file" name="book_cover_img" class="form-control" value="fileupload" accept=".png,.PNG,.jpg,.JPG,.jpeg,.JPEG" onchange="fileValidation()" id="fileupload_img">
                                <div class="fileupload_img" id="uploadPreview_img">
                                    <img type="image" src="assets/img/add-image.png" alt="image" style="width: 250px;height: 350px; margin-top: 10px;" />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Tipo de Arquivo</label>
                                <select name="book_file_type" id="book_file_type" class="form-control label ui selection fluid dropdown">
                                    <option value="server_url">Do Servidor</option>
                                    <option value="local">Do Computador</option>
                                    <option value="ludo_educativo">Jogo Ludo Educativo</option>
                                </select>
                            </div>
                            <div class="col-12" id="book_url_display">
                                <label for="inputNanme4" class="form-label">URL do Arquivo</label>
                                <input type="text" class="form-control" name="book_file_server_url"  placeholder="Preencha a URL do Jogo" class="form-control">
                            </div>
                            <div class="col-12" id="book_local_display" style="display:none;">
                                <label for="inputNanme4" class="form-label">Arquivo do Jogo</label>
                                <input type="file" class="form-control" name="book_file_local"  class="form-control" accept=".pdf,.epub">
                                <br><span class="badge bg-danger">APENAS ARQUIVOS PDF OU EPUB.</span>
                            </div>
                            <div class="col-12" id="ludo_game_display" style="display:none;">
                                <label for="inputNanme4" class="form-label">URL do Jogo Ludo Educativo</label>
                                <input type="text" class="form-control" name="ludo_educativo_url" id="ludo_educativo_url" placeholder="Cole o iframe do jogo aqui">
                                <small class="form-text text-muted">Cole o iframe do jogo Ludo Educativo aqui. Exemplo: &lt;iframe src="https://www.ludoeducativo.com.br/pt/embed/manda-letra-remake" width="960" height="706" style="width:960px;height:706px;border:0;margin:0;padding:0;" frameborder="0" title="Manda Letra - Remake - Portal Ludo Educativo"&gt;&lt;/iframe&gt;</small>
                                <input type="hidden" name="ludo_game_url" id="ludo_game_url">
                            </div>
                            <div class="text-center">
                                <button type="submit" name="submit" class="btn button btn-primary <?php _e(PURCHASE); ?>">Salvar</button>
                                <button type="reset" class="btn btn-secondary">Resetar</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->
<script type="text/javascript">
    $(document).ready(function(e) {
        $("#book_file_type").change(function() {
            var type = $("#book_file_type").val();

            if (type == "server_url") {
                $("#book_url_display").show();
                $("#book_local_display").hide();
                $("#ludo_game_display").hide();
            } else if (type == "local") {
                $("#book_url_display").hide();
                $("#book_local_display").show();
                $("#ludo_game_display").hide();
            } else if (type == "ludo_educativo") {
                $("#book_url_display").hide();
                $("#book_local_display").hide();
                $("#ludo_game_display").show();
                
                // Limpar campos anteriores
                $("#book_title").val('');
                $("#book_file_url").val('');
                $("#ludo_educativo_url").val('');
            }
        });

        // Função para extrair informações do iframe do Ludo Educativo
        $('#ludo_educativo_url').on('change', function() {
            var iframeHtml = $(this).val();
            if (iframeHtml) {
                // Extrair URL do src
                var srcMatch = iframeHtml.match(/src="([^"]+)"/);
                if (srcMatch) {
                    var url = srcMatch[1];
                    // Extrair título do jogo
                    var titleMatch = iframeHtml.match(/title="([^"]+)"/);
                    var title = titleMatch ? titleMatch[1].replace(' - Portal Ludo Educativo', '') : '';
                    
                    // Extrair dimensões
                    var widthMatch = iframeHtml.match(/width="(\d+)"/);
                    var heightMatch = iframeHtml.match(/height="(\d+)"/);
                    var width = widthMatch ? widthMatch[1] : '960';
                    var height = heightMatch ? heightMatch[1] : '706';

                    // Preencher campos automaticamente
                    $('#book_title').val(title);
                    $('#ludo_game_url').val(url);
                    
                    // Criar arquivo HTML
                    var htmlContent = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${title}</title>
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
    <iframe src="${url}" title="${title}"></iframe>
</body>
</html>`;

                    // Salvar arquivo HTML
                    var filename = url.split('/').pop() + '.html';
                    $.ajax({
                        url: 'save_html.php',
                        type: 'POST',
                        data: {
                            filename: filename,
                            content: htmlContent
                        },
                        success: function(response) {
                            $('#book_file_url').val('jogos/' + filename);
                        },
                        error: function(xhr, status, error) {
                            console.error("Erro na requisição AJAX:", error);
                        }
                    });
                }
            }
        });
    });
</script>
<script type="text/javascript">
    function fileValidation() {
        var fileInput = document.getElementById('fileupload_img');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.png|.PNG|.jpg|.JPG|.jpeg|.JPEG)$/i;
        if (!allowedExtensions.exec(filePath)) {
            alert('Por favor, envie um arquivo com extensão .png, .PNG, .jpg, .JPG, .jpeg ou .JPEG.');
            fileInput.value = '';
            return false;
        } else {
            //image preview
            if (fileInput.files && fileInput.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('uploadPreview_img').innerHTML = '<img src="' + e.target.result + '" style="width: 250px;height: 350px;margin-top: 10px;"/>';
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        }
    }
</script>
<?php include("includes/footer.php"); ?>