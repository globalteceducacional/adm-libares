<?php
include("includes/header.php");

// Ativar exibição de erros para depuração
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Função auxiliar para consultas seguras
function safe_query($mysqli, $query) {
    try {
        $result = mysqli_query($mysqli, $query);
        if (!$result) {
            return false;
        }
        return $result;
    } catch (Exception $e) {
        return false;
    }
}

// Função para contagem segura
function safe_count($mysqli, $query) {
    try {
        $result = mysqli_query($mysqli, $query);
        if (!$result) {
            return 0;
        }
        $row = mysqli_fetch_array($result);
        return $row['num'];
    } catch (Exception $e) {
        return 0;
    }
}

$qry_cat = "SELECT COUNT(*) as num FROM tbl_category";
$total_category = safe_count($mysqli, $qry_cat);

$qry_books = "SELECT COUNT(*) as num FROM tbl_books";
$total_books = safe_count($mysqli, $qry_books);

$qry_author = "SELECT COUNT(*) as num FROM tbl_author";
$total_author = safe_count($mysqli, $qry_author);

// Adicionar contagem de sites - usando nome correto da tabela
$total_sites = 0;
$sites_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Sites'");
if ($sites_exist && mysqli_num_rows($sites_exist) > 0) {
    $qry_sites = "SELECT COUNT(*) as num FROM Sites";
    $total_sites = safe_count($mysqli, $qry_sites);
}

// Adicionar contagem de jogos - usando nome correto da tabela
$total_games = 0;
$games_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Jogos'");
if ($games_exist && mysqli_num_rows($games_exist) > 0) {
    $qry_games = "SELECT COUNT(*) as num FROM Jogos";
    $total_games = safe_count($mysqli, $qry_games);
}

// Adicionar categorias de sites - usando nome correto da tabela
$total_site_category = 0;
$site_cat_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Categoría_site'");
if ($site_cat_exist && mysqli_num_rows($site_cat_exist) > 0) {
    $qry_site_cat = "SELECT COUNT(*) as num FROM Categoría_site";
    $total_site_category = safe_count($mysqli, $qry_site_cat);
}

// Adicionar categorias de jogos - usando nome correto da tabela
$total_game_category = 0;
$game_cat_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Categoría_jogo'");
if ($game_cat_exist && mysqli_num_rows($game_cat_exist) > 0) {
    $qry_game_cat = "SELECT COUNT(*) as num FROM Categoría_jogo";
    $total_game_category = safe_count($mysqli, $qry_game_cat);
}

// Contagem de autores de jogos
$total_game_authors = 0;
$game_authors_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Autores_jogo'");
if ($game_authors_exist && mysqli_num_rows($game_authors_exist) > 0) {
    $qry_game_authors = "SELECT COUNT(*) as num FROM Autores_jogo";
    $total_game_authors = safe_count($mysqli, $qry_game_authors);
}

// Contagem de autores de sites
$total_site_authors = 0;
$site_authors_exist = safe_query($mysqli, "SHOW TABLES LIKE 'Autores_site'");
if ($site_authors_exist && mysqli_num_rows($site_authors_exist) > 0) {
    $qry_site_authors = "SELECT COUNT(*) as num FROM Autores_site";
    $total_site_authors = safe_count($mysqli, $qry_site_authors);
}

$author_qry = "SELECT * FROM tbl_author ORDER BY tbl_author.author_id DESC LIMIT 5";
$author_result = safe_query($mysqli, $author_qry);

$books_qry = "SELECT * FROM tbl_books
LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id
ORDER BY tbl_books.id DESC LIMIT 5";
$books_result = safe_query($mysqli, $books_qry);

// Consulta para sites recentes - usando nome correto da tabela
$sites_result = false;
if ($sites_exist && mysqli_num_rows($sites_exist) > 0) {
    $sites_qry = "SELECT * FROM Sites
    LEFT JOIN Categoría_site ON Sites.categoria_id = Categoría_site.id
    ORDER BY Sites.id DESC LIMIT 5";
    $sites_result = safe_query($mysqli, $sites_qry);
}

// Consulta para jogos recentes - usando nome correto da tabela
$games_result = false;
if ($games_exist && mysqli_num_rows($games_exist) > 0) {
    $games_qry = "SELECT * FROM Jogos
    LEFT JOIN Categoría_jogo ON Jogos.categoria_id = Categoría_jogo.id
    ORDER BY Jogos.id DESC LIMIT 5";
    $games_result = safe_query($mysqli, $games_qry);
}

$cat_qry = "SELECT * FROM tbl_category";
$cat_result = safe_query($mysqli, $cat_qry);
$categories = array();
if ($cat_result) {
    while ($row = mysqli_fetch_array($cat_result)) {
        $categories[$row['cid']] = $row['category_name'];
    }
}

// Categorias de sites - usando nome correto da tabela
$site_categories = array();
if ($site_cat_exist && mysqli_num_rows($site_cat_exist) > 0) {
    // Primeiro vamos verificar quais são as colunas da tabela
    $site_columns_query = "SHOW COLUMNS FROM Categoría_site";
    $site_columns_result = safe_query($mysqli, $site_columns_query);
    $site_id_column = "id";
    $site_name_column = "nome";
    
    if ($site_columns_result) {
        $columns = array();
        while ($column = mysqli_fetch_array($site_columns_result)) {
            $columns[] = $column['Field'];
        }
        
        // Verificar qual é a coluna de ID
        if (in_array("id", $columns)) {
            $site_id_column = "id";
        } elseif (in_array("cid", $columns)) {
            $site_id_column = "cid";
        } elseif (in_array("categoria_id", $columns)) {
            $site_id_column = "categoria_id";
        }
        
        // Verificar qual é a coluna de nome
        if (in_array("nome", $columns)) {
            $site_name_column = "nome";
        } elseif (in_array("category_name", $columns)) {
            $site_name_column = "category_name";
        } elseif (in_array("nome_categoria", $columns)) {
            $site_name_column = "nome_categoria";
        }
    }
    
    $site_cat_qry = "SELECT * FROM Categoría_site";
    $site_cat_result = safe_query($mysqli, $site_cat_qry);
    if ($site_cat_result) {
        while ($row = mysqli_fetch_array($site_cat_result)) {
            if (isset($row[$site_id_column]) && isset($row[$site_name_column])) {
                $site_categories[$row[$site_id_column]] = $row[$site_name_column];
            }
        }
    }
}

// Categorias de jogos - usando nome correto da tabela
$game_categories = array();
if ($game_cat_exist && mysqli_num_rows($game_cat_exist) > 0) {
    // Primeiro vamos verificar quais são as colunas da tabela
    $game_columns_query = "SHOW COLUMNS FROM Categoría_jogo";
    $game_columns_result = safe_query($mysqli, $game_columns_query);
    $game_id_column = "id";
    $game_name_column = "nome";
    
    if ($game_columns_result) {
        $columns = array();
        while ($column = mysqli_fetch_array($game_columns_result)) {
            $columns[] = $column['Field'];
        }
        
        // Verificar qual é a coluna de ID
        if (in_array("id", $columns)) {
            $game_id_column = "id";
        } elseif (in_array("cid", $columns)) {
            $game_id_column = "cid";
        } elseif (in_array("categoria_id", $columns)) {
            $game_id_column = "categoria_id";
        }
        
        // Verificar qual é a coluna de nome
        if (in_array("nome", $columns)) {
            $game_name_column = "nome";
        } elseif (in_array("category_name", $columns)) {
            $game_name_column = "category_name";
        } elseif (in_array("nome_categoria", $columns)) {
            $game_name_column = "nome_categoria";
        }
    }
    
    $game_cat_qry = "SELECT * FROM Categoría_jogo";
    $game_cat_result = safe_query($mysqli, $game_cat_qry);
    if ($game_cat_result) {
        while ($row = mysqli_fetch_array($game_cat_result)) {
            if (isset($row[$game_id_column]) && isset($row[$game_name_column])) {
                $game_categories[$row[$game_id_column]] = $row[$game_name_column];
            }
        }
    }
}

$books_view = "SELECT * FROM tbl_books
LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id
ORDER BY tbl_books.book_views DESC LIMIT 5";
$books_view_result = safe_query($mysqli, $books_view);

// Sites mais vistos - usando nome correto da tabela e verificando a tabela de visualizações
$sites_view_result = false;
if ($sites_exist && mysqli_num_rows($sites_exist) > 0) {
    $views_table_exist = safe_query($mysqli, "SHOW TABLES LIKE 'vizualização_site'");
    if ($views_table_exist && mysqli_num_rows($views_table_exist) > 0) {
        $sites_view = "SELECT Sites.*, Categoría_site.nome as categoria_nome, COUNT(vizualização_site.id) as views 
        FROM Sites
        LEFT JOIN Categoría_site ON Sites.categoria_id = Categoría_site.id
        LEFT JOIN vizualização_site ON Sites.id = vizualização_site.site_id
        GROUP BY Sites.id
        ORDER BY views DESC LIMIT 5";
        $sites_view_result = safe_query($mysqli, $sites_view);
    } else {
        // Consulta simples se não há tabela de visualizações
        $sites_view = "SELECT * FROM Sites
        LEFT JOIN Categoría_site ON Sites.categoria_id = Categoría_site.id
        ORDER BY Sites.id DESC LIMIT 5";
        $sites_view_result = safe_query($mysqli, $sites_view);
    }
}

// Jogos mais vistos - usando nome correto da tabela e verificando a tabela de visualizações
$games_view_result = false;
if ($games_exist && mysqli_num_rows($games_exist) > 0) {
    $views_table_exist = safe_query($mysqli, "SHOW TABLES LIKE 'vizualização_jogo'");
    if ($views_table_exist && mysqli_num_rows($views_table_exist) > 0) {
        $games_view = "SELECT Jogos.*, Categoría_jogo.nome as categoria_nome, COUNT(vizualização_jogo.id) as views 
        FROM Jogos
        LEFT JOIN Categoría_jogo ON Jogos.categoria_id = Categoría_jogo.id
        LEFT JOIN vizualização_jogo ON Jogos.id = vizualização_jogo.jogo_id
        GROUP BY Jogos.id
        ORDER BY views DESC LIMIT 5";
        $games_view_result = safe_query($mysqli, $games_view);
    } else {
        // Consulta simples se não há tabela de visualizações
        $games_view = "SELECT * FROM Jogos
        LEFT JOIN Categoría_jogo ON Jogos.categoria_id = Categoría_jogo.id
        ORDER BY Jogos.id DESC LIMIT 5";
        $games_view_result = safe_query($mysqli, $games_view);
    }
}

?>
<main id="main" class="main">

	<div class="pagetitle">
		<h1>Painel de Controle</h1>
		<nav>
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="index.html">Início</a></li>
				<li class="breadcrumb-item active">Painel</li>
			</ol>
		</nav>
	</div><!-- End Page Title -->

	<section class="section dashboard">
		<div class="row">

			<!-- Left side columns -->
			<div class="col-lg-8">
				<div class="row">
					<!-- Estatísticas dos Livros -->
					<div class="row mb-4">
						<h4 class="mb-3">Estatísticas dos Livros</h4>
		
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card customers-card">
								<a href="manage_books.php">
									<div class="card-body">
										<h5 class="card-title">Livros</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-book-fill"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_books)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Customers Card -->

						<!-- Sales Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card sales-card">
								<a href="manage_category.php">
									<div class="card-body">
										<h5 class="card-title">Categorias</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-diagram-3-fill"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_category)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Sales Card -->
												<!-- Revenue Card -->
												<div class="col-xxl-4 col-md-4">
							<div class="card info-card revenue-card">
								<a href="manage_author.php">
									<div class="card-body">
										<h5 class="card-title">Autores</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-person-square"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_author)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div>
					</div>

					<!-- Estatísticas dos Sites -->
					<?php if (
						($sites_exist && mysqli_num_rows($sites_exist) > 0) || 
						($site_cat_exist && mysqli_num_rows($site_cat_exist) > 0) || 
						($site_authors_exist && mysqli_num_rows($site_authors_exist) > 0)
					): ?>
					<div class="row mb-4">
						<h4 class="mb-3">Estatísticas dos Sites</h4>

						<!-- Sites Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card sites-card">
								<a href="manage_site.php">
									<div class="card-body">
										<h5 class="card-title">Sites</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-globe"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_sites)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Sites Card -->

						<!-- Site Categories Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card site-cat-card">
								<a href="manage_categoria_site.php">
									<div class="card-body">
										<h5 class="card-title">Categorias</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-folder2-open"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_site_category)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Site Categories Card -->

						<!-- Site Authors Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card site-authors-card">
								<a href="manage_autor_site.php">
									<div class="card-body">
										<h5 class="card-title">Autores</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-people-fill"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_site_authors)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Site Authors Card -->
					</div>
					<?php endif; ?>

					<!-- Estatísticas dos Jogos -->
					<?php if (
						($games_exist && mysqli_num_rows($games_exist) > 0) || 
						($game_cat_exist && mysqli_num_rows($game_cat_exist) > 0) || 
						($game_authors_exist && mysqli_num_rows($game_authors_exist) > 0)
					): ?>
					<div class="row mb-4">
						<h4 class="mb-3">Estatísticas dos Jogos</h4>

						<!-- Games Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card games-card">
								<a href="manage_jogo.php">
									<div class="card-body">
										<h5 class="card-title">Jogos</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-controller"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_games)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Games Card -->

						<!-- Game Categories Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card game-cat-card">
								<a href="manage_categoria_jogo.php">
									<div class="card-body">
										<h5 class="card-title">Categorias</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-grid-3x3-gap"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_game_category)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Game Categories Card -->

						<!-- Game Authors Card -->
						<div class="col-xxl-4 col-md-4">
							<div class="card info-card game-authors-card">
								<a href="manage_autor_jogo.php">
									<div class="card-body">
										<h5 class="card-title">Autores</h5>

										<div class="d-flex align-items-center">
											<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
												<i class="bi-people-fill"></i>
											</div>
											<div class="ps-3">
												<h6><?php _e(thousandsNumberFormat($total_game_authors)); ?></h6>
											</div>
										</div>
									</div>
								</a>
							</div>
						</div><!-- End Game Authors Card -->
					</div>
					<?php endif; ?>

					<?php
					$selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');
					$query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as user_count FROM tbl_users WHERE YEAR(created_at) = ? GROUP BY DATE_FORMAT(created_at, '%Y-%m')";

					$stmt = mysqli_prepare($mysqli, $query);
					mysqli_stmt_bind_param($stmt, 's', $selectedYear);
					mysqli_stmt_execute($stmt);
					$result = mysqli_stmt_get_result($stmt);

					$response = array('labels' => array(), 'data' => array());

					while ($row = mysqli_fetch_assoc($result)) {
						$response['labels'][] = $row['month'];
						$response['data'][] = $row['user_count'];
					}

					if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
						header('Content-Type: application/json');
						echo json_encode($response);
					} else {
					?>
						<div class="col-lg-12">
							<div class="card">
								<div class="card-body">
									<h5 class="card-title">Gráfico do usuário</h5>

									<label for="yearSelect">Selecione o ano:</label>
									<select id="yearSelect">
										<?php
										$currentYear = date('Y');
										$years = range($currentYear - 2, $currentYear);
										foreach ($years as $year) {
											$selected = ($year == $selectedYear) ? 'selected' : '';
											echo "<option value='$year' $selected>$year</option>";
										}
										?>
									</select>

									<canvas id="barChart" style="max-height: 400px;"></canvas>
									<script>
										document.addEventListener("DOMContentLoaded", () => {
											let chart;

											function initializeChart(labels, data) {
												chart = new Chart(document.querySelector('#barChart'), {
													type: 'bar',
													data: {
														labels: labels,
														datasets: [{
															label: 'Bar Chart',
															data: data,
															backgroundColor: 'rgba(54, 162, 235, 0.2)',
															borderColor: 'rgb(54, 162, 235)',
															borderWidth: 1
														}]
													},
													options: {
														scales: {
															y: {
																beginAtZero: true
															}
														}
													}
												});
											}

											initializeChart(<?php echo json_encode($response['labels']); ?>, <?php echo json_encode($response['data']); ?>);

											document.getElementById('yearSelect').addEventListener('change', function() {
												let selectedYear = this.value;
												window.location.href = `home.php?year=${selectedYear}`;
											});
										});
									</script>
								</div>
							</div>
						</div>
					<?php
					}
					?>

					<!-- Top Selling -->
					<div class="col-12">
						<div class="card top-selling overflow-auto">
							<div class="card-body pb-0">
								<h5 class="card-title">livros adicionados recentemente</h5>
								<div class="table-responsive">
									<table class="table table-borderless">
										<thead>
											<tr>
												<th scope="col">Categoria</th>
												<th scope="col">Autor</th>
												<th scope="col">Titulo</th>
												<th scope="col">Imagem</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($books_row = mysqli_fetch_array($books_result)) {
											?>
												<tr>
													<td scope="row">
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
													<th scope="row"><img src="images/thumbs/<?php _e($books_row['book_cover_img']); ?>" alt=""></th>
												</tr>
											<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>

						</div>
					</div><!-- End Top Selling -->

					<!-- Recent Sites -->
					<?php if ($sites_result && mysqli_num_rows($sites_result) > 0): ?>
					<div class="col-12">
						<div class="card top-selling overflow-auto">
							<div class="card-body pb-0">
								<h5 class="card-title">Sites adicionados recentemente</h5>
								<div class="table-responsive">
									<table class="table table-borderless">
										<thead>
											<tr>
												<th scope="col">Categoria</th>
												<th scope="col">Nome</th>
												<th scope="col">URL</th>
												<th scope="col">Imagem</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($sites_row = mysqli_fetch_array($sites_result)) {
											?>
												<tr>
													<td scope="row">
														<?php _e($sites_row['nome'] ?? ""); ?>
													</td>
													<td><?php _e($sites_row['titulo'] ?? $sites_row['nome']); ?></td>
													<td><?php _e($sites_row['url']); ?></td>
													<th scope="row"><img src="images/thumbs/<?php _e($sites_row['imagem'] ?? 'default.png'); ?>" alt=""></th>
												</tr>
											<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div><!-- End Recent Sites -->
					<?php endif; ?>

					<!-- Recent Games -->
					<?php if ($games_result && mysqli_num_rows($games_result) > 0): ?>
					<div class="col-12">
						<div class="card top-selling overflow-auto">
							<div class="card-body pb-0">
								<h5 class="card-title">Jogos adicionados recentemente</h5>
								<div class="table-responsive">
									<table class="table table-borderless">
										<thead>
											<tr>
												<th scope="col">Categoria</th>
												<th scope="col">Título</th>
												<th scope="col">Desenvolvedor</th>
												<th scope="col">Imagem</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($games_row = mysqli_fetch_array($games_result)) {
											?>
												<tr>
													<td scope="row">
														<?php _e($games_row['nome'] ?? ""); ?>
													</td>
													<td><?php _e($games_row['titulo'] ?? $games_row['nome']); ?></td>
													<td><?php _e($games_row['desenvolvedor'] ?? ""); ?></td>
													<th scope="row"><img src="images/thumbs/<?php _e($games_row['imagem'] ?? 'default.png'); ?>" alt=""></th>
												</tr>
											<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div><!-- End Recent Games -->
					<?php endif; ?>

				</div>
			</div><!-- End Left side columns -->

			<!-- Right side columns -->
			<div class="col-lg-4">
				<!-- News & Updates Traffic -->
				<div class="card">
					<div class="card-body pb-0">
						<h5 class="card-title">Autores adicionados recentemente</h5>
						<?php
						if ($author_result && mysqli_num_rows($author_result) > 0) {
							while ($authors = mysqli_fetch_array($author_result)) {
						?>
							<div class="news">
								<div class="post-item clearfix">
									<img src="images/thumbs/<?php _e($authors['author_image']); ?>" alt="">
									<h4><a href="#"><?php _e($authors['author_name']); ?></a></h4>
									<p><?php echo substr($authors['author_description'], 0, 60) . "..."; ?></p>
								</div>
							</div><!-- End sidebar recent posts-->
						<?php
							}
						}
						?>
					</div>
				</div><!-- End News & Updates -->
				<div class="card top-selling overflow-auto">
					<div class="card-body pb-0">
						<h5 class="card-title">Livros mais Vistos</h5>

						<table class="table table-borderless">
							<thead>
								<tr>
									<th scope="col">Categoria</th>
									<th scope="col">Autores</th>
									<th scope="col">Titulo</th>
									<th scope="col">Imagem</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ($books_view_result && mysqli_num_rows($books_view_result) > 0) {
									while ($books_row = mysqli_fetch_array($books_view_result)) {
								?>
									<tr>
										<td scope="row">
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
										<th scope="row"><img src="images/thumbs/<?php _e($books_row['book_cover_img']); ?>" alt=""></th>
									</tr>
								<?php
									}
								}
								?>
							</tbody>
						</table>

					</div>

				</div>

				<!-- Sites mais vistos -->
				<?php if ($sites_view_result && mysqli_num_rows($sites_view_result) > 0): ?>
				<div class="card top-selling overflow-auto">
					<div class="card-body pb-0">
						<h5 class="card-title">Sites mais Vistos</h5>
						<table class="table table-borderless">
							<thead>
								<tr>
									<th scope="col">Categoria</th>
									<th scope="col">Nome</th>
									<th scope="col">URL</th>
									<th scope="col">Imagem</th>
								</tr>
							</thead>
							<tbody>
								<?php
								while ($sites_row = mysqli_fetch_array($sites_view_result)) {
								?>
									<tr>
										<td scope="row">
											<?php _e($sites_row['categoria_nome'] ?? $sites_row['nome'] ?? ""); ?>
										</td>
										<td><?php _e($sites_row['titulo'] ?? $sites_row['nome']); ?></td>
										<td><?php _e($sites_row['url']); ?></td>
										<th scope="row"><img src="images/thumbs/<?php _e($sites_row['imagem'] ?? 'default.png'); ?>" alt=""></th>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<?php endif; ?>

				<!-- Jogos mais vistos -->
				<?php if ($games_view_result && mysqli_num_rows($games_view_result) > 0): ?>
				<div class="card top-selling overflow-auto">
					<div class="card-body pb-0">
						<h5 class="card-title">Jogos mais Vistos</h5>
						<table class="table table-borderless">
							<thead>
								<tr>
									<th scope="col">Categoria</th>
									<th scope="col">Título</th>
									<th scope="col">Desenvolvedor</th>
									<th scope="col">Imagem</th>
								</tr>
							</thead>
							<tbody>
								<?php
								while ($games_row = mysqli_fetch_array($games_view_result)) {
								?>
									<tr>
										<td scope="row">
											<?php _e($games_row['categoria_nome'] ?? $games_row['nome'] ?? ""); ?>
										</td>
										<td><?php _e($games_row['titulo'] ?? $games_row['nome']); ?></td>
										<td><?php _e($games_row['desenvolvedor'] ?? ""); ?></td>
										<th scope="row"><img src="images/thumbs/<?php _e($games_row['imagem'] ?? 'default.png'); ?>" alt=""></th>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<?php endif; ?>
			</div>

		</div><!-- End Right side columns -->

		</div>
	</section>

</main><!-- End #main -->
<?php include("includes/footer.php"); ?>