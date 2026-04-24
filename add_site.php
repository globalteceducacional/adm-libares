<?php
header('Content-Type: text/html; charset=utf-8');
$page_title = "Adicionar Site";
include("includes/header.php");
require_once("thumbnail_images.class.php");

$cat_qry = "SELECT * FROM Categoría_site ORDER BY category_name";
$cat_result = mysqli_query($mysqli, $cat_qry);

$author_qry = "SELECT * FROM Autores_site ORDER BY author_name";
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
        header("Location:add_book.php?add=yes");
        exit;
    }
    $nome_arquivo = str_replace(" ", "-", $_FILES['book_cover_img']['name']);
    // Garantir que a extensão seja .jpg
    $nome_arquivo = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $nome_arquivo);
    $imagem_capa_livro = rand(0, 99999) . "_" . $nome_arquivo;

    $caminho_img = 'images/' . $imagem_capa_livro;
    $pic1 = compress_image($_FILES["book_cover_img"]["tmp_name"], $caminho_img, 80);

    $thumbpath = 'images/thumbs/' . $imagem_capa_livro;
    $thumb_pic1 = create_thumb_image($caminho_img, $thumbpath, '250', '350');

    if ($exercise_file_type == 'server_url') {
        $book_file_url = mysqli_real_escape_string($mysqli, $_POST['book_file_server_url']);
    }

    if ($exercise_file_type == 'local') {
        $path = "uploads/";
        $book_file_local = rand(0, 99999) . "_" . str_replace(" ", "-", $_FILES['book_file_local']['name']);

        $tmp = $_FILES['book_file_local']['tmp_name'];
        move_uploaded_file($tmp, $path . $book_file_local);

        $file_path = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/uploads/';
        $book_file_url = $file_path . $book_file_local;
    }

    // Tratamento de caracteres especiais
    $book_title = $_POST['book_title'];
    // Para a descrição, especificamos allow_html como true para preservar formatação e quebras de linha
    $book_description = $_POST['book_description'];

    $data = array(
        'cat_id'  =>  implode(',', $_POST['cat_id']),
        'aid'  =>  validate_input($_POST['aid']),
        'book_title'  =>  $book_title,
        'book_description'  =>  validate_input($book_description, true), // Passando true para preservar HTML
        'book_cover_img'  =>  validate_input($imagem_capa_livro),
        'book_file_type'  =>  validate_input($_POST['book_file_type']),
        'book_file_url'  =>  validate_input($book_file_url)
    );

    $qry = Insert('Sites', $data);
    $_SESSION['msg'] = "10";
    header("Location:manage_site.php");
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
                                <label for="inputNanme4" class="form-label">Título do Site</label>
                                <input type="text" class="form-control" name="book_title" id="floatingName" placeholder="Preencha o título do livro" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Descrição do Site</label>
                                <textarea name="book_description" id="author_description" class="form-control"></textarea>
                                <script>
                                    CKEDITOR.replace('book_description');
                                </script>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Imagem de Capa do Site</label>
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
                                </select>
                            </div>
                            <div class="col-12" id="book_url_display">
                                <label for="inputNanme4" class="form-label">URL do Arquivo</label>
                                <input type="text" class="form-control" name="book_file_server_url"  placeholder="Preencha a URL do Site" class="form-control">
                            </div>
                            <div class="col-12" id="book_local_display" style="display:none;">
                                <label for="inputNanme4" class="form-label">Arquivo do Site</label>
                                <input type="file" class="form-control" name="book_file_local"  class="form-control" accept=".pdf,.epub">
                                <br><span class="badge bg-danger">APENAS ARQUIVOS PDF OU EPUB.</span>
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
            } else {

                $("#book_url_display").hide();
                $("#book_local_display").show();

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