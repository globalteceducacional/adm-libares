<?php
$titulo_pagina = "Editar Categoria de Jogo";
include("includes/header.php");
require_once("thumbnail_images.class.php");

$consulta = "SELECT * FROM Categoría_jogo WHERE cid='" . $_GET['cat_id'] . "'";
$resultado = mysqli_query($mysqli, $consulta);
$linha = mysqli_fetch_assoc($resultado);

if ($_GET['cat_id'] != "") {
    $quantidade = $resultado->num_rows;
} else {
    $quantidade = 0;
}

if ($quantidade == 0) {
    $_SESSION['msg'] = "15";
    $_SESSION['class'] = 'erro';
    header("Location:manage_categoria_jogo.php");
    exit;
}

if (isset($_POST['submit']) && PURCHASE == '') {

    if (empty(validate_input($_POST['category_name']))) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'erro';
        header("Location:edit_categoria_jogo.php?cat_id=" . $_POST['cat_id']);
        exit;
    }

    if ($_FILES['category_image']['name'] != "") {
        $nome_arquivo = str_replace(" ", "-", $_FILES['category_image']['name']);
        // Garantir que a extensão seja .jpg
        $nome_arquivo = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $nome_arquivo);
        $imagem_categoria = rand(0, 99999) . "_" . $nome_arquivo;

        // Imagem principal
        $caminho_img = 'images/' . $imagem_categoria;
        $pic1 = compress_image($_FILES["category_image"]["tmp_name"], $caminho_img, 80);

        // Miniatura
        $caminho_thumb = 'images/thumbs/' . $imagem_categoria;
        $thumb_pic1 = create_thumb_image($caminho_img, $caminho_thumb, '300', '300');
    } else {
        $imagem_categoria = $linha['category_image'];
    }

    $dados = array(
        'category_name' => validate_input($_POST['category_name']),
        'category_image' => $imagem_categoria
    );

    $editar_categoria = Update('Categoría_jogo', $dados, "WHERE cid = '" . $_POST['cat_id'] . "'");
    $_SESSION['msg'] = "11";
    header("Location:manage_categoria_jogo.php");
    exit;
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><?php echo $titulo_pagina; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                <li class="breadcrumb-item"><a href="manage_categoria_jogo.php">Gerenciar Categorias de Jogos</a></li>
                <li class="breadcrumb-item active"><?php echo $titulo_pagina; ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Editar Categoria de Jogo</h5>
                        <form action="" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="cat_id" value="<?php echo $_GET['cat_id']; ?>">

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Nome da Categoria</label>
                                <div class="col-sm-10">
                                    <input type="text" name="category_name" id="category_name" value="<?php echo $linha['category_name']; ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Imagem da Categoria</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control-file d-none" name="category_image" id="file" accept=".png, .jpg, .JPG, .PNG, .jpeg, .JPEG">
                                    <label for="file" class="btn-bs-file btn btn-lg btn-info">Escolher Imagem</label>
                                    <br>
                                    <div class="fileupload_img">
                                        <img class="img-thumbnail" id="category_image" type="image" src="images/<?php echo $linha['category_image'] ? $linha['category_image'] : 'no-image.png'; ?>" alt="Imagem da Categoria" style="width: 150px; height: 150px;" />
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
                $('#category_image').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#file").change(function() {
        readURL(this);
    });
</script>

<?php include("includes/footer.php"); ?> 