<?php
header('Content-Type: text/html; charset=utf8');
$page_title = 'Adicionar Seção';
include("includes/header.php");

if (isset($_POST['submit']) and isset($_GET['add'])  && PURCHASE == '') {
    if (
        empty(validate_input($_POST['section_title']))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_section.php?add=yes");
        exit;
    }

    // Tratamento de caracteres especiais
    $section_title = mysqli_real_escape_string($mysqli, $_POST['section_title']);

    // Bloquear título duplicado (case-insensitive: teatro, Teatro, TEATRO, etc.)
    if (section_title_exists($section_title)) {
        $_SESSION['msg'] = "19";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = isset($client_lang['19']) ? $client_lang['19'] : "Já existe uma seção com este título.";
        header("Location:add_section.php?add=yes");
        exit;
    }

    // Processar livros selecionados (opcional)
    $section_books = '';
    if (isset($_POST['section_books']) && is_array($_POST['section_books']) && count($_POST['section_books']) > 0) {
        // Filtrar valores vazios e garantir que são numéricos
        $books_filtered = array_filter($_POST['section_books'], function($book_id) {
            return !empty($book_id) && is_numeric($book_id);
        });
        if (!empty($books_filtered)) {
            $section_books = implode(',', $books_filtered);
        }
    }

    $data = array(
        'section_title' =>  $section_title,
        'section_books' =>  $section_books
    );

    $qry = Insert('tbl_home_section', $data);
    $_SESSION['msg'] = "10";
    header("Location:home_section.php");
    exit;
}

$count = 0;
if (isset($_GET['section_id'])) {
    $qry = "SELECT * FROM tbl_home_section where id='" . $_GET['section_id'] . "'";
    $result = mysqli_query($mysqli, $qry);
    $row = mysqli_fetch_assoc($result);
    $count = $result->num_rows;
}

if (isset($_POST['submit']) and isset($_POST['section_id']) && PURCHASE == '') {
    if (
        empty(validate_input($_POST['section_title']))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_section.php?section_id=" . $_POST['section_id']);
        exit;
    }

    // Tratamento de caracteres especiais
    $section_title = mysqli_real_escape_string($mysqli, $_POST['section_title']);

    // Bloquear título duplicado (excluindo a seção atual)
    if (section_title_exists($section_title, $_POST['section_id'])) {
        $_SESSION['msg'] = "19";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = isset($client_lang['19']) ? $client_lang['19'] : "Já existe uma seção com este título.";
        header("Location:add_section.php?section_id=" . $_POST['section_id']);
        exit;
    }

    // Processar livros selecionados (opcional)
    $section_books = '';
    if (isset($_POST['section_books']) && is_array($_POST['section_books']) && count($_POST['section_books']) > 0) {
        // Filtrar valores vazios e garantir que são numéricos
        $books_filtered = array_filter($_POST['section_books'], function($book_id) {
            return !empty($book_id) && is_numeric($book_id);
        });
        if (!empty($books_filtered)) {
            $section_books = implode(',', $books_filtered);
        }
    }

    $data = array(
        'section_title' =>  $section_title,
        'section_books' =>  $section_books
    );

    $section_edit = Update('tbl_home_section', $data, "WHERE id = '" . $_POST['section_id'] . "'");

    $_SESSION['msg'] = "11";
    header("Location:home_section.php");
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
                        <?php if (isset($_SESSION['error_message'])) : ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Erro:</strong> <?php echo htmlspecialchars($_SESSION['error_message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                            </div>
                            <?php unset($_SESSION['error_message']); ?>
                        <?php endif; ?>
                        <!-- Floating Labels Form -->
                        <form class="row g-3" action="" method="post" enctype="multipart/form-data">
                            <br><br>
                            <?php if (isset($_GET['section_id'])) { ?>
                                <input type="hidden" name="section_id" value="<?php _e($_GET['section_id']); ?>" />
                            <?php } ?>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">Título da Seção</label>
                                <input type="text" class="form-control" name="section_title" id="floatingName" value="<?php if ($count > 0) {
                                                                                                                            _e($row['section_title']);
                                                                                                                        } ?>" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="inputNanme4" class="form-label">
                                    Livros <span class="text-muted" style="font-size: 0.875rem; font-weight: normal;">(Opcional)</span>
                                </label>
                                <select name="section_books[]" multiple="" class="form-control label ui selection fluid dropdown">
                                    <option value="">--Selecionar Livro (Opcional)--</option>
                                    <?php
                                    $sql = "SELECT * FROM tbl_books WHERE tbl_books.`status`='1' ORDER BY `id` DESC";
                                    $res = mysqli_query($mysqli, $sql);
                                    while ($row_books = mysqli_fetch_array($res)) {
                                        $selected = '';
                                        if ($count > 0) {
                                            $section_books = explode(',', $row['section_books']);
                                            if (in_array($row_books['id'], $section_books)) {
                                                $selected = 'selected';
                                            }
                                        }
                                    ?>
                                        <option value="<?php _e($row_books['id']); ?>" <?php echo $selected; ?>><?php _e($row_books['book_title']); ?></option>
                                    <?php }
                                    mysqli_free_result($res);
                                    ?>
                                </select>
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
<?php include("includes/footer.php"); ?>