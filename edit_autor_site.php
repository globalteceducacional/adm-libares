<?php
$titulo_pagina = "Editar Autor de Site";
include("includes/header.php");
require_once("thumbnail_images.class.php");

$consulta = "SELECT * FROM Autores_site WHERE author_id='" . $_GET['author_id'] . "'";
$resultado = mysqli_query($mysqli, $consulta);
$linha = mysqli_fetch_assoc($resultado);

if ($_GET['author_id'] != "") {
    $quantidade = $resultado->num_rows;
} else {
    $quantidade = 0;
}

if ($quantidade == 0) {
    $_SESSION['msg'] = "15";
    $_SESSION['class'] = 'erro';
    header("Location:manage_autor_site.php");
    exit;
}

if (isset($_POST['submit']) && PURCHASE == '') {

    if (empty(validate_input($_POST['author_name']))) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'erro';
        header("Location:edit_autor_site.php?author_id=" . $_POST['author_id']);
        exit;
    }

    if ($_FILES['author_image']['name'] != "") {
        $nome_arquivo = str_replace(" ", "-", $_FILES['author_image']['name']);
        // Garantir que a extensão seja .jpg
        $nome_arquivo = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $nome_arquivo);
        $imagem_autor = rand(0, 99999) . "_" . $nome_arquivo;

        // Imagem principal
        $caminho_img = 'images/' . $imagem_autor;
        $pic1 = compress_image($_FILES["author_image"]["tmp_name"], $caminho_img, 80);

        // Miniatura
        $caminho_thumb = 'images/thumbs/' . $imagem_autor;
        $thumb_pic1 = create_thumb_image($caminho_img, $caminho_thumb, '120', '120');
    } else {
        $imagem_autor = $linha['author_image'];
    }

    // Obtém os dados sem escape prévio
    $author_name = $_POST['author_name'];
    $author_description = $_POST['author_description'];

    $data = array(
        'author_name' => $author_name,
        'author_description' => validate_input($author_description, true),
        'author_image' => validate_input($imagem_autor)
    );

    $editar_autor = Update('Autores_site', $data, "WHERE author_id = '" . $_POST['author_id'] . "'");
    $_SESSION['msg'] = "11";
    header("Location:manage_autor_site.php");
    exit;
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><?php echo $titulo_pagina; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                <li class="breadcrumb-item"><a href="manage_autor_site.php">Gerenciar Autores de Sites</a></li>
                <li class="breadcrumb-item active"><?php echo $titulo_pagina; ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Editar Autor de Site</h5>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="author_id" value="<?php echo $_GET['author_id']; ?>">

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Nome do Autor</label>
                                <div class="col-sm-10">
                                    <input type="text" name="author_name" id="author_name" value="<?php echo $linha['author_name']; ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Descrição</label>
                                <div class="col-sm-10">
                                    <textarea name="author_description" id="author_description" class="form-control"><?php echo $linha['author_description']; ?></textarea>
                                    <script>CKEDITOR.replace('author_description');</script>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Imagem do Autor</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control-file d-none" name="author_image" id="file" accept=".png, .jpg, .JPG, .PNG, .jpeg, .JPEG">
                                    <label for="file" class="btn-bs-file btn btn-lg btn-info">Escolher Imagem</label>
                                    <br>
                                    <div class="fileupload_img">
                                        <img class="img-thumbnail" id="author_image" type="image" src="images/<?php echo $linha['author_image']; ?>" alt="Imagem do Autor" style="width: 120px; height: 120px;" />
                                    </div>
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
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#author_image').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#file").change(function() {
        readURL(this);
    });
</script>

<?php include("includes/footer.php"); ?> 