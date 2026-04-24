<?php
header('Content-Type: text/html; charset=utf-8');
$page_title = (isset($_GET['acervo_id'])) ? 'Editar Acervo' : 'Adicionar Acervo';
include("includes/header.php");

$count = 0;
if (isset($_GET['acervo_id'])) {
    $qry = "SELECT * FROM acervos WHERE id='" . intval($_GET['acervo_id']) . "'";
    $result = mysqli_query($mysqli, $qry);
    $row = mysqli_fetch_assoc($result);
    $count = $result->num_rows;
}

// Processar adição de novo acervo
if (isset($_POST['submit']) && isset($_GET['add']) && PURCHASE == '') {
    // Validação
    if (
        empty(validate_input($_POST['nome'])) ||
        empty(validate_input($_POST['descricao']))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_acervo.php?add=yes");
        exit;
    }
    
    $nome = validate_input($_POST['nome']);
    $descricao = validate_input($_POST['descricao'], true);
    $status = isset($_POST['status']) ? intval($_POST['status']) : 1;
    
    // Verificar se já existe acervo com o mesmo nome
    $check_query = "SELECT COUNT(*) as total FROM acervos WHERE nome = '" . mysqli_real_escape_string($mysqli, $nome) . "'";
    $check_result = mysqli_fetch_array(mysqli_query($mysqli, $check_query));
    
    if ($check_result['total'] > 0) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = "Já existe um acervo com este nome!";
        header("Location:add_acervo.php?add=yes");
        exit;
    }
    
    $data = array(
        'nome' => $nome,
        'descricao' => $descricao,
        'status' => $status
    );
    
    $qry = Insert('acervos', $data);
    
    if ($qry) {
        $_SESSION['msg'] = "10";
        header("Location:manage_acervo.php");
        exit;
    } else {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_acervo.php?add=yes");
        exit;
    }
}

// Processar edição de acervo
if (isset($_POST['submit']) && $count > 0 && PURCHASE == '') {
    // Validação
    if (
        empty(validate_input($_POST['nome'])) ||
        empty(validate_input($_POST['descricao']))
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_acervo.php?acervo_id=" . $_GET['acervo_id']);
        exit;
    }
    
    $nome = validate_input($_POST['nome']);
    $descricao = validate_input($_POST['descricao'], true);
    $status = isset($_POST['status']) ? intval($_POST['status']) : 1;
    
    // Verificar se já existe outro acervo com o mesmo nome (exceto o atual)
    $check_query = "SELECT COUNT(*) as total FROM acervos WHERE nome = '" . mysqli_real_escape_string($mysqli, $nome) . "' AND id != " . intval($_GET['acervo_id']);
    $check_result = mysqli_fetch_array(mysqli_query($mysqli, $check_query));
    
    if ($check_result['total'] > 0) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        $_SESSION['error_message'] = "Já existe outro acervo com este nome!";
        header("Location:add_acervo.php?acervo_id=" . $_GET['acervo_id']);
        exit;
    }
    
    $data = array(
        'nome' => $nome,
        'descricao' => $descricao,
        'status' => $status
    );
    
    $acervo_edit = Update('acervos', $data, "WHERE id = '" . intval($_GET['acervo_id']) . "'");
    
    if ($acervo_edit) {
        $_SESSION['msg'] = "11";
        header("Location:manage_acervo.php");
        exit;
    } else {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'error';
        header("Location:add_acervo.php?acervo_id=" . $_GET['acervo_id']);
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
                        <form class="row g-3" action="" name="addeditacervo" method="post">
                            <br><br>
                            <input type="hidden" name="acervo_id" value="<?php if ($count > 0) { _e($_GET['acervo_id']); } ?>" />
                            
                            <div class="col-12">
                                <label for="nome" class="form-label">Nome do Acervo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nome" id="nome" value="<?php if ($count > 0) { _e($row['nome']); } ?>" required>
                                <small class="form-text text-muted">Nome único que identifica o acervo</small>
                            </div>
                            
                            <div class="col-12">
                                <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="descricao" id="descricao" rows="5" required><?php if ($count > 0) { _e($row['descricao']); } ?></textarea>
                                <small class="form-text text-muted">Descreva o propósito ou conteúdo deste acervo</small>
                            </div>
                            
                            <div class="col-12">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" name="status" id="status">
                                    <option value="1" <?php if ($count > 0 && $row['status'] == 1) { echo 'selected'; } ?>>Ativo</option>
                                    <option value="0" <?php if ($count > 0 && $row['status'] == 0) { echo 'selected'; } ?>>Inativo</option>
                                </select>
                                <small class="form-text text-muted">Acervos inativos não aparecerão para novos usuários</small>
                            </div>
                            
                            <?php if ($count > 0): ?>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <strong>Informação:</strong> Este acervo foi criado em <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="text-center">
                                <button type="submit" name="submit" class="btn button btn-primary <?php _e(PURCHASE); ?>">Salvar</button>
                                <button type="reset" class="btn btn-secondary">Resetar</button>
                                <a href="manage_acervo.php" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main><!-- End #main -->
<?php include("includes/footer.php"); ?>

