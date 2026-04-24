<?php
$page_title = "Gerenciar Comentários";
include('includes/header.php');

function info_livro($livro_id)
{
    global $mysqli;

    $query = "SELECT * FROM Sites WHERE Sites.`id`='$livro_id'";
    $sql = mysqli_query($mysqli, $query) or die(mysqli_error());
    $row = mysqli_fetch_assoc($sql);

    return $row['book_title'];
}

function total_comentarios($livro_id)
{
    global $mysqli;

    $query = "SELECT COUNT(*) AS total_comentarios FROM Comentarios_site WHERE `book_id`='$livro_id'";
    $sql = mysqli_query($mysqli, $query) or die(mysqli_error());
    $row = mysqli_fetch_assoc($sql);

    return stripslashes($row['total_comentarios']);
}

$tableName = "Comentarios_site";
$targetpage = "gerenciar_comentarios.php";

$usuarios_qry = "SELECT comment.`id`, user.name, comment.`book_id`, max(comment.`comment_on`) as comment_on FROM
                Comentarios_site comment
                LEFT JOIN tbl_users user 
                ON comment.`user_id`=user.`id`
                GROUP BY comment.`book_id`
                ORDER BY comment.`id` DESC";

$usuarios_result = mysqli_query($mysqli, $usuarios_qry);
?>
<style>
    .datatable-table>thead>tr>th {
        vertical-align: super;
        text-align: center;
        border-bottom: 1px solid #d9d9d9;
    }
    td
    {
        vertical-align: middle;
        height: 70px !important;
    }
</style>
<main id="main" class="main">

    <div class="row">
        <div class="col-lg-3">
            <div class="pagetitle">
                <h1><?php _e($page_title); ?></h1>
            </div>
        </div>
    </div><br>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th>Título do Site</th>
                                    <th>Nome do Usuário</th>
                                    <th>Total de Comentários</th>
                                    <th>Último Comentário</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                while ($usuarios_row = mysqli_fetch_array($usuarios_result)) {

                                ?>
                                    <tr class="td <?= $usuarios_row['book_id'] ?>">
                                        <td>
                                            <?php _e(info_livro($usuarios_row['book_id'])); ?>
                                        </td>
                                        <td>
                                            <?php _e($usuarios_row['name']); ?>
                                        </td>
                                        <td>
                                            <a href="ver_comentarios.php?book_id=<?= $usuarios_row['book_id'] ?>"><?php _e(total_comentarios($usuarios_row['book_id'])); ?> Comentários</a>
                                        </td>
                                        <td>
                                            <?= date('d-m-Y', $usuarios_row['comment_on']); ?>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" data-id="<?php _e($usuarios_row['book_id']); ?>" class="btn btn-danger btn_delete" data-toggle="tooltip" data-tooltip="Deletar"><i class="bi bi-trash-fill"></i></a>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                        <!-- Fim da tabela com linhas alternadas -->
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include("includes/footer.php"); ?>
