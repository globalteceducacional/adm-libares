<?php
include("includes/header.php");
$page_title = "Gerenciar Usuários";
$add_page_title = "Adicionar Usuários";

$_GET = validate_input($_GET);
$tableName = "tbl_users";
$targetpage = "manage_users.php";
$limit = 10;

$searchInput = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if ($searchInput != "") {
    $query = "SELECT COUNT(*) as num  FROM tbl_users WHERE `name` LIKE '%$searchInput%' OR `email` LIKE '%$searchInput%'";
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
    $sql_query = "SELECT * FROM tbl_users WHERE `name` LIKE '%$searchInput%' OR `email` LIKE '%$searchInput%' ORDER BY tbl_users.`id` DESC LIMIT $start, $limit";
    $users_result = mysqli_query($mysqli, $sql_query) or die(mysqli_error($mysqli));
} else {
    $sql_query = "SELECT * FROM tbl_users ORDER BY tbl_users.`id` DESC LIMIT $start, $limit";
    $users_result = mysqli_query($mysqli, $sql_query) or die(mysqli_error($mysqli));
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
                <input class="form-control input-sm" placeholder="Pesquisar aqui..." aria-controls="DataTables_Table_0" type="search" name="keyword" value="<?php if (isset($_GET['keyword'])) {
                                                                                                                                                                _e($_GET['keyword']);
                                                                                                                                                            } ?>" required>
            </form>
        </div>
        <div class="col-lg-3 float-right">
            <div class="d-flex justify-content-end">
                <a href="add_user.php?add=yes">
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
                                        <th>Tipo de Usuário</th>
                                        <th>Nome</th>
                                        <th>Imagem</th>
                                        <th>E-mail</th>
                                        <th>Telefone</th>
                                        <th>Status</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($users_row = mysqli_fetch_array($users_result)) {
                                    ?>
                                        <tr>
                                            <td><?php _e($users_row['user_type']); ?></td>
                                            <td><?php _e($users_row['name']); ?></td>
                                            <td>
                                                <?php
                                                if ($users_row['user_type'] == 'Google' || $users_row['user_type'] == 'Facebook') {
                                                    if (empty($users_row['user_image'])) {
                                                ?>
                                                        <img src="images/add-image.png" class="rounded-circle" style="border-radius: 60% !important;width: 81px;height: 81px;" />
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <img src="<?php _e($users_row['user_image']); ?>" class="rounded-circle" style="border-radius: 60% !important;width: 81px;height: 81px;" />
                                                    <?php
                                                    }
                                                } else {
                                                    if (empty($users_row['user_image'])) {
                                                    ?>
                                                        <img src="images/add-image.png" class="rounded-circle" style="border-radius: 60% !important;width: 81px;height: 81px;" />
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <img src="images/<?php _e($users_row['user_image']); ?>" class="rounded-circle" style="border-radius: 60% !important;width: 81px;height: 81px;" />
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </td>

                                            <td><?php _e($users_row['email']); ?></td>
                                            <td><?php _e($users_row['phone']); ?></td>
                                            <td>
                                                <?php if ($users_row['status'] != "0") { ?>
                                                    <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($users_row['id']); ?>" data-action="deactive" data-column="status"><span class="btn btn-primary"><i class="fa fa-check" aria-hidden="true"></i><span>Habilitar</span></span></a>

                                                <?php } else { ?>
                                                    <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($users_row['id']); ?>" data-action="active" data-column="status"><span class="btn btn-danger"><i class="fa fa-check" aria-hidden="true"></i><span>Desabilitar </span></span></a>
                                                <?php } ?>
                                            </td>
                                            <td>
                                                <a href="add_user.php?user_id=<?php _e($users_row['id']); ?>" class="btn btn-primary">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="javascript:void(0)" data-id="<?php _e($users_row['id']); ?>" class="btn btn-danger btn_delete_a btn_cust" data-toggle="tooltip" data-tooltip="Excluir!">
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
                        <nav aria-label="Navegação de páginas">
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
            var _table = 'tbl_users';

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
            var _table = 'tbl_users';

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
                                        text: "Usuário excluído.",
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
