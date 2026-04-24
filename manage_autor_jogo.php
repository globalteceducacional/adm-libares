<?php
include("includes/header.php");
$page_title = "Gerenciar Autores";
$add_page_title = "Adicionar Autor";

$_GET = validate_input($_GET);
$tableName = "Autores_jogo";
$targetpage = "manage_autor_jogo.php";
$limit = 10;

$searchInput = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if ($searchInput != "") {
    $query = "SELECT COUNT(*) as num  FROM Autores_jogo WHERE `author_name` LIKE '%$searchInput%'";
    $total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query));
    $total_pages = $total_pages['num'];
} else {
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
    $author_qry = "SELECT * FROM Autores_jogo WHERE author_name like '%$searchInput%' ORDER BY author_id DESC LIMIT $start, $limit";
    $result = mysqli_query($mysqli, $author_qry);
} else {
    $author_qry = "SELECT * FROM Autores_jogo ORDER BY author_id DESC LIMIT $start, $limit";
    $result = mysqli_query($mysqli, $author_qry);
}

if (isset($_GET['author_id'])) {
    Delete('Autores_jogo', 'author_id=' . $_GET['author_id'] . '');

    $_SESSION['msg'] = "12";
    header("Location:manage_autor_jogo.php");
    exit;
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
                <a href="add_autor_jogo.php?add=yes">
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
                                        <th>Nome do Autor</th>
                                        <th>Imagem do Autor</th>
                                        <th>Status</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <tr>
                                            <td><?php _e($row['author_name']); ?></td>
                                            <td>
                                                <?php if (empty($row['author_image'])) { ?>
                                                    <img src="assets/images/add-image.png" alt="Sem imagem" />
                                                <?php } else { ?>
                                                    <img src="images/thumbs/<?php _e($row['author_image']); ?>" style="height: 200px;" />
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <?php if ($row['a_status'] != "0") { ?>
                                                    <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row['author_id']); ?>" data-action="deactive" data-column="a_status">
                                                        <span class="btn btn-primary">
                                                            <i class="fa fa-check" aria-hidden="true"></i>
                                                            <span>Habilitado</span>
                                                        </span>
                                                    </a>
                                                <?php } else { ?>
                                                    <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row['author_id']); ?>" data-action="active" data-column="a_status">
                                                        <span class="btn btn-danger">
                                                            <i class="fa fa-times" aria-hidden="true"></i>
                                                            <span>Desabilitado</span>
                                                        </span>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <a href="edit_autor_jogo.php?author_id=<?php _e($row['author_id']); ?>" class="btn btn-primary" title="Editar">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="javascript:void(0)" data-id="<?php _e($row['author_id']); ?>" class="btn btn-danger btn_delete_a btn_cust" data-toggle="tooltip" data-tooltip="Excluir!">
                                                    <i class="bi bi-trash-fill"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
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
            var _table = 'Autores_jogo';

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
                    'tbl_id': 'author_id'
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
            var _table = 'Autores_jogo';

            swal({
                    title: "Tem certeza que deseja excluir?",
                    type: "warning",
                    showCancelButton: true,
                    cancelButtonClass: "btn-warning",
                    confirmButtonClass: "btn-danger",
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
                                'tbl_nm': _table
                            },
                            success: function(res) {
                                console.log(res);
                                if (res.status == '1') {
                                    swal({
                                        title: "Sucesso",
                                        text: "Autor excluído.",
                                        type: "success"
                                    }, function() {
                                        location.reload();
                                    });
                                } else if (res.status == '-2') {
                                    swal(res.message);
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
