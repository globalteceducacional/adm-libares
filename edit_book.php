<?php
$titulo_pagina = "Editar Livro";
include("includes/header.php");
require_once("thumbnail_images.class.php");

// Todas as Categorias
$consulta_categoria = "SELECT * FROM tbl_category ORDER BY category_name";
$resultado_categoria = mysqli_query($mysqli, $consulta_categoria);

$consulta_autor = "SELECT * FROM tbl_author ORDER BY author_name";
$resultado_autor = mysqli_query($mysqli, $consulta_autor);

$consulta_section = "SELECT * FROM tbl_home_section WHERE status=1 ORDER BY section_title";
$resultado_section = mysqli_query($mysqli, $consulta_section);

// Buscar acervos disponíveis
$acervo_result = false;
$check_acervos_table = @mysqli_query($mysqli, "SHOW TABLES LIKE 'acervos'");
if ($check_acervos_table && mysqli_num_rows($check_acervos_table) > 0) {
    @mysqli_free_result($check_acervos_table);
    @$acervo_qry = "SELECT * FROM acervos WHERE status=1 ORDER BY nome";
    $acervo_result = @mysqli_query($mysqli, $acervo_qry);
    if ($acervo_result === false) {
        $acervo_result = false;
    }
}

// Buscar acervos já associados ao livro
$acervos_associados = array();
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id > 0) {
    $check_livros_acervos_table = @mysqli_query($mysqli, "SHOW TABLES LIKE 'livros_acervos'");
    if ($check_livros_acervos_table && mysqli_num_rows($check_livros_acervos_table) > 0) {
        @mysqli_free_result($check_livros_acervos_table);
        $acervos_qry = "SELECT acervo_id FROM livros_acervos WHERE book_id = " . $book_id;
        $acervos_assoc_result = @mysqli_query($mysqli, $acervos_qry);
        if ($acervos_assoc_result && mysqli_num_rows($acervos_assoc_result) > 0) {
            while ($acervo_assoc_row = mysqli_fetch_assoc($acervos_assoc_result)) {
                $acervos_associados[] = $acervo_assoc_row['acervo_id'];
            }
            mysqli_free_result($acervos_assoc_result);
        }
    }
}

$consulta = "SELECT * FROM tbl_books WHERE id='" . $_GET['book_id'] . "'";
$resultado = mysqli_query($mysqli, $consulta);
$linha = mysqli_fetch_assoc($resultado);

if ($_GET['book_id'] != "") {
    $quantidade = $resultado->num_rows;
} else {
    $quantidade = 0;
}

if ($quantidade == 0) {
    $_SESSION['msg'] = "15";
    $_SESSION['class'] = 'erro';
    header("Location:add_book.php");
    exit;
}

if (isset($_POST['submit']) && PURCHASE == '') {

    $tipo_arquivo_livro = $_POST['book_file_type'];
    if (
        (!isset($_POST['cat_id']) || count($_POST['cat_id']) <= 0) ||
        empty(validate_input($_POST['aid'])) ||
        empty(validate_input($_POST['book_title'])) ||
        empty(validate_input($_POST['book_description'], true)) ||
        empty(validate_input($_POST['book_file_type']))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'erro';
        header("Location:edit_book.php?book_id=" . $_POST['book_id']);
        exit;
    }

    if ($tipo_arquivo_livro == 'server_url') {
        $url_arquivo_livro = $_POST['book_file_server_url'];
    }
    if ($tipo_arquivo_livro == 'local') {
        if ($_FILES['book_file_local']['name'] != "") {
            $caminho = "uploads/"; // Defina o caminho da pasta
            // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
            $nome_arquivo = html_entity_decode($_FILES['book_file_local']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $nome_arquivo = str_replace(" ", "-", $nome_arquivo);
            // Remover apenas caracteres que não podem estar em nomes de arquivo
            $nome_arquivo = preg_replace('/[<>:"|?*]/', '', $nome_arquivo);
            $arquivo_local = rand(0, 99999) . "_" . $nome_arquivo;

            $tmp = $_FILES['book_file_local']['tmp_name'];
            move_uploaded_file($tmp, $caminho . $arquivo_local);

            $caminho_arquivo = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/uploads/';
            $url_arquivo_livro = $caminho_arquivo . $arquivo_local;
        } else {
            $url_arquivo_livro = $linha['book_file_url'];
        }
    }

    // Controle da capa: só altera no banco se vier nova imagem
    $imagem_capa_livro = null;
    if (!empty($_FILES['book_cover_img']['name'])) {
        // Limpar nome do arquivo removendo HTML entities (como &ccedil; → ç)
        $nome_arquivo = html_entity_decode($_FILES['book_cover_img']['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $nome_arquivo = str_replace(" ", "-", $nome_arquivo);
        // Remover apenas caracteres que não podem estar em nomes de arquivo
        $nome_arquivo = preg_replace('/[<>:"|?*]/', '', $nome_arquivo);
        $imagem_capa_livro = rand(0, 99999) . "_" . $nome_arquivo;

        // Imagem principal
        $caminho_img = 'images/' . $imagem_capa_livro;
        $pic1 = compress_image($_FILES["book_cover_img"]["tmp_name"], $caminho_img, 80);

        // Atualizar o nome do arquivo para usar a extensão correta retornada pela compress_image
        $imagem_capa_livro = basename($pic1);

        // Miniatura
        $caminho_thumb = 'images/thumbs/' . $imagem_capa_livro;
        $thumb_pic1 = create_thumb_image($pic1, $caminho_thumb, '250', '350');
    }

    // Preparar dados básicos
    $dados = array(
        'cat_id'  =>  implode(',', $_POST['cat_id']),
        'aid'  =>  validate_input($_POST['aid']),
        'book_title'  =>  validate_input($_POST['book_title']),
        'book_description'  =>  validate_input($_POST['book_description'], true),
        'book_file_type'  =>  validate_input($_POST['book_file_type']),
        'book_file_url'  =>  validate_input($url_arquivo_livro)
    );

    // Só atualiza a capa se realmente tiver uma nova imagem
    if (!is_null($imagem_capa_livro)) {
        $dados['book_cover_img'] = validate_input($imagem_capa_livro);
    }

    // Verificar se seções foram selecionadas (campo opcional)
    if (isset($_POST['section_ids']) && is_array($_POST['section_ids']) && count($_POST['section_ids']) > 0) {
        $section_ids = implode(',', $_POST['section_ids']);
        $dados['section_ids'] = $section_ids;
    } else {
        // Se não selecionou nenhuma seção, definir como string vazia
        $dados['section_ids'] = '';
    }

    $editar_livro = Update('tbl_books', $dados, "WHERE id = '" . $_POST['book_id'] . "'");

    // Sincronizar relação livro <-> seções na tabela tbl_home_section
    $book_id_update = intval($_POST['book_id']);

    // Seções antigas associadas ao livro (antes da edição)
    $old_section_ids = array();
    if (isset($linha['section_ids']) && !empty($linha['section_ids'])) {
        $old_section_ids = array_filter(
            explode(',', $linha['section_ids']),
            function ($val) {
                return !empty($val) && is_numeric($val);
            }
        );
    }
    $old_section_ids = array_map('intval', $old_section_ids);

    // Novas seções selecionadas no formulário
    $new_section_ids = array();
    if (isset($_POST['section_ids']) && is_array($_POST['section_ids']) && count($_POST['section_ids']) > 0) {
        foreach ($_POST['section_ids'] as $section_id) {
            if (!empty($section_id) && is_numeric($section_id)) {
                $new_section_ids[] = intval($section_id);
            }
        }
    }

    // Determinar quais seções precisam ser atualizadas
    $sections_to_add = array_diff($new_section_ids, $old_section_ids);
    $sections_to_remove = array_diff($old_section_ids, $new_section_ids);
    $sections_to_update = array_unique(array_merge($sections_to_add, $sections_to_remove));

    if (!empty($sections_to_update)) {
        foreach ($sections_to_update as $section_id_int) {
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

                if (in_array($section_id_int, $new_section_ids, true)) {
                    // Garantir que o livro esteja presente na seção selecionada
                    if (!in_array($book_id_update, $current_books, true)) {
                        $current_books[] = $book_id_update;
                    }
                } else {
                    // Remover o livro das seções que foram desmarcadas
                    $current_books = array_filter(
                        $current_books,
                        function ($bookId) use ($book_id_update) {
                            return intval($bookId) !== $book_id_update;
                        }
                    );
                }

                $current_books = array_unique(array_map('intval', $current_books));
                $books_str = '';
                if (!empty($current_books)) {
                    $books_str = implode(',', $current_books);
                }

                $update_qry = "UPDATE tbl_home_section SET section_books = '" . $books_str . "' WHERE id = " . $section_id_int;
                mysqli_query($mysqli, $update_qry);
            }

            if ($section_res) {
                mysqli_free_result($section_res);
            }
        }
    }

    // Processar seleção de acervos (se houver)
    $table_exists = false;
    $check_table = @mysqli_query($mysqli, "SHOW TABLES LIKE 'livros_acervos'");
    if ($check_table && mysqli_num_rows($check_table) > 0) {
        $table_exists = true;
        @mysqli_free_result($check_table);
    }
    
    if ($table_exists) {
        // Deletar relacionamentos antigos
        $delete_acervos_qry = "DELETE FROM livros_acervos WHERE book_id = " . $book_id_update;
        @mysqli_query($mysqli, $delete_acervos_qry);
        
        // Inserir novos relacionamentos se houver
        if (isset($_POST['acervo_ids']) && is_array($_POST['acervo_ids']) && count($_POST['acervo_ids']) > 0) {
            $acervo_ids_validos = array();
            foreach ($_POST['acervo_ids'] as $acervo_id) {
                if (!empty($acervo_id) && is_numeric($acervo_id) && intval($acervo_id) > 0) {
                    $acervo_ids_validos[] = intval($acervo_id);
                }
            }
            
            if (!empty($acervo_ids_validos)) {
                foreach ($acervo_ids_validos as $acervo_id) {
                    $acervo_data = array(
                        'book_id' => $book_id_update,
                        'acervo_id' => intval($acervo_id)
                    );
                    $insert_acervo = Insert('livros_acervos', $acervo_data);
                    if ($insert_acervo === false) {
                        error_log("Erro ao inserir relacionamento livro-acervo: book_id=" . $book_id_update . ", acervo_id=" . $acervo_id);
                    }
                }
            }
        }
    }
    
    $_SESSION['msg'] = "11";
    header("Location:manage_books.php");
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
                            <h1><?php _e($titulo_pagina); ?></h1>
                        </div><!-- End Page Title -->
                        <!-- Floating Labels Form -->
                        <form class="row g-3" action="" name="addeditbook" method="post" enctype="multipart/form-data">
                            <br><br>
                            <input type="hidden" name="book_id" value="<?php _e($_GET['book_id']); ?>" />
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Categoria</label>
                                <select name="cat_id[]" multiple="" id="cat_select" class="form-control">
                                    <option value="" disabled>--Selecione a Categoria--</option>
                                    <?php
                                    while ($cat_row = mysqli_fetch_array($resultado_categoria)) {
                                        $selected = '';
                                        if (strpos($linha['cat_id'], $cat_row['cid']) !== false) {
                                            $selected = 'selected';
                                        }
                                    ?>
                                        <option value="<?php _e($cat_row['cid']); ?>" <?php echo $selected; ?>><?php _e($cat_row['category_name']); ?></option>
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
                                    while ($author_row = mysqli_fetch_array($resultado_autor)) {
                                        $selected = '';
                                        if ($linha['aid'] == $author_row['author_id']) {
                                            $selected = 'selected';
                                        }
                                    ?>
                                        <option value="<?php _e($author_row['author_id']); ?>" <?php echo $selected; ?>><?php _e($author_row['author_name']); ?></option>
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
                                            $selected = '';
                                            if (in_array($acervo_row['id'], $acervos_associados)) {
                                                $selected = 'selected';
                                            }
                                    ?>
                                            <option value="<?php _e($acervo_row['id']); ?>" <?php echo $selected; ?>><?php _e($acervo_row['nome']); ?></option>
                                    <?php
                                        }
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
                                    while ($section_row = mysqli_fetch_array($resultado_section)) {
                                        $selected = '';
                                        if (isset($linha['section_ids']) && !empty($linha['section_ids'])) {
                                            $section_ids_array = explode(',', $linha['section_ids']);
                                            if (in_array($section_row['id'], $section_ids_array)) {
                                                $selected = 'selected';
                                            }
                                        }
                                    ?>
                                        <option value="<?php _e($section_row['id']); ?>" <?php echo $selected; ?>><?php _e($section_row['section_title']); ?></option>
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
                                <input type="text" class="form-control" name="book_title" id="floatingName" placeholder="Preencha o título do livro" value="<?php _e($linha['book_title']); ?>" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Descrição do Livro</label>
                                <textarea name="book_description" id="book_description" class="form-control"><?php echo htmlspecialchars($linha['book_description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                <script>
                                    CKEDITOR.replace('book_description');
                                </script>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Imagem de Capa do Livro</label>
                                <input type="file" name="book_cover_img" class="form-control" value="fileupload" accept=".png,.PNG,.jpg,.JPG,.jpeg,.JPEG" onchange="fileValidation()" id="fileupload_img">
                                <div class="fileupload_img" id="uploadPreview_img">
                                    <?php if (!empty($linha['book_cover_img'])) { ?>
                                        <img type="image" src="images/<?php _e($linha['book_cover_img']); ?>" alt="image" style="width: 250px;height: 350px; margin-top: 10px;" />
                                    <?php } else { ?>
                                        <img type="image" src="assets/img/add-image.png" alt="image" style="width: 250px;height: 350px; margin-top: 10px;" />
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Tipo de Arquivo</label>
                                <select name="book_file_type" id="book_file_type" class="form-control label ui selection fluid dropdown">
                                    <option value="server_url" <?php echo ($linha['book_file_type'] == 'server_url') ? 'selected' : ''; ?>>Do Servidor</option>
                                    <option value="local" <?php echo ($linha['book_file_type'] == 'local') ? 'selected' : ''; ?>>Do Computador</option>
                                </select>
                            </div>
                            <div class="col-12" id="book_url_display" style="<?php echo ($linha['book_file_type'] == 'server_url') ? 'display:block;' : 'display:none;'; ?>">
                                <label for="inputNanme4" class="form-label">URL do Arquivo</label>
                                <input type="text" class="form-control" name="book_file_server_url" placeholder="Preencha a URL do livro" value="<?php echo ($linha['book_file_type'] == 'server_url') ? htmlspecialchars($linha['book_file_url'], ENT_QUOTES, 'UTF-8') : ''; ?>" class="form-control">
                            </div>
                            <div class="col-12" id="book_local_display" style="<?php echo ($linha['book_file_type'] == 'local') ? 'display:block;' : 'display:none;'; ?>">
                                <label for="inputNanme4" class="form-label">Arquivo do Livro</label>
                                <input type="file" class="form-control" name="book_file_local" class="form-control" accept=".pdf,.epub">
                                <br><span class="badge bg-danger">APENAS ARQUIVOS PDF OU EPUB.</span>
                                <?php if ($linha['book_file_type'] == 'local' && !empty($linha['book_file_url'])) { ?>
                                    <br><span class="badge bg-info">Arquivo atual: <?php echo basename($linha['book_file_url']); ?></span>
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

        // Inicializar Select2 para Acervos (múltipla seleção)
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
