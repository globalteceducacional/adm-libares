<?php
include("includes/header.php");
$page_title = "Seções da Página Inicial";
$add_page_title = "Adicionar Seção";

$_GET = validate_input($_GET);
$tableName = "tbl_home_section";
$targetpage = "home_section.php";
$limit = 10;

$searchInput = $_GET['keyword'];
if($searchInput != "")
{
    $query = "SELECT COUNT(*) as num FROM tbl_home_section WHERE `section_title` LIKE '%$searchInput%'";
    $total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query));
    $total_pages = $total_pages['num'];
}
else
{
    $query = "SELECT COUNT(*) as num FROM $tableName";
    $total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query));
    $total_pages = $total_pages['num'];
}

$stages = 3;
$page = 0;
if (isset($_GET['page'])) {
    $page = mysqli_real_escape_string($mysqli, $_GET['page']);
}
if ($page) {
    $start = ($page - 1) * $limit;
} else {
    $start = 0;
}

if ($searchInput != "") {
    $sql_query = "SELECT * FROM tbl_home_section WHERE (`section_title` LIKE '%$searchInput%') ORDER BY tbl_home_section.`id` DESC LIMIT $start, $limit";
} else {
    $sql_query = "SELECT * FROM tbl_home_section ORDER BY tbl_home_section.`id` DESC LIMIT $start, $limit";
}
$result = mysqli_query($mysqli, $sql_query) or die(mysqli_error($mysqli));

function get_books_info($ids)
{
    global $mysqli;

    // Verificar se há IDs válidos
    if (empty($ids) || (is_array($ids) && count($ids) == 0) || (is_array($ids) && count(array_filter($ids)) == 0)) {
        return '<span class="text-muted">Nenhum livro adicionado</span>';
    }

    // Filtrar valores vazios do array
    $ids = array_filter($ids, function($id) {
        return !empty($id) && is_numeric($id);
    });

    // Se ainda não houver IDs válidos após filtrar
    if (empty($ids)) {
        return '<span class="text-muted">Nenhum livro adicionado</span>';
    }

    $ids_str = implode(',', array_map('intval', $ids));
    $query = "SELECT `book_title` FROM tbl_books WHERE `id` IN ($ids_str)";
    $sql = mysqli_query($mysqli, $query) or die(mysqli_error($mysqli));

    $title = '';
    while ($row = mysqli_fetch_assoc($sql)) {
        $title .= stripslashes($row['book_title']) . ',<br/>';
    }
    $title = rtrim($title, ',<br/>');
    return $title ?: '<span class="text-muted">Nenhum livro encontrado</span>';
}

/**
 * Retorna todos os IDs de livros associados a uma seção,
 * considerando tanto tbl_home_section.section_books quanto tbl_books.section_ids.
 */
function get_all_book_ids_for_section($section_id, $section_books_csv = '')
{
    global $mysqli;

    $section_id = intval($section_id);
    if ($section_id <= 0) {
        return array();
    }

    $ids = array();

    // IDs que já estão gravados em tbl_home_section.section_books
    if (!empty($section_books_csv)) {
        $from_section = explode(',', $section_books_csv);
        foreach ($from_section as $id) {
            $id = trim($id);
            if (!empty($id) && is_numeric($id)) {
                $ids[] = intval($id);
            }
        }
    }

    // IDs vindos de tbl_books.section_ids (quando o vínculo é feito no cadastro/edição do livro)
    $query_books = "SELECT id FROM tbl_books WHERE status = '1' AND section_ids IS NOT NULL AND section_ids <> '' AND FIND_IN_SET(" . $section_id . ", section_ids)";
    $res_books = mysqli_query($mysqli, $query_books);
    if ($res_books) {
        while ($row = mysqli_fetch_assoc($res_books)) {
            if (!empty($row['id']) && is_numeric($row['id'])) {
                $ids[] = intval($row['id']);
            }
        }
        mysqli_free_result($res_books);
    }

    // Remover duplicados e garantir apenas inteiros válidos
    $ids = array_unique(array_filter($ids, function ($id) {
        return !empty($id) && is_numeric($id);
    }));

    return array_map('intval', $ids);
}
?>
<main id="main" class="main">
    <div class="row">
        <div class="col-lg-3">
            <div class="pagetitle">
                <h1><?php _e($page_title); ?></h1>
            </div>
        </div>
        <div class="col-lg-6">
            <form method="GET" id="searchForm" action="">
                <input class="form-control input-sm" placeholder="Pesquise aqui..." type="search" name="keyword" value="<?php if (isset($_GET['keyword'])) { _e($_GET['keyword']); } ?>" required>
            </form>
        </div>
        <div class="col-lg-3 float-right">
            <div class="d-flex justify-content-end">
                <a href="add_section.php?add=yes">
                    <button type="button" class="btn btn-outline-primary btn-lg"><?php _e($add_page_title); ?></button>
                </a>
            </div>
        </div>
    </div><br>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Livros</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($row_data = mysqli_fetch_array($result)) {
                                ?>
                                    <tr>
                                        <td><?php _e($row_data['section_title']); ?></td>
                                        <td><?php 
                                            $section_id = isset($row_data['id']) ? intval($row_data['id']) : 0;
                                            $section_books_csv = isset($row_data['section_books']) ? $row_data['section_books'] : '';

                                            $all_book_ids = get_all_book_ids_for_section($section_id, $section_books_csv);

                                            if (!empty($all_book_ids)) {
                                                echo get_books_info($all_book_ids);
                                            } else {
                                                echo '<span class="text-muted">Nenhum livro adicionado</span>';
                                            }
                                        ?></td>
                                        <td>
                                            <?php if ($row_data['status'] != "0") { ?>
                                                <a class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row_data['id']); ?>" data-action="deactive" data-column="status">
                                                    <span class="btn btn-primary"><i class="fa fa-check"></i> Habilitar</span>
                                                </a>
                                            <?php } else { ?>
                                                <a class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row_data['id']); ?>" data-action="active" data-column="status">
                                                    <span class="btn btn-danger"><i class="fa fa-times"></i> Desabilitar</span>
                                                </a>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="edit_section.php?section_id=<?php _e($row_data['id']); ?>" class="btn btn-primary"><i class="bi bi-pencil-square"></i></a>
                                            <a href="javascript:void(0)" data-id="<?php _e($row_data['id']); ?>" class="btn btn-danger btn_delete_a"><i class="bi bi-trash-fill"></i></a>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 d-flex justify-content-end">
                        <nav>
                            <?php include("pagination.php"); ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<script type="text/javascript">
    $(".toggle_btn_a").on("click", function(e) {
        e.preventDefault();
        var _id = $(this).data("id");
        var _action = $(this).data("action");
        var _table = 'tbl_home_section';

        $.ajax({
            type: 'post',
            url: 'processdata.php',
            dataType: 'json',
            data: { id: _id, for_action: _action, table: _table, action: 'toggle_status', tbl_id: 'id' },
            success: function(res) {
                if (res.status == '1') {
                    location.reload();
                }
            }
        });
    });
    $(".btn_delete_a").click(function(e) {
        e.preventDefault();
        var _id = $(this).data("id");
        var _table = 'tbl_home_section';

        swal({
            title: "Tem certeza que deseja excluir?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Sim",
            cancelButtonText: "Não",
            showLoaderOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: 'post',
                    url: 'processdata.php',
                    dataType: 'json',
                    data: { id: _id, action: 'multi_delete', tbl_nm: _table },
                    success: function(res) {
                        if (res.status == '1') {
                            swal("Sucesso", "Seção excluída.", "success", function() { location.reload(); });
                        }
                    }
                });
            }
        });
    });
</script>
<?php include("includes/footer.php"); ?>
