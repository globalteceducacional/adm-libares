<?php
// error_reporting(0);
require("includes/connection.php");
require("includes/function.php");

$response = array();

if (PURCHASE == 'disabled') {
	$response['status'] = 1;
	$_SESSION['class'] = "error";
	$_SESSION['msg'] = "demo_mode";
	echo json_encode($response);
	exit();
} 
else {
	if (isset($_POST['action']) && trim($_POST['action']) != '') {
		switch ($_POST['action']) {
			case 'toggle_status':
				$id = $_POST['id'];
				$for_action = $_POST['for_action'];
				$column = $_POST['column'];
				$tbl_id = $_POST['tbl_id'];
				$table_nm = $_POST['table'];
			case 'toggle_status':
				$id = $_POST['id'];
				$for_action = $_POST['for_action'];
				$column = $_POST['column'];
				$tbl_id = $_POST['tbl_id'];
				$table_nm = $_POST['table'];

				if ($for_action == 'active') {
					$data = array($column  =>  '1');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
					$_SESSION['msg'] = "13";
				} else {
					$data = array($column  =>  '0');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
					$_SESSION['msg'] = "14";
				}

				$response['status'] = 1;
				$response['action'] = $for_action;
				echo json_encode($response);
				break;

			case 'admob_add':

				$id = $_POST['id'];
				$for_action = $_POST['for_action'];
				$column = $_POST['column'];
				$tbl_id = $_POST['tbl_id'];
				$table_nm = $_POST['table'];

				if ($for_action == 'deactive') {
					$data = array($column  =>  '1');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
				} else {
					$data = array($column  =>  '0');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
				}


				$response['status'] = 1;
				$response['action'] = $for_action;
				echo json_encode($response);
				break;

			case 'book_featured_status':

				$id = $_POST['id'];
				$for_action = $_POST['for_action'];
				$column = $_POST['column'];
				$tbl_id = $_POST['tbl_id'];
				$table_nm = $_POST['table'];

				if ($for_action == 'featured_active') {
					$data = array($column  =>  '1');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
				} else {
					$data = array($column  =>  '0');
					$edit_status = Update($table_nm, $data, "WHERE $tbl_id = '$id'");
				}


				$response['status'] = 1;
				$response['action'] = $for_action;
				echo json_encode($response);
				break;


			case 'removeComment':


				$id = $_POST['id'];

				if (!isset($_POST['book_id'])) {
					$sqlDelete = "DELETE FROM tbl_comments WHERE `id`=$id";
					mysqli_query($mysqli, $sqlDelete);
				} else {
					$book_id = $_POST['book_id'];
					$sqlDelete = "DELETE FROM tbl_comments WHERE `book_id` IN ($book_id)";
					mysqli_query($mysqli, $sqlDelete);
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'removeSlider':

				$id = $_POST['id'];
				$tbl_nm = $_POST['tbl_nm'];
				$tbl_id = $_POST['tbl_id'];

				$sql = mysqli_query($mysqli, "SELECT * FROM tbl_slider WHERE `id` IN ($id)");
				$row = mysqli_fetch_assoc($sql);

				if ($row['slider_type'] == "external") {
					unlink('images/' . $row['external_image']);
				}

				Delete('tbl_slider', 'id =' . $id);

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'sub_category':

				$cat_id = $_POST['cat_id'];

				//Get sub-category
				$cat_qry = "SELECT * FROM tbl_sub_category WHERE `cat_id`='" . $cat_id . "'";

				$res = mysqli_query($mysqli, $cat_qry);

				echo "<option value=''>--Select Sub Category--</option>";

				while ($row = mysqli_fetch_array($res)) {

					echo  "<option value='" . $row['sid'] . "'>" . $row['sub_cat_name'] . "</option>";
				}

				break;

			case 'removesubContact':

				$ids = is_array($_POST['ids']) ? implode(',', $_POST['ids']) : $_POST['ids'];

				$sqlDelete = "DELETE FROM tbl_contact_sub WHERE `id` IN ($ids)";

				if (mysqli_query($mysqli, $sqlDelete)) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;


			case 'removeData':
				$id = $_POST['id'];
				$tbl_nm = $_POST['tbl_nm'];
				$tbl_id = $_POST['tbl_id'];

				if ($tbl_nm == 'tbl_users') {
					$sql = "SELECT * FROM $tbl_nm WHERE $tbl_id=$id";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					unlink('images/' . $row['user_profile']);

					Delete('tbl_comments', 'user_id=' . $row['id']);

					Delete('tbl_reports', 'user_id=' . $row['id']);

					Delete('tbl_rating', 'user_id=' . $row['id']);

					Delete('tbl_favourite', 'user_id=' . $row['id']);

					Delete('tbl_books', 'user_id=' . $row['id']);

					Delete('tbl_user_continue', 'user_id=' . $row['id']);

					Delete('tbl_active_log', 'user_id=' . $row['id']);
				} else if ($tbl_nm == 'tbl_books') {

					$sql = "SELECT * FROM $tbl_nm WHERE $tbl_id=$id";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					// Deletar imagem de capa e thumbnail
					if (!empty($row['book_cover_img'])) {
						$cover_path = 'images/' . $row['book_cover_img'];
						$thumb_path = 'images/thumbs/' . $row['book_cover_img'];
						if (file_exists($cover_path)) {
							@unlink($cover_path);
						}
						if (file_exists($thumb_path)) {
							@unlink($thumb_path);
						}
					}

					// Deletar imagem de fundo e thumbnail
					if (!empty($row['book_bg_img'])) {
						$bg_path = 'images/' . $row['book_bg_img'];
						$bg_thumb_path = 'images/thumbs/' . $row['book_bg_img'];
						if (file_exists($bg_path)) {
							@unlink($bg_path);
						}
						if (file_exists($bg_thumb_path)) {
							@unlink($bg_thumb_path);
						}
					}

					// Deletar arquivo PDF/EPUB se for local
					if (!empty($row['book_file_type']) && $row['book_file_type'] == "local" && !empty($row['book_file_url'])) {
						$file_name = basename($row['book_file_url']);
						$file_path = 'uploads/' . $file_name;
						if (file_exists($file_path)) {
							@unlink($file_path);
						}
						// Também tentar com o caminho completo removido (se houver)
						if (strpos($row['book_file_url'], 'uploads/') !== false) {
							$file_path_alt = $row['book_file_url'];
							if (file_exists($file_path_alt)) {
								@unlink($file_path_alt);
							}
						}
					}

					Delete('tbl_books', 'id=' . $row['id']);

					Delete('tbl_comments', 'book_id=' . $row['id']);

					Delete('tbl_reports', 'book_id=' . $row['id']);

					Delete('tbl_rating', 'book_id=' . $row['id']);

					Delete('tbl_favourite', 'book_id=' . $row['id']);

					Delete('tbl_slider', 'book_id=' . $row['id']);

					Delete('tbl_active_log', 'user_id=' . $row['id']);

					Delete('tbl_user_continue', 'book_id=' . $row['id']);
				} else if ($tbl_nm == 'Sites') {

					$sql = "SELECT * FROM $tbl_nm WHERE $tbl_id=$id";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['book_cover_img'] != "") {
						unlink('images/' . $row['book_cover_img']);
						unlink('images/thumbs/' . $row['book_cover_img']);
					}

					if ($row['book_bg_img'] != "") {
						unlink('images/' . $row['book_bg_img']);
						unlink('images/thumbs/' . $row['book_bg_img']);
					}

					if ($row['book_file_type'] == "local") {
						$file_name = basename($row['book_file_url']);
						unlink('uploads/' . $file_name);
					}

					Delete('tbl_books', 'id=' . $row['id']);

					Delete('tbl_comments', 'book_id=' . $row['id']);

					Delete('tbl_reports', 'book_id=' . $row['id']);

					Delete('tbl_rating', 'book_id=' . $row['id']);

					Delete('tbl_favourite', 'book_id=' . $row['id']);

					Delete('tbl_slider', 'book_id=' . $row['id']);

					Delete('tbl_active_log', 'user_id=' . $row['id']);

					Delete('tbl_user_continue', 'book_id=' . $row['id']);
				}else if ($tbl_nm == 'tbl_category') {

					$sql = "SELECT * FROM tbl_books WHERE cat_id=$id";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						// Deletar imagem de capa e thumbnail
						if (!empty($row['book_cover_img'])) {
							$cover_path = 'images/' . $row['book_cover_img'];
							$thumb_path = 'images/thumbs/' . $row['book_cover_img'];
							if (file_exists($cover_path)) {
								@unlink($cover_path);
							}
							if (file_exists($thumb_path)) {
								@unlink($thumb_path);
							}
						}

						// Deletar imagem de fundo e thumbnail
						if (!empty($row['book_bg_img'])) {
							$bg_path = 'images/' . $row['book_bg_img'];
							$bg_thumb_path = 'images/thumbs/' . $row['book_bg_img'];
							if (file_exists($bg_path)) {
								@unlink($bg_path);
							}
							if (file_exists($bg_thumb_path)) {
								@unlink($bg_thumb_path);
							}
						}

						// Deletar arquivo PDF/EPUB se for local
						if (!empty($row['book_file_type']) && $row['book_file_type'] == "local" && !empty($row['book_file_url'])) {
							$file_name = basename($row['book_file_url']);
							$file_path = 'uploads/' . $file_name;
							if (file_exists($file_path)) {
								@unlink($file_path);
							}
							// Também tentar com o caminho completo removido (se houver)
							if (strpos($row['book_file_url'], 'uploads/') !== false) {
								$file_path_alt = $row['book_file_url'];
								if (file_exists($file_path_alt)) {
									@unlink($file_path_alt);
								}
							}
						}

						Delete('tbl_comments', 'book_id=' . $row['id']);

						Delete('tbl_reports', 'book_id=' . $row['id']);

						Delete('tbl_rating', 'book_id=' . $row['id']);
					}

					Delete('tbl_books', 'cat_id=' . $id);

					mysqli_free_result($res);

					$sql = "SELECT * FROM $tbl_nm WHERE $tbl_id=$id";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['category_image'] != "") {
						unlink('images/' . $row['category_image']);
						unlink('images/thumbs/' . $row['category_image']);
					}
				} else if ($tbl_nm == 'tbl_author') {

					$sql = "SELECT * FROM tbl_books WHERE aid=$id";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['book_cover_img'] != "") {
							unlink('images/' . $row['book_cover_img']);
							unlink('images/thumbs/' . $row['book_cover_img']);
						}

						if ($row['book_bg_img'] != "") {
							unlink('images/' . $row['book_bg_img']);
							unlink('images/thumbs/' . $row['book_bg_img']);
						}

						if ($row['book_file_type'] == "local") {
							$file_name = basename($row['book_file_url']);
							unlink('uploads/' . $file_name);
						}

						Delete('tbl_comments', 'book_id=' . $row['id']);

						Delete('tbl_reports', 'book_id=' . $row['id']);

						Delete('tbl_rating', 'book_id=' . $row['id']);
					}

					Delete('tbl_books', 'aid=' . $id);

					mysqli_free_result($res);

					$sql = "SELECT * FROM $tbl_nm WHERE $tbl_id=$id";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['author_image'] != "") {
						unlink('images/' . $row['author_image']);
						unlink('images/thumbs/' . $row['author_image']);
					}
				} else if ($tbl_nm == 'tbl_reports') {

					$sql = "DELETE FROM `tbl_reports` WHERE `user_id`='$id' AND `book_id`='" . $_POST['book_id'] . "'";
					mysqli_query($mysqli, $sql);

					$_SESSION['msg'] = "12";
					$response['status'] = 1;
					echo json_encode($response);
					break;
				}

				Delete($tbl_nm, $tbl_id . '=' . $id);

				$_SESSION['msg'] = "12";
				$response['status'] = 1;
				echo json_encode($response);
				break;

			case 'removeComment':


				$id = $_POST['id'];

				if (!isset($_POST['book_id'])) {
					$sqlDelete = "DELETE FROM tbl_comments WHERE `id`=$id";
					mysqli_query($mysqli, $sqlDelete);
				} else {
					$book_id = $_POST['book_id'];
					$sqlDelete = "DELETE FROM tbl_comments WHERE `book_id` IN ($book_id)";
					mysqli_query($mysqli, $sqlDelete);
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'removeAllReports':

				$ids = implode(",", $_POST['ids']);

				$type = $_POST['type'];

				$sqlDelete = "DELETE FROM tbl_reports WHERE `id` IN ($ids)";

				if (mysqli_query($mysqli, $sqlDelete)) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);

				break;

			case 'removeReports':

				$ids = is_array($_POST['ids']) ? implode(',', $_POST['ids']) : $_POST['ids'];

				$deleteSql = "DELETE FROM tbl_reports WHERE `id` = '$ids'";
				mysqli_query($mysqli, $deleteSql);

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'removeAllContinue':

				$book_id = implode(',', $_POST['book_id']);

				$type = $_POST['type'];

				$sqlDelete = "DELETE FROM tbl_user_continue WHERE `book_id` IN ($book_id)";

				if (mysqli_query($mysqli, $sqlDelete)) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);

				break;

			case 'removeContinue':

				$id = $_POST['id'];

				if (!isset($_POST['book_id'])) {
					$sqlDelete = "DELETE FROM tbl_user_continue WHERE `id`=$id";
					mysqli_query($mysqli, $sqlDelete);
				} else {
					$book_id = $_POST['book_id'];
					$sqlDelete = "DELETE FROM tbl_user_continue WHERE `book_id` IN ($book_id)";
					mysqli_query($mysqli, $sqlDelete);
				}
				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'removeAllComment':

				$book_id = implode(',', $_POST['ids']);

				$sqlDelete = "DELETE FROM tbl_comments WHERE `book_id` IN ($book_id)";

				if (mysqli_query($mysqli, $sqlDelete)) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}

				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'removeContact':

				$ids = is_array($_POST['ids']) ? implode(',', $_POST['ids']) : $_POST['ids'];

				$sqlDelete = "DELETE FROM tbl_contact_list WHERE `id` IN ($ids)";

				if (mysqli_query($mysqli, $sqlDelete)) {
					$response['status'] = 1;
				} else {
					$response['status'] = 0;
				}


				$response['status'] = 1;
				$_SESSION['msg'] = "12";
				echo json_encode($response);
				break;

			case 'multi_delete':

				if (is_array($_POST['id'])) {
					$ids = implode(",", $_POST['id']);
				} else {
					$ids = $_POST['id'];
				}

				$tbl_nm = $_POST['tbl_nm'];

				if ($tbl_nm == 'tbl_category') {

					$sql = "SELECT * FROM tbl_books WHERE `cat_id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);

					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}

					$sql = "SELECT * FROM $tbl_nm WHERE `cid` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}
					$deleteSql = "DELETE FROM $tbl_nm WHERE `cid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				}else if ($tbl_nm == 'Categoría_site') {

					$sql = "SELECT * FROM tbl_books WHERE `cat_id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);

					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}

					$sql = "SELECT * FROM $tbl_nm WHERE `cid` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}
					$deleteSql = "DELETE FROM $tbl_nm WHERE `cid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'Categoría_jogo') {

					$sql = "SELECT * FROM Jogos WHERE `cat_id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);

					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}

					$sql = "SELECT * FROM $tbl_nm WHERE `cid` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['category_image'] != "") {
							unlink('images/' . $row['category_image']);
							unlink('images/thumbs/' . $row['category_image']);
						}
					}
					$deleteSql = "DELETE FROM $tbl_nm WHERE `cid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'tbl_author') {
					$sql = "SELECT * FROM tbl_books WHERE aid=$ids";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['book_cover_img'] != "") {
							unlink('images/' . $row['book_cover_img']);
							unlink('images/thumbs/' . $row['book_cover_img']);
						}

						if ($row['book_bg_img'] != "") {
							unlink('images/' . $row['book_bg_img']);
							unlink('images/thumbs/' . $row['book_bg_img']);
						}

						if ($row['book_file_type'] == "local") {
							$file_name = basename($row['book_file_url']);
							unlink('uploads/' . $file_name);
						}

						$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					}

					$deleteSql = "DELETE FROM tbl_books WHERE `aid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$sql = "SELECT * FROM $tbl_nm WHERE `author_id` =$ids";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['author_image'] != "") {
						unlink('images/' . $row['author_image']);
						unlink('images/thumbs/' . $row['author_image']);
					}
				} else if ($tbl_nm == 'Autores_site') {
					$sql = "SELECT * FROM tbl_books WHERE aid=$ids";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['book_cover_img'] != "") {
							unlink('images/' . $row['book_cover_img']);
							unlink('images/thumbs/' . $row['book_cover_img']);
						}

						if ($row['book_bg_img'] != "") {
							unlink('images/' . $row['book_bg_img']);
							unlink('images/thumbs/' . $row['book_bg_img']);
						}

						if ($row['book_file_type'] == "local") {
							$file_name = basename($row['book_file_url']);
							unlink('uploads/' . $file_name);
						}

						$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					}

					$deleteSql = "DELETE FROM tbl_books WHERE `aid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$sql = "SELECT * FROM $tbl_nm WHERE `author_id` =$ids";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['author_image'] != "") {
						unlink('images/' . $row['author_image']);
						unlink('images/thumbs/' . $row['author_image']);
					}


					$deleteSql = "DELETE FROM $tbl_nm WHERE `author_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'Autores_jogo') {
					$sql = "SELECT * FROM Jogos WHERE aid=$ids";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['book_cover_img'] != "") {
							unlink('images/' . $row['book_cover_img']);
							unlink('images/thumbs/' . $row['book_cover_img']);
						}

						if ($row['book_bg_img'] != "") {
							unlink('images/' . $row['book_bg_img']);
							unlink('images/thumbs/' . $row['book_bg_img']);
						}

						if ($row['book_file_type'] == "local") {
							$file_name = basename($row['book_file_url']);
							unlink('uploads/' . $file_name);
						}

						$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					}

					$deleteSql = "DELETE FROM Jogos WHERE `aid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$sql = "SELECT * FROM $tbl_nm WHERE `author_id` =$ids";
					$res = mysqli_query($mysqli, $sql);
					$row = mysqli_fetch_assoc($res);

					if ($row['author_image'] != "") {
						unlink('images/' . $row['author_image']);
						unlink('images/thumbs/' . $row['author_image']);
					}

					$deleteSql = "DELETE FROM $tbl_nm WHERE `author_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'tbl_books') {

					$deleteSql = "DELETE FROM $tbl_nm WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

					$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

				} else if ($tbl_nm == 'Sites') {

					$deleteSql = "DELETE FROM $tbl_nm WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

					$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

				} else if ($tbl_nm == 'Jogos') {
                    // Buscar informações do jogo antes de deletar
                    $sql = "SELECT * FROM Jogos WHERE id IN ($ids)";
                    $res = mysqli_query($mysqli, $sql);
                    while ($row = mysqli_fetch_assoc($res)) {
                        // Apagar imagem de capa
                        if ($row['book_cover_img'] != "") {
                            unlink('images/' . $row['book_cover_img']);
                            unlink('images/thumbs/' . $row['book_cover_img']);
                        }

                        // Apagar arquivo HTML se for um jogo Ludo Educativo
                        if ($row['book_file_type'] == 'ludo_educativo') {
                            $html_filename = basename($row['book_file_url']);
                            // Se a URL contém o domínio completo, extrair apenas o nome do arquivo
                            if (strpos($row['book_file_url'], 'ebook.alenxandriaglobaltec.com/jogos/') !== false) {
                                $html_filename = basename($row['book_file_url']);
                            }
                            
                            // Verificar se o arquivo existe na pasta jogos e excluí-lo
                            if (file_exists('jogos/' . $html_filename)) {
                                unlink('jogos/' . $html_filename);
                            }
                        }

                        // Apagar arquivo local se for do tipo local
                        if ($row['book_file_type'] == 'local') {
                            $file_name = basename($row['book_file_url']);
                            if (file_exists('uploads/' . $file_name)) {
                                unlink('uploads/' . $file_name);
                            }
                        }
                    }

                    $deleteSql = "DELETE FROM $tbl_nm WHERE `id` IN ($ids)";
                    mysqli_query($mysqli, $deleteSql);

                    $deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
                    mysqli_query($mysqli, $deleteSql);

                    $deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
                    mysqli_query($mysqli, $deleteSql);

                } else if ($tbl_nm == 'tbl_home_section') {
					$deleteSql = "DELETE FROM tbl_home_section WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				}else if ($tbl_nm == 'Seções_site') {
					$deleteSql = "DELETE FROM Seções_site WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				}else if ($tbl_nm == 'Seções_jogo') {
					$deleteSql = "DELETE FROM Seções_jogo WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'tbl_sub_category') {

					$sql = "SELECT * FROM tbl_books WHERE `sub_cat_id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['sub_cat_image'] != "") {
							unlink('images/' . $row['sub_cat_image']);
							unlink('images/thumbs/' . $row['sub_cat_image']);
						}
					}

					$deleteSql = "DELETE FROM tbl_books WHERE `sub_cat_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

					$sql = "SELECT * FROM $tbl_nm WHERE `sid` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);
					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['sub_cat_image'] != "") {
							unlink('images/' . $row['sub_cat_image']);
							unlink('images/thumbs/' . $row['sub_cat_image']);
						}
					}

					$deleteSql = "DELETE FROM $tbl_nm WHERE `sid` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'tbl_users') {

					$sql = "SELECT * FROM tbl_users WHERE `id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);

					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['user_image'] != "") {
							unlink('images/' . $row['user_image']);
						}
					}
					$deleteSql = "DELETE FROM tbl_users WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);

					$deleteSql = "DELETE FROM tbl_comments WHERE `user_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);


					$deleteSql = "DELETE FROM tbl_rating WHERE `user_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				} else if ($tbl_nm == 'tbl_schedule_notification') {

					$sql = "SELECT * FROM tbl_schedule_notification WHERE `notification_id` IN ($ids)";
					$res = mysqli_query($mysqli, $sql);

					while ($row = mysqli_fetch_assoc($res)) {
						if ($row['image'] != "") {
							unlink('images/' . $row['image']);
						}
					}

					$deleteSql = "DELETE FROM tbl_schedule_notification WHERE `notification_id` IN ($ids)";
					mysqli_query($mysqli, $deleteSql);
				}

				$_SESSION['msg'] = "12";
				$response['status'] = 1;
				echo json_encode($response);
				break;

			case 'multi_action':

				$action = $_POST['for_action'];
				$ids = implode(",", $_POST['id']);
				$table = $_POST['table'];

				if ($ids == '') {
					$ids = $_POST['id'];
				}

				if ($action == 'enable') {

					$sql = "UPDATE $table SET `status`='1' WHERE `id` IN ($ids)";
					mysqli_query($mysqli, $sql);
					$_SESSION['msg'] = "13";
				} else if ($action == 'disable') {
					$sql = "UPDATE $table SET `status`='0' WHERE `id` IN ($ids)";
					if (mysqli_query($mysqli, $sql)) {
						$_SESSION['msg'] = "14";
					}
				} else if ($action == 'delete') {

					if ($table == 'tbl_users') {

						$sql = "SELECT * FROM $table WHERE `id` IN ($ids)";
						$res = mysqli_query($mysqli, $sql);

						while ($row = mysqli_fetch_assoc($res)) {
							if ($row['user_image'] != "") {
								unlink('images/' . $row['user_image']);
							}
						}
						$deleteSql = "DELETE FROM $table WHERE `id` IN ($ids)";

						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_comments WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_favourite WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_reports WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_rating WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_slider WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_active_log WHERE `user_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					} else if ($table == 'tbl_category') {

						$sql = "SELECT * FROM tbl_books WHERE `cat_id` IN ($ids)";
						$res = mysqli_query($mysqli, $sql);
						while ($row = mysqli_fetch_assoc($res)) {
							// Deletar imagem de capa e thumbnail
							if (!empty($row['book_cover_img'])) {
								$cover_path = 'images/' . $row['book_cover_img'];
								$thumb_path = 'images/thumbs/' . $row['book_cover_img'];
								if (file_exists($cover_path)) {
									@unlink($cover_path);
								}
								if (file_exists($thumb_path)) {
									@unlink($thumb_path);
								}
							}

							// Deletar imagem de fundo e thumbnail
							if (!empty($row['book_bg_img'])) {
								$bg_path = 'images/' . $row['book_bg_img'];
								$bg_thumb_path = 'images/thumbs/' . $row['book_bg_img'];
								if (file_exists($bg_path)) {
									@unlink($bg_path);
								}
								if (file_exists($bg_thumb_path)) {
									@unlink($bg_thumb_path);
								}
							}

							// Deletar arquivo PDF/EPUB se for local
							if (!empty($row['book_file_type']) && $row['book_file_type'] == "local" && !empty($row['book_file_url'])) {
								$file_name = basename($row['book_file_url']);
								$file_path = 'uploads/' . $file_name;
								if (file_exists($file_path)) {
									@unlink($file_path);
								}
								// Também tentar com o caminho completo removido (se houver)
								if (strpos($row['book_file_url'], 'uploads/') !== false) {
									$file_path_alt = $row['book_file_url'];
									if (file_exists($file_path_alt)) {
										@unlink($file_path_alt);
									}
								}
							}
						}
						$deleteSql = "DELETE FROM tbl_books WHERE `cat_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_sub_category WHERE `cat_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						mysqli_free_result($res);

						$sqlCategory = "SELECT * FROM $table WHERE `cid` IN ($ids)";
						$res = mysqli_query($mysqli, $sqlCategory);
						while ($row = mysqli_fetch_assoc($res)) {
							if ($row['category_image'] != "") {
								unlink('images/' . $row['category_image']);
								unlink('images/thumbs/' . $row['category_image']);
							}
						}

						$deleteSql = "DELETE FROM $table WHERE `cid` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					} else if ($table == 'tbl_books') {

						$sql = "SELECT * FROM tbl_books WHERE `id` IN ($ids)";
						$res = mysqli_query($mysqli, $sql);

						while ($row = mysqli_fetch_assoc($res)) {
							// Deletar imagem de capa e thumbnail
							if (!empty($row['book_cover_img'])) {
								$cover_path = 'images/' . $row['book_cover_img'];
								$thumb_path = 'images/thumbs/' . $row['book_cover_img'];
								if (file_exists($cover_path)) {
									@unlink($cover_path);
								}
								if (file_exists($thumb_path)) {
									@unlink($thumb_path);
								}
							}

							// Deletar imagem de fundo e thumbnail
							if (!empty($row['book_bg_img'])) {
								$bg_path = 'images/' . $row['book_bg_img'];
								$bg_thumb_path = 'images/thumbs/' . $row['book_bg_img'];
								if (file_exists($bg_path)) {
									@unlink($bg_path);
								}
								if (file_exists($bg_thumb_path)) {
									@unlink($bg_thumb_path);
								}
							}

							// Deletar arquivo PDF/EPUB se for local
							if (!empty($row['book_file_type']) && $row['book_file_type'] == "local" && !empty($row['book_file_url'])) {
								$file_name = basename($row['book_file_url']);
								$file_path = 'uploads/' . $file_name;
								if (file_exists($file_path)) {
									@unlink($file_path);
								}
								// Também tentar com o caminho completo removido (se houver)
								if (strpos($row['book_file_url'], 'uploads/') !== false) {
									$file_path_alt = $row['book_file_url'];
									if (file_exists($file_path_alt)) {
										@unlink($file_path_alt);
									}
								}
							}
						}

						$deleteSql = "DELETE FROM $table WHERE `id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_slider WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_favourite WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_reports WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_rating WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_comments WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);

						$deleteSql = "DELETE FROM tbl_user_continue WHERE `book_id` IN ($ids)";
						mysqli_query($mysqli, $deleteSql);
					}

					$_SESSION['msg'] = "12";
				}

				$response['status'] = 1;
				echo json_encode($response);
				break;

			default:
				# code...
				break;
		}
	}
}
