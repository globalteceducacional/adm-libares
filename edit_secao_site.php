<?php
$titulo_pagina = "Editar Seção de Site";
include("includes/header.php");

$consulta = "SELECT * FROM Seções_site WHERE id='" . $_GET['section_id'] . "'";
$resultado = mysqli_query($mysqli, $consulta);
$linha = mysqli_fetch_assoc($resultado);

if ($_GET['section_id'] != "") {
    $quantidade = $resultado->num_rows;
} else {
    $quantidade = 0;
}

if ($quantidade == 0) {
    $_SESSION['msg'] = "15";
    $_SESSION['class'] = 'erro';
    header("Location:secoes_site.php");
    exit;
}

if (isset($_POST['submit']) && PURCHASE == '') {

    if (
        empty(validate_input($_POST['section_title'])) ||
        (!isset($_POST['section_books']) || count($_POST['section_books']) <= 0)
    ) {
        $_SESSION['msg'] = "15";
        $_SESSION['class'] = 'erro';
        header("Location:edit_secao_site.php?section_id=" . $_GET['section_id']);
        exit;
    }

    // Tratamento de caracteres especiais
    $section_title = mysqli_real_escape_string($mysqli, $_POST['section_title']);

    $dados = array(
        'section_title' => $section_title,
        'section_books' => implode(',', $_POST['section_books']),
        'status' => '1'
    );

    $edit_id = Update('Seções_site', $dados, "WHERE id = '" . $_GET['section_id'] . "'");
    $_SESSION['msg'] = "11";
    header("Location:secoes_site.php");
    exit;
}
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><?php echo $titulo_pagina; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                <li class="breadcrumb-item"><a href="secoes_site.php">Seções de Sites</a></li>
                <li class="breadcrumb-item active"><?php echo $titulo_pagina; ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Editar Seção</h5>
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Título da Seção</label>
                                <div class="col-sm-10">
                                    <input type="text" name="section_title" id="section_title" value="<?php echo $linha['section_title']; ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Sites</label>
                                <div class="col-sm-10">
                                    <select name="section_books[]" multiple class="form-control label ui selection fluid dropdown" required>
                                        <option value="" disabled>--Selecionar sites--</option>
                                        <?php
                                        $sql = "SELECT * FROM Sites WHERE Sites.`status`='1' ORDER BY `id` DESC";
                                        $res = mysqli_query($mysqli, $sql);
                                        while ($row_books = mysqli_fetch_array($res)) {
                                            $selected = '';
                                            $section_books = explode(',', $linha['section_books']);
                                            if (in_array($row_books['id'], $section_books)) {
                                                $selected = 'selected';
                                            }
                                        ?>
                                            <option value="<?php echo $row_books['id']; ?>" <?php echo $selected; ?>><?php echo $row_books['book_title']; ?></option>
                                        <?php }
                                        mysqli_free_result($res);
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10 offset-sm-2">
                                    <button type="submit" name="submit" class="btn btn-primary">Salvar</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?> 