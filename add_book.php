<?php
// Habilitar exibição de erros temporariamente para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');
$page_title = "Adicionar Livro";
include("includes/header.php");
require_once("thumbnail_images.class.php");

$cat_qry = "SELECT * FROM tbl_category ORDER BY category_name";
$cat_result = mysqli_query($mysqli, $cat_qry);

$author_qry = "SELECT * FROM tbl_author ORDER BY author_name";
$author_result = mysqli_query($mysqli, $author_qry);

$section_qry = "SELECT * FROM tbl_home_section WHERE status=1 ORDER BY section_title";
$section_result = mysqli_query($mysqli, $section_qry);

// Verificar se a tabela acervos existe antes de buscar
$acervo_result = false;
@$check_acervos_table = mysqli_query($mysqli, "SHOW TABLES LIKE 'acervos'");
if ($check_acervos_table && mysqli_num_rows($check_acervos_table) > 0) {
    @mysqli_free_result($check_acervos_table);
    @$acervo_qry = "SELECT * FROM acervos WHERE status=1 ORDER BY nome";
    $acervo_result = @mysqli_query($mysqli, $acervo_qry);
    if ($acervo_result === false) {
        // Silenciosamente definir como false se houver erro
        $acervo_result = false;
    }
} else {
    if ($check_acervos_table) {
        @mysqli_free_result($check_acervos_table);
    }
    $acervo_result = false;
}

if (isset($_POST['submit']) && PURCHASE == '') {
    try {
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
        // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
        $file_name = html_entity_decode($_FILES['book_cover_img']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $file_name = str_replace(" ", "-", $file_name);
        // Remover apenas caracteres que não podem estar em nomes de arquivo, mas manter acentos
        $file_name = preg_replace('/[<>:"|?*]/', '', $file_name);

        $book_cover_img = rand(0, 99999) . "_" . $file_name;

        $tpath1 = 'images/' . $book_cover_img;
        $pic1 = compress_image($_FILES["book_cover_img"]["tmp_name"], $tpath1, 80);

        // Verificar se a compressão funcionou
        if ($pic1 === false) {
            // Se não funcionou, tentar apenas mover o arquivo original
            $original_name = $_FILES["book_cover_img"]["tmp_name"];
            if (move_uploaded_file($original_name, $tpath1)) {
                $pic1 = $tpath1;
                $book_cover_img = basename($pic1);
            } else {
                throw new Exception("Erro ao processar imagem da capa do livro. Verifique se a extensão GD está habilitada no PHP.");
            }
        } else {
            // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
            $book_cover_img = basename($pic1);
        }

        //Imagem Miniatura
        $thumbpath = 'images/thumbs/' . $book_cover_img;
        $thumb_pic1 = create_thumb_image($pic1, $thumbpath, '250', '350');
        
        // Se criar thumbnail falhar, não impedir o cadastro do livro
        if ($thumb_pic1 === false) {
            error_log("Aviso: Não foi possível criar thumbnail, mas o livro será cadastrado mesmo assim.");
        }


        if ($exercise_file_type == 'server_url') {
            $book_file_url = $_POST['book_file_server_url'];
        }

        if ($exercise_file_type == 'local') {
            $path = "uploads/"; //defina o caminho da pasta
            // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
            $book_file_name = html_entity_decode($_FILES['book_file_local']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $book_file_name = str_replace(" ", "-", $book_file_name);
            // Remover apenas caracteres que não podem estar em nomes de arquivo
            $book_file_name = preg_replace('/[<>:"|?*]/', '', $book_file_name);
            $book_file_local = rand(0, 99999) . "_" . $book_file_name;

            $tmp = $_FILES['book_file_local']['tmp_name'];
            move_uploaded_file($tmp, $path . $book_file_local);


            $file_path = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/uploads/';

            $book_file_url = $file_path . $book_file_local;
        }

        // Tratamento de caracteres especiais para todos os campos de texto
        $book_title = mysqli_real_escape_string($mysqli, $_POST['book_title']);
        $book_description = $_POST['book_description'];

        // Preparar dados básicos
        $data = array(
            'cat_id'  =>  implode(',', $_POST['cat_id']),
            'aid'  =>  validate_input($_POST['aid']),
            'book_title'  =>  $book_title,
            'book_description'  =>  validate_input($book_description, true),
            'book_cover_img'  =>  validate_input($book_cover_img),
            'book_file_type'  =>  validate_input($_POST['book_file_type']),
            'book_file_url'  =>  validate_input($book_file_url)
        );

        // Verificar se seções foram selecionadas (campo opcional)
        if (isset($_POST['section_ids']) && is_array($_POST['section_ids']) && count($_POST['section_ids']) > 0) {
            $section_ids = implode(',', $_POST['section_ids']);
            $data['section_ids'] = $section_ids;
        }

        $qry = Insert('tbl_books', $data);

        // Verificar se a inserção foi bem-sucedida
        if ($qry === false) {
            $_SESSION['msg'] = "15";
            $_SESSION['class'] = 'error';
            $_SESSION['error_message'] = "Erro ao inserir livro: " . mysqli_error($mysqli);
            header("Location:add_book.php?add=yes");
            exit;
        }
        
        // Obter ID do livro inserido
        $book_id = mysqli_insert_id($mysqli);

        // Verificar se obteve o ID corretamente
        if (empty($book_id) || $book_id == 0) {
            $_SESSION['msg'] = "15";
            $_SESSION['class'] = 'error';
            $_SESSION['error_message'] = "Erro ao obter ID do livro inserido.";
            header("Location:add_book.php?add=yes");
            exit;
        }

        // Sincronizar relação livro <-> seções na tabela tbl_home_section
        $selected_section_ids = array();
        if (isset($_POST['section_ids']) && is_array($_POST['section_ids']) && count($_POST['section_ids']) > 0) {
            foreach ($_POST['section_ids'] as $section_id) {
                if (!empty($section_id) && is_numeric($section_id)) {
                    $selected_section_ids[] = intval($section_id);
                }
            }
        }

        if (!empty($selected_section_ids)) {
            foreach ($selected_section_ids as $section_id_int) {
                $section_id_int = intval($section_id_int);

                $section_qry = "SELECT section_books FROM tbl_home_section WHERE id = " . $section_id_int . " LIMIT 1";
                $section_res = mysqli_query($mysqli, $section_qry);

                if ($section_res && mysqli_num_rows($section_res) > 0) {
                    $section_row = mysqli_fetch_assoc($section_res);

                    $current_books = array();
                    if (!empty($section_row['section_books'])) {
                        $current_books = array_filter(
                            explode(',', $section_row['section_books']),
                            function ($val) {
                                return !empty($val) && is_numeric($val);
                            }
                        );
                    }

                    $current_books = array_map('intval', $current_books);

                    if (!in_array($book_id, $current_books, true)) {
                        $current_books[] = intval($book_id);
                    }

                    $current_books = array_unique($current_books);
                    $books_str = implode(',', $current_books);

                    $update_qry = "UPDATE tbl_home_section SET section_books = '" . $books_str . "' WHERE id = " . $section_id_int;
                    mysqli_query($mysqli, $update_qry);
                }

                if ($section_res) {
                    mysqli_free_result($section_res);
                }
            }
        }

        // Processar seleção de acervos (se houver)
        // Verificar se a tabela livros_acervos existe antes de tentar inserir
        $table_exists = false;
        $check_table = mysqli_query($mysqli, "SHOW TABLES LIKE 'livros_acervos'");
        if ($check_table && mysqli_num_rows($check_table) > 0) {
            $table_exists = true;
            mysqli_free_result($check_table);
        }
        
        if ($table_exists && isset($_POST['acervo_ids']) && is_array($_POST['acervo_ids']) && count($_POST['acervo_ids']) > 0) {
            // Filtrar apenas IDs válidos e não vazios
            $acervo_ids_validos = array();
            foreach ($_POST['acervo_ids'] as $acervo_id) {
                if (!empty($acervo_id) && is_numeric($acervo_id) && intval($acervo_id) > 0) {
                    $acervo_ids_validos[] = intval($acervo_id);
                }
            }
            
            if (!empty($acervo_ids_validos)) {
                foreach ($acervo_ids_validos as $acervo_id) {
                    // Verificar se já existe o relacionamento
                    $check_qry = "SELECT COUNT(*) as total FROM livros_acervos WHERE book_id = " . intval($book_id) . " AND acervo_id = " . intval($acervo_id);
                    $check_result = mysqli_query($mysqli, $check_qry);
                    
                    if ($check_result) {
                        $check_row = mysqli_fetch_array($check_result);
                        
                        if ($check_row && $check_row['total'] == 0) {
                            // Inserir relacionamento
                            $acervo_data = array(
                                'book_id' => intval($book_id),
                                'acervo_id' => intval($acervo_id)
                            );
                            $insert_acervo = Insert('livros_acervos', $acervo_data);
                            
                            // Se houver erro ao inserir acervo, logar mas não impedir sucesso do livro
                            if ($insert_acervo === false) {
                                error_log("Erro ao inserir relacionamento livro-acervo: book_id=" . $book_id . ", acervo_id=" . $acervo_id . " - " . mysqli_error($mysqli));
                            }
                        }
                        mysqli_free_result($check_result);
                    }
                }
            }
        }
    
        $_SESSION['msg'] = "10";
        header("Location:manage_books.php");
        exit;
    } catch (Exception $e) {
        // Capturar qualquer exceção
        error_log("Erro ao adicionar livro: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = "Erro ao processar: " . htmlspecialchars($e->getMessage());
        header("Location:add_book.php?add=yes");
        exit;
    } catch (Error $e) {
        // Capturar erros fatais do PHP 7+
        error_log("Erro fatal ao adicionar livro: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = "Erro fatal: " . htmlspecialchars($e->getMessage());
        header("Location:add_book.php?add=yes");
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
                            <?php 
                            // Verificar se GD está habilitado e mostrar aviso
                            if (!extension_loaded('gd')) {
                                echo '<div class="alert alert-warning" role="alert">';
                                echo '<strong>Aviso:</strong> A extensão GD do PHP não está habilitada. ';
                                echo 'O sistema funcionará mas sem compressão de imagens. ';
                                echo 'Consulte o arquivo HABILITAR_GD_EXTENSION.md para instruções de como habilitar.';
                                echo '</div>';
                            }
                            ?>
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
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Categoria</label>
                                <select name="cat_id[]" multiple="" id="cat_select" class="form-control">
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
                                <select name="aid" id="author_select" class="form-control">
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
                                <label for="inputNanme4" class="form-label">
                                    Acervos <span class="text-muted" style="font-size: 0.875rem; font-weight: normal;">(Opcional)</span>
                                </label>
                                <select name="acervo_ids[]" multiple="" id="acervo_select" class="form-control">
                                    <option value="">--Selecione os Acervos (Opcional)--</option>
                                    <?php
                                    if ($acervo_result && mysqli_num_rows($acervo_result) > 0) {
                                        while ($acervo_row = mysqli_fetch_array($acervo_result)) {
                                    ?>
                                            <option value="<?php _e($acervo_row['id']); ?>"><?php _e($acervo_row['nome']); ?></option>
                                    <?php
                                        }
                                        // Reset do ponteiro para poder usar novamente depois
                                        mysqli_data_seek($acervo_result, 0);
                                    } else {
                                        echo '<option value="" disabled>Nenhum acervo disponível</option>';
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="bi bi-info-circle"></i> Selecione os acervos em que este livro deve estar disponível. Se nenhum for selecionado, o livro não aparecerá para nenhum usuário.
                                </small>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">
                                    Seções <span class="text-muted" style="font-size: 0.875rem; font-weight: normal;">(Opcional)</span>
                                </label>
                                <select name="section_ids[]" multiple="" id="section_select" class="form-control">
                                    <option value="">--Selecione as Seções (Opcional)--</option>
                                    <?php
                                    while ($section_row = mysqli_fetch_array($section_result)) {
                                    ?>
                                        <option value="<?php _e($section_row['id']); ?>"><?php _e($section_row['section_title']); ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="bi bi-info-circle"></i> Selecione as seções da home onde este livro deve aparecer (opcional)
                                </small>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Título do Livro</label>
                                <input type="text" class="form-control" name="book_title" id="floatingName" placeholder="Preencha o título do livro" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Descrição do Livro</label>
                                <textarea name="book_description" id="author_description" class="form-control"></textarea>
                                <script>
                                    CKEDITOR.replace('book_description');
                                </script>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Imagem de Capa do Livro</label>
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
                                <input type="text" class="form-control" name="book_file_server_url"  placeholder="Preencha a URL do livro" class="form-control">
                            </div>
                            <div class="col-12" id="book_local_display" style="display:none;">
                                <label for="inputNanme4" class="form-label">Arquivo do Livro</label>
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
        // Inicializar Select2 para Categoria (múltipla seleção)
        $('#cat_select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Digite para buscar categoria...',
            allowClear: true,
            language: {
                noResults: function() {
                    return "Nenhuma categoria encontrada";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });

        // Inicializar Select2 para Autor (seleção única)
        $('#author_select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Digite para buscar autor...',
            allowClear: true,
            language: {
                noResults: function() {
                    return "Nenhum autor encontrado";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });

        // Inicializar Select2 para Acervos (múltipla seleção) - apenas se o elemento existir
        if ($('#acervo_select').length > 0) {
            $('#acervo_select').select2({
                theme: 'bootstrap-5',
                placeholder: 'Digite para buscar acervos...',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "Nenhum acervo encontrado";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
            });
        }

        // Inicializar Select2 para Seções (múltipla seleção)
        $('#section_select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Digite para buscar seções...',
            allowClear: true,
            language: {
                noResults: function() {
                    return "Nenhuma seção encontrada";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });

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