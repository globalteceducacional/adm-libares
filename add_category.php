<?php
// Habilitar exibição de erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf8');
$page_title = (isset($_GET['cat_id'])) ? 'Editar Categoria' : 'Adicionar Categoria';
include("includes/header.php");
require_once("thumbnail_images.class.php");

// Debug: Verificar se os dados estão sendo enviados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("POST data received: " . print_r($_POST, true));
    error_log("FILES data received: " . print_r($_FILES, true));
}

if (isset($_POST['submit']) and isset($_GET['add']) && PURCHASE == '') {
    error_log("Processing new category creation");
    
    // Validação melhorada
    $errors = [];
    
    if (empty(validate_input($_POST['category_name']))) {
        $errors[] = "Nome da categoria é obrigatório";
    }
    
    if (!isset($_FILES['category_image']['size']) || $_FILES['category_image']['size'] == 0) {
        $errors[] = "Imagem da categoria é obrigatória";
    }
    
    if (!empty($errors)) {
        error_log("Validation errors: " . implode(", ", $errors));
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_category.php?add=yes");
        exit;
    }
    
    try {
        // Processar upload da imagem
        // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
        $file_name = html_entity_decode($_FILES['category_image']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $file_name = str_replace(" ", "-", $file_name);
        // Remover apenas caracteres que não podem estar em nomes de arquivo
        $file_name = preg_replace('/[<>:"|?*]/', '', $file_name);
        $category_image = rand(0, 99999) . "_" . $file_name;
        
        // Criar diretórios se não existirem
        if (!file_exists('images/')) {
            mkdir('images/', 0755, true);
        }
        if (!file_exists('images/thumbs/')) {
            mkdir('images/thumbs/', 0755, true);
        }
        
        $tpath1 = 'images/' . $category_image;
        $thumbpath = 'images/thumbs/' . $category_image;
        
        error_log("Attempting to compress image: " . $tpath1);
        
        // Verificar se a função compress_image existe
        if (!function_exists('compress_image')) {
            throw new Exception("Função compress_image não encontrada");
        }
        
        // Debug: Verificar arquivo temporário
        error_log("Arquivo temporário: " . $_FILES["category_image"]["tmp_name"]);
        error_log("Arquivo temporário existe: " . (file_exists($_FILES["category_image"]["tmp_name"]) ? 'SIM' : 'NÃO'));
        error_log("Tamanho do arquivo: " . $_FILES["category_image"]["size"]);
        error_log("Tipo MIME: " . $_FILES["category_image"]["type"]);
        
        $pic1 = compress_image($_FILES["category_image"]["tmp_name"], $tpath1, 80);
        
        if ($pic1 === false) {
            error_log("compress_image retornou false");
            throw new Exception("Erro ao comprimir a imagem");
        }
        
        error_log("Imagem comprimida salva em: " . $pic1);
        error_log("Arquivo comprimido existe: " . (file_exists($pic1) ? 'SIM' : 'NÃO'));
        
        // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
        $category_image = basename($pic1);
        error_log("Nome do arquivo atualizado: " . $category_image);
        
        // Atualizar o caminho do thumbnail também
        $thumbpath = 'images/thumbs/' . $category_image;
        
        error_log("Attempting to create thumbnail: " . $thumbpath);
        
        // Verificar se a função create_thumb_image existe
        if (!function_exists('create_thumb_image')) {
            throw new Exception("Função create_thumb_image não encontrada");
        }
        
        // Usar o caminho retornado pela compress_image
        $thumb_pic1 = create_thumb_image($pic1, $thumbpath, '200', '300');
        
        if ($thumb_pic1 === false) {
            error_log("create_thumb_image retornou false");
            error_log("Arquivo fonte para thumbnail: " . $pic1);
            error_log("Arquivo fonte existe: " . (file_exists($pic1) ? 'SIM' : 'NÃO'));
            throw new Exception("Erro ao criar thumbnail da imagem");
        }
        
        error_log("Thumbnail criado com sucesso: " . $thumbpath);
        
        // Tratamento básico para caracteres especiais
        $category_name = mysqli_real_escape_string($mysqli, $_POST['category_name']);
        
        $data = array(
            'category_name' => $category_name,
            'category_image' => validate_input($category_image)
        );
        
        error_log("Attempting to insert data: " . print_r($data, true));
        error_log("Category name length: " . strlen($category_name));
        error_log("Category image length: " . strlen($data['category_image']));
        
        // Verificar se a função Insert existe
        if (!function_exists('Insert')) {
            throw new Exception("Função Insert não encontrada");
        }
        
        // Verificar conexão com banco
        if ($mysqli->connect_error) {
            throw new Exception("Erro de conexão com banco: " . $mysqli->connect_error);
        }
        
        // Verificar se a tabela existe
        $table_check = mysqli_query($mysqli, "SHOW TABLES LIKE 'tbl_category'");
        if (!$table_check || mysqli_num_rows($table_check) == 0) {
            throw new Exception("Tabela tbl_category não existe");
        }
        
        $qry = Insert('tbl_category', $data);
        
        if ($qry === true) {
            error_log("Category inserted successfully");
            $_SESSION['msg'] = "10";
            header("Location:manage_category.php");
            exit;
        } else {
            error_log("Insert function returned: " . var_export($qry, true));
            throw new Exception("Erro ao inserir categoria no banco de dados");
        }
        
    } catch (Exception $e) {
        error_log("Error creating category: " . $e->getMessage());
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = $e->getMessage();
        header("Location:add_category.php?add=yes");
        exit;
    }
}

$count = 0;
if (isset($_GET['cat_id'])) {
    $qry = "SELECT * FROM tbl_category where cid='" . $_GET['cat_id'] . "'";
    $result = mysqli_query($mysqli, $qry);
    $row = mysqli_fetch_assoc($result);
    $count = $result->num_rows;
}

if (isset($_POST['submit']) && $count > 0 && PURCHASE == '') {
    error_log("Processing category update");
    
    // Validação melhorada para edição
    $errors = [];
    
    if (empty(validate_input($_POST['category_name']))) {
        $errors[] = "Nome da categoria é obrigatório";
    }
    
    if ((isset($_FILES['category_image']) && empty($_FILES['category_image']['name'])) && empty($row['category_image'])) {
        $errors[] = "Imagem da categoria é obrigatória";
    }
    
    if (!empty($errors)) {
        error_log("Validation errors: " . implode(", ", $errors));
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_category.php?cat_id=" . $_GET['cat_id']);
        exit;
    }
    
    try {
        if ($_FILES['category_image']['name'] != "") {
            // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
            $file_name = html_entity_decode($_FILES['category_image']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $file_name = str_replace(" ", "-", $file_name);
            // Remover apenas caracteres que não podem estar em nomes de arquivo
            $file_name = preg_replace('/[<>:"|?*]/', '', $file_name);
            $category_image = rand(0, 99999) . "_" . $file_name;
            
            $tpath1 = 'images/' . $category_image;
            $thumbpath = 'images/thumbs/' . $category_image;
            
            $pic1 = compress_image($_FILES["category_image"]["tmp_name"], $tpath1, 80);
            
            if ($pic1 === false) {
                throw new Exception("Erro ao comprimir a imagem");
            }
            
            // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
            $category_image = basename($pic1);
            
            // Atualizar o caminho do thumbnail também
            $thumbpath = 'images/thumbs/' . $category_image;
            
            $thumb_pic1 = create_thumb_image($pic1, $thumbpath, '200', '300');
            
            if ($thumb_pic1 === false) {
                throw new Exception("Erro ao criar thumbnail da imagem");
            }
        } else {
            $category_image = $row['category_image'];
        }
        
        // Tratamento básico para caracteres especiais
        $category_name = mysqli_real_escape_string($mysqli, $_POST['category_name']);
        
        $data = array(
            'category_name' => $category_name,
            'category_image' => validate_input($category_image)
        );
        
        error_log("Attempting to update data: " . print_r($data, true));
        
        // Verificar se a função Update existe
        if (!function_exists('Update')) {
            throw new Exception("Função Update não encontrada");
        }
        
        $category_edit = Update('tbl_category', $data, "WHERE cid = '" . $_GET['cat_id'] . "'");
        
        if ($category_edit) {
            error_log("Category updated successfully");
            $_SESSION['msg'] = "11";
            header("Location:manage_category.php");
            exit;
        } else {
            throw new Exception("Erro ao atualizar categoria no banco de dados");
        }
        
    } catch (Exception $e) {
        error_log("Error updating category: " . $e->getMessage());
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = $e->getMessage();
        header("Location:add_category.php?cat_id=" . $_GET['cat_id']);
        exit;
    }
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
                            <?php if (isset($_SESSION['error_message'])): ?>
                                <div class="alert alert-danger" role="alert">
                                    <strong>Erro:</strong> <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                                </div>
                                <?php unset($_SESSION['error_message']); ?>
                            <?php endif; ?>
                        </div><!-- End Page Title -->
                        <!-- Floating Labels Form -->
                        <form class="row g-3" action="" name="addeditcategory" method="post"  enctype="multipart/form-data">
                            <br><br>
                            <input type="hidden" name="cat_id" value="<?php if ($count > 0) {  _e($_GET['cat_id']); } ?>" />
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Nome da Categoria</label>
                                <input type="text" class="form-control" name="category_name" id="floatingName"  value="<?php if ($count > 0) {
                                                                                                                                    _e($row['category_name']);
                                                                                                                                }  ?>" class="form-control">
                            </div>
                            <div class="col-12">
                            <label for="inputNanme4" class="form-label">Imagem da Categoria</label>
                                    <input type="file" name="category_image" class="form-control"  value="fileupload" accept=".png,.PNG,.jpg, .JPG ,.jpeg,.JPEG" onchange="fileValidation()" id="fileupload">
                                    <?php if ($count > 0) { ?>
                                                <div class="fileupload_img" id="uploadPreview"><img type="image" src="images/<?php _e($row['category_image']); ?>" alt="image" style="width: 150px;height:200px;margin-top: 10px;" /></div>
                                            <?php } else { ?>
                                                <div class="fileupload_img" id="uploadPreview"><img type="image" src="assets/img/add-image.png" alt="image" style="width: 150px;height:200px;margin-top: 10px;" /></div>
                                            <?php } ?>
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