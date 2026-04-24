<?php
include("includes/header.php");
$page_title = "Gerenciar Acervos";
$add_page_title = "Adicionar Acervo";

$_GET = validate_input($_GET);
$tableName = "acervos";
$targetpage = "manage_acervo.php";
$limit = 10;

$searchInput = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if ($searchInput != "") {
    $query = "SELECT COUNT(*) as num FROM acervos WHERE `nome` LIKE '%$searchInput%' OR `descricao` LIKE '%$searchInput%'";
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
    $sql_query = "SELECT acervos.*, 
                  COUNT(DISTINCT livros_acervos.book_id) as total_livros,
                  COUNT(DISTINCT tbl_users.id) as total_usuarios
                  FROM acervos 
                  LEFT JOIN livros_acervos ON acervos.id = livros_acervos.acervo_id
                  LEFT JOIN tbl_users ON acervos.id = tbl_users.acervo_id
                  WHERE (acervos.`nome` LIKE '%$searchInput%' OR acervos.`descricao` LIKE '%$searchInput%')
                  GROUP BY acervos.id
                  ORDER BY acervos.`id` DESC LIMIT $start, $limit";
    $result = mysqli_query($mysqli, $sql_query) or die(mysqli_error($mysqli));
} else {
    $sql_query = "SELECT acervos.*, 
                  COUNT(DISTINCT livros_acervos.book_id) as total_livros,
                  COUNT(DISTINCT tbl_users.id) as total_usuarios
                  FROM acervos 
                  LEFT JOIN livros_acervos ON acervos.id = livros_acervos.acervo_id
                  LEFT JOIN tbl_users ON acervos.id = tbl_users.acervo_id
                  GROUP BY acervos.id
                  ORDER BY acervos.`id` DESC LIMIT $start, $limit";
    $result = mysqli_query($mysqli, $sql_query) or die(mysqli_error($mysqli));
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
                <input class="form-control input-sm" placeholder="Pesquisar por nome ou descrição..." aria-controls="DataTables_Table_0" type="search" name="keyword" value="<?php if (isset($_GET['keyword'])) {
                                                                                                                                                                _e($_GET['keyword']);
                                                                                                                                                            } ?>" required>
            </form>
        </div>
        <div class="col-lg-3 float-right">
            <div class="d-flex justify-content-end">
                <a href="add_acervo.php?add=yes">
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
                                        <th>ID</th>
                                        <th>Nome do Acervo</th>
                                        <th>Descrição</th>
                                        <th>Total de Livros</th>
                                        <th>Total de Usuários</th>
                                        <th>Status</th>
                                        <th>Data de Criação</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                            <tr>
                                                <td><?php _e($row['id']); ?></td>
                                                <td><strong><?php _e($row['nome']); ?></strong></td>
                                                <td>
                                                    <?php 
                                                    $descricao = $row['descricao'];
                                                    if (strlen($descricao) > 50) {
                                                        echo htmlspecialchars(substr($descricao, 0, 50)) . '...';
                                                    } else {
                                                        _e($descricao);
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php _e($row['total_livros']); ?> livros</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success"><?php _e($row['total_usuarios']); ?> usuários</span>
                                                </td>
                                                <td>
                                                    <?php if ($row['status'] != "0") { ?>
                                                        <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row['id']); ?>" data-action="deactive" data-column="status" data-table="acervos"><span class="btn btn-primary btn-sm"><i class="fa fa-check" aria-hidden="true"></i><span>Ativo</span></span></a>
                                                    <?php } else { ?>
                                                        <a title="Alterar Status" class="toggle_btn_a" href="javascript:void(0)" data-id="<?php _e($row['id']); ?>" data-action="active" data-column="status" data-table="acervos"><span class="btn btn-danger btn-sm"><i class="fa fa-times" aria-hidden="true"></i><span>Inativo</span></span></a>
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <a href="add_acervo.php?acervo_id=<?php _e($row['id']); ?>" title="Editar">
                                                        <button type="button" class="btn btn-sm btn-primary">
                                                            <i class="fa fa-edit"></i> Editar
                                                        </button>
                                                    </a>
                                                    <a href="javascript:void(0)" title="Deletar" onclick="deleteAcervo(<?php _e($row['id']); ?>, '<?php _e(addslashes($row['nome'])); ?>')">
                                                        <button type="button" class="btn btn-sm btn-danger">
                                                            <i class="fa fa-trash"></i> Deletar
                                                        </button>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                <p class="text-muted">Nenhum acervo encontrado.</p>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <?php
                        include("pagination.php");
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<script type="text/javascript">
    // Toggle Status via AJAX
    $(".toggle_btn_a").on("click", function(e) {
        e.preventDefault();
        var _id = $(this).data("id");
        var _action = $(this).data("action");
        var _column = $(this).data("column");
        var _table = $(this).data("table") || 'acervos';
        var _tbl_id = 'id';

        $.ajax({
            type: 'post',
            url: 'processdata.php',
            dataType: 'json',
            data: { 
                id: _id, 
                for_action: _action, 
                table: _table, 
                column: _column,
                action: 'toggle_status', 
                tbl_id: _tbl_id 
            },
            success: function(res) {
                if (res.status == '1') {
                    location.reload();
                }
            }
        });
    });

    // Função para deletar acervo
    function deleteAcervo(id, nome) {
        if (confirm('Tem certeza que deseja deletar o acervo "' + nome + '"?\n\nATENÇÃO: Esta ação irá:\n- Remover todos os relacionamentos de livros com este acervo\n- Definir acervo_id como NULL para usuários que usavam este acervo\n\nEsta ação não pode ser desfeita!')) {
            window.location.href = 'manage_acervo.php?delete_id=' + id + '&delete_acervo=yes';
        }
    }
</script>

<?php
// Processar deletar acervo
if (isset($_GET['delete_id']) && isset($_GET['delete_acervo']) && $_GET['delete_acervo'] == 'yes' && PURCHASE == '') {
    $delete_id = intval($_GET['delete_id']);
    
    // Verificar se o acervo existe
    $check_query = "SELECT * FROM acervos WHERE id = " . $delete_id;
    $check_result = mysqli_query($mysqli, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Deletar relacionamentos de livros (será feito automaticamente pelo CASCADE)
        // Atualizar usuários para NULL (será feito automaticamente pelo ON DELETE SET NULL)
        
        // Deletar o acervo
        $delete_query = "DELETE FROM acervos WHERE id = " . $delete_id;
        
        if (mysqli_query($mysqli, $delete_query)) {
            $_SESSION['msg'] = "10";
            $_SESSION['class'] = 'success';
            header("Location:manage_acervo.php");
            exit;
        } else {
            $_SESSION['msg'] = "15";
            $_SESSION['class'] = 'error';
            $_SESSION['error_message'] = "Erro ao deletar acervo: " . mysqli_error($mysqli);
            header("Location:manage_acervo.php");
            exit;
        }
    } else {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = "Acervo não encontrado!";
        header("Location:manage_acervo.php");
        exit;
    }
}
?>
<?php include("includes/footer.php"); ?>

