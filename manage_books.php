<?php
$page_title = "Gerenciar Livros";
$add_page_title = "Adicionar Livros";
include('includes/header.php');

$_GET = validate_input($_GET);
$tableName = "tbl_books";
$targetpage = "manage_books.php";
$limit = 10;

$searchInput = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if($searchInput != "")
{
    $query = "SELECT COUNT(*) as num FROM tbl_books
    LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
    LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id
    WHERE tbl_books.book_title like '%$searchInput%'";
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
    $books_qry = "SELECT * FROM tbl_books
  LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
  LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id
  WHERE tbl_books.book_title like '%$searchInput%' ORDER BY tbl_books.id DESC LIMIT $start, $limit";
} else {
    $books_qry = "SELECT * FROM tbl_books
							LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
							LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id
						 ORDER BY tbl_books.id DESC LIMIT $start, $limit";
}

$books_result = mysqli_query($mysqli, $books_qry);

$cat_qry = "SELECT * FROM tbl_category";
$cat_result = mysqli_query($mysqli, $cat_qry);
if (!$cat_result) {
    die("Erro na consulta SQL: " . mysqli_error($mysqli));
}
$categories = array();
while ($row = mysqli_fetch_array($cat_result)) {
    $categories[$row['cid']] = $row['category_name'];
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
                <input class="form-control input-sm" placeholder="Pesquise aqui..." aria-controls="DataTables_Table_0" type="search" name="keyword" value="<?php if (isset($_GET['keyword'])) {
                                                                                                                                                                _e($_GET['keyword']);
                                                                                                                                                            } ?>" required>
            </form>
        </div>
        <div class="col-lg-3 float-right">
            <div class="d-flex justify-content-end">
                <a href="add_book.php?add=yes">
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
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Categoria</th>
                                    <th>Autor</th>
                                    <th>Título</th>
                                    <th>Imagem</th>
                                    <th>Destaque</th>
                                    <th>Status</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($books_row = mysqli_fetch_array($books_result)) {
                                ?>
                                    <tr>
                                        <td>
                                            <?php
                                            $cat_ids = explode(',', $books_row['cat_id']);
                                            foreach ($cat_ids as $cat_id) {
                                                if (isset($categories[$cat_id])) {
                                                    _e($categories[$cat_id] . ",");
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td><?php _e($books_row['author_name']); ?></td>
                                        <td><?php _e($books_row['book_title']); ?></td>
                                        <td>
                                            <img src="images/thumbs/<?php _e($books_row['book_cover_img']); ?>" style="height: 200px;" />
                                        </td>
                                        <td>
                                            <?php if ($books_row['featured'] != "0") { ?>

                                                <a title="Alterar destaque" class="toggle_btn_af" href="javascript:void(0)" data-id="<?php _e($books_row['id']); ?>" data-action="featured_deactive" data-column="featured"><span class="btn btn-primary"><i class="fa fa-check" aria-hidden="true"></i><span>Ativar</span></span></a>

                                            <?php } else { ?>

                                                <a title="Alterar Status" class="toggle_btn_af" href="javascript:void(0)" data-id="<?php _e($books_row['id']); ?>" data-action="featured_active" data-column="featured"><span class="btn btn-danger"><i class="fa fa-check" aria-hidden="true"></i><span>Desativar </span></span></a>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php if ($books_row['status'] != "0") { ?>
                                                <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($books_row['id']); ?>" data-action="deactive" data-column="status"><span class="btn btn-primary"><i class="fa fa-check" aria-hidden="true"></i><span>Ativar</span></span></a>

                                            <?php } else { ?>
                                                <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($books_row['id']); ?>" data-action="active" data-column="status"><span class="btn btn-danger"><i class="fa fa-check" aria-hidden="true"></i><span>Desativar </span></span></a>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a href="edit_book.php?book_id=<?php _e($books_row['id']); ?>" class="btn btn-primary">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="javascript:void(0)" data-id="<?php _e($books_row['id']); ?>" class="btn btn-danger btn_delete_a btn_cust" data-toggle="tooltip" data-tooltip="Excluir!">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                        <!-- Fim da tabela com linhas alternadas -->
                    </div>
                    </div>
                    <div class="col-md-12 col-xs-12 d-flex justify-content-end paginationRight">
                        <nav aria-label="Navegação de página">
                            <?php 
                                include("pagination.php");
                            ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script type="text/javascript">
        $(".toggle_btn_a").on("click", function(e) {
            e.preventDefault();

            var _for = $(this).data("action");
            var _id = $(this).data("id");
            var _column = $(this).data("column");
            var _table = 'tbl_books';

            $.ajax({
                type: 'post',
                url: 'processdata.php',
                dataType: 'json',
                data: {
                    id: _id,
                    for_action: _for,
                    column: _column,
                    table: _table,
                    'action': 'toggle_status',
                    'tbl_id': 'id'
                },
                success: function(res) {
                    if (res.status == '1') {
                        location.reload();
                    }
                }
            });

        });
        $(".toggle_btn_af").on("click", function(e) {
            e.preventDefault();

            var _for = $(this).data("action");
            var _id = $(this).data("id");
            var _column = $(this).data("column");
            var _table = 'tbl_books';

            $.ajax({
                type: 'post',
                url: 'processdata.php',
                dataType: 'json',
                data: {
                    id: _id,
                    for_action: _for,
                    column: _column,
                    table: _table,
                    'action': 'book_featured_status',
                    'tbl_id': 'id'
                },
                success: function(res) {
                    console.log(res);
                    if (res.status == '1') {
                        location.reload();
                    }
                }
            });

        });
        $(".btn_delete_a").click(function(e) {
            e.preventDefault();

            var _ids = $(this).data("id");

            swal({
                    title: "Você tem certeza?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    cancelButtonClass: "btn-warning",
                    confirmButtonText: "Sim",
                    cancelButtonText: "Não",
                    closeOnConfirm: false,
                    closeOnCancel: false,
                    showLoaderOnConfirm: true
                },
                function(isConfirm) {
                    if (isConfirm) {

                        $.ajax({
                            type: 'post',
                            url: 'processdata.php',
                            dataType: 'json',
                            data: {
                                id: _ids,
                                'action': 'multi_delete',
                                'tbl_nm': 'tbl_books'
                            },
                            success: function(res) {
                                console.log(res);
                                if (res.status == '1') {
                                    swal({
                                        title: "Sucesso",
                                        text: "Livro excluído...",
                                        type: "success"
                                    }, function() {
                                        location.reload();
                                    });
                                }
                            }
                        });
                    } else {
                        swal.close();
                    }
                });
        });
    </script>
</main>
<?php include("includes/footer.php"); ?>
