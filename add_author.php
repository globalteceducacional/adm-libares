<?php
header('Content-Type: text/html; charset=utf8');
$page_title = (isset($_GET['author_id'])) ? 'Editar Autor' : 'Adicionar Autor';
include("includes/header.php");
require_once("thumbnail_images.class.php");

if (isset($_POST['submit']) && isset($_GET['add'])  && PURCHASE == '') {

    if (
        empty(validate_input($_POST['author_name'])) ||
        (!isset($_FILES['author_image']['size']) || $_FILES['author_image']['size'] == 0) ||
        empty(validate_input($_POST['author_description'], true))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_category.php?add=yes");
        exit;
    }

    // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
    $file_name = html_entity_decode($_FILES['author_image']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $file_name = str_replace(" ", "-", $file_name);
    // Remover apenas caracteres que não podem estar em nomes de arquivo
    $file_name = preg_replace('/[<>:"|?*]/', '', $file_name);
    
    $author_image = rand(0, 99999) . "_" . $file_name;

    //Imagem Principal
    $tpath1 = 'images/' . $author_image;
    $pic1 = compress_image($_FILES["author_image"]["tmp_name"], $tpath1, 80);

    // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
    $author_image = basename($pic1);

    //Imagem Miniatura
    $thumbpath = 'images/thumbs/' . $author_image;
    $thumb_pic1 = create_thumb_image($pic1, $thumbpath, '200', '300');

    // Tratamento de caracteres especiais
    $author_name = mysqli_real_escape_string($mysqli, $_POST['author_name']);
    $author_description = $_POST['author_description'];

    $data = array(
        'author_name'  =>  $author_name,
        'author_image'  =>  validate_input($author_image),
        'author_description' => validate_input($author_description, true)
    );

    $qry = Insert('tbl_author', $data);

    $_SESSION['msg'] = "10";

    header("Location:manage_author.php");
    exit;
}
$count = 0;
if (isset($_GET['author_id'])) {

    $qry = "SELECT * FROM tbl_author where author_id='" . $_GET['author_id'] . "'";
    $result = mysqli_query($mysqli, $qry);
    $row = mysqli_fetch_assoc($result);
    $count = $result->num_rows;
}
if (isset($_POST['submit']) and isset($_POST['author_id']) && PURCHASE == '') {
    if (
        empty(validate_input($_POST['author_name'])) ||
        ((isset($_FILES['author_image']) && empty($_FILES['author_image']['name'])) && empty($row['author_image'])) ||
        empty(validate_input($_POST['author_description'], true))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_author.php?author_id=" . $_POST['author_id']);
        exit;
    }


    if ($_FILES['author_image']['name'] != "") {
        // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
        $file_name = html_entity_decode($_FILES['author_image']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $file_name = str_replace(" ", "-", $file_name);
        // Remover apenas caracteres que não podem estar em nomes de arquivo
        $file_name = preg_replace('/[<>:"|?*]/', '', $file_name);

        $author_image = rand(0, 99999) . "_" . $file_name;

        //Imagem Principal
        $tpath1 = 'images/' . $author_image;
        $pic1 = compress_image($_FILES["author_image"]["tmp_name"], $tpath1, 80);

        // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
        $author_image = basename($pic1);

        //Imagem Miniatura
        $thumbpath = 'images/thumbs/' . $author_image;
        $thumb_pic1 = create_thumb_image($pic1, $thumbpath, '200', '300');

        // Tratamento de caracteres especiais
        $author_name = mysqli_real_escape_string($mysqli, $_POST['author_name']);
        $author_description = $_POST['author_description'];

        $data = array(
            'author_name'  =>  $author_name,
            'author_image'  =>  validate_input($author_image),
            'author_description' => validate_input($author_description, true)
        );
    } else {
        // Tratamento de caracteres especiais
        $author_name = mysqli_real_escape_string($mysqli, $_POST['author_name']);
        $author_description = $_POST['author_description'];

        $data = array(
            'author_name'  =>  $author_name,
            'author_description' => validate_input($author_description, true)
        );
    }

    $author_edit = Update('tbl_author', $data, "WHERE author_id = '" . $_POST['author_id'] . "'");

    $_SESSION['msg'] = "11";
    header("Location:manage_author.php");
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
                        <form class="row g-3" action="" name="addeditcategory" method="post" enctype="multipart/form-data">
                            <br><br>
                            <input type="hidden" name="author_id" value="<?php if ($count > 0) {
                                                                                _e($_GET['author_id']);
                                                                            } ?>" />
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Nome do Autor</label>
                                <input type="text" class="form-control" name="author_name" id="floatingName" value="<?php if ($count > 0) {
                                                                                                                                                        _e($row['author_name']);
                                                                                                                                                    }  ?>" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Imagem do Autor</label>
                                <input type="file" name="author_image" class="form-control" value="fileupload" accept=".png,.PNG,.jpg, .JPG ,.jpeg,.JPEG" onchange="fileValidation()" id="fileupload">
                                <?php if ($count > 0 && $row['author_image'] != "") { ?>
                                    <div class="fileupload_img" id="uploadPreview">
                                        <img type="image" src="images/<?php _e($row['author_image']); ?>" alt="image" style="width: 150px;height: 200px;margin-top: 10px;" />
                                    </div>
                                <?php } else { ?>
                                    <div class="fileupload_img" id="uploadPreview">
                                        <img type="image" src="assets/img/add-image.png" alt="image" style="width: 150px;height: 200px;margin-top: 10px;" />
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Descrição do Autor</label>
                                <textarea name="author_description" id="author_description" class="form-control">
                                               <?php if ($count > 0) {
                                                    _e($row['author_description'], true);
                                                }  ?>
                                             </textarea>
                                <script>
                                    CKEDITOR.replace('author_description');
                                </script>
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
    function fileValidation() {
        var fileInput = document.getElementById('fileupload');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.png|.PNG|.jpg|.JPG|.jpeg|.JPEG)$/i;
        if (!allowedExtensions.exec(filePath)) {
            alert('Por favor, envie um arquivo com extensão .png, .PNG, .JPG, .jpg, .jpeg ou .JPEG.');
            fileInput.value = '';
            return false;
        } else {
            //image preview
            if (fileInput.files && fileInput.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('uploadPreview').innerHTML = '<img src="' + e.target.result + '" style="width:150px;height:200px;margin-top: 10px;"/>';
                };
                reader.readAsDataURL(fileInput.files[0]);
            }
        }
    }
</script>
<?php include("includes/footer.php"); ?>