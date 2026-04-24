<?php
include("includes/connection.php");
include("includes/function.php");
include("language/app_language.php");
include("smtp_email.php");

define("APP_FROM_EMAIL", $settings_details['email_from']);

define("PACKAGE_NAME", $settings_details['package_name']);

date_default_timezone_set("America/Sao_Paulo");

$file_path = getBaseUrl();
	
     function get_user_name($user_id)
	{	
		global $mysqli;

		$u_query="SELECT * FROM tbl_users WHERE tbl_users.id='".$user_id."'";
		$u_sql = mysqli_query($mysqli,$u_query)or die(mysqli_error($mysqli));

		$u_row=mysqli_fetch_assoc($u_sql);

		return $u_row['name'];
	}

	function get_total_books($cat_id, $acervo_id = null)
	{	
		global $mysqli;

		$qry_books = "SELECT COUNT(DISTINCT tbl_books.id) as num FROM tbl_books WHERE cat_id LIKE '%".$cat_id."%'";
		
		// Se houver acervo_id, filtrar apenas livros desse acervo
		if (!empty($acervo_id)) {
			$qry_books .= " AND tbl_books.id IN (SELECT book_id FROM livros_acervos WHERE acervo_id = " . intval($acervo_id) . ")";
		}
		
		$total_books = mysqli_fetch_array(mysqli_query($mysqli, $qry_books));
		$total_books = $total_books['num'];

		return $total_books;
	}

	/**
	 * Retorna todos os IDs de livros associados a uma seção da home,
	 * considerando tanto tbl_home_section.section_books quanto tbl_books.section_ids.
	 * O retorno é uma string CSV de IDs (ex: "1,2,3") ou string vazia.
	 */
	function get_all_book_ids_for_section_api($section_id, $section_books_csv = '')
	{
		global $mysqli;
		
		$section_id = intval($section_id);
		if ($section_id <= 0) {
			return '';
		}
		
		$ids = array();
		
		// IDs já gravados em tbl_home_section.section_books
		if (!empty($section_books_csv)) {
			$from_section = explode(',', $section_books_csv);
			foreach ($from_section as $id) {
				$id = trim($id);
				if ($id !== '' && is_numeric($id)) {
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
		$ids = array_unique(array_filter($ids, function($id) {
			return !empty($id) && is_numeric($id);
		}));
		
		if (empty($ids)) {
			return '';
		}
		
		return implode(',', $ids);
	}

	if($_GET['method_name'] == 'home')
	{
	    // Buscar acervo_id do usuário se fornecido
	    $acervo_id = null;
	    if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
	        $acervo_id = get_user_acervo_id($_GET['user_id']);
	    }
	    // Também aceitar acervo_id direto (do app Flutter)
	    if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
	        $acervo_id = intval($_GET['acervo_id']);
	    }
	    
	    $jsonObj1= array(); 
	  
	    $query1="SELECT * FROM tbl_books
	    LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
	    LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
	    WHERE tbl_books.featured=1
	    ORDER BY tbl_books.id DESC";
	    
	    // Adicionar filtro de acervo
	    $query1 = add_acervo_filter($query1, $acervo_id);

	    $sql1 = mysqli_query($mysqli,$query1)or die(mysqli_error($mysqli));

	    while($data1 = mysqli_fetch_assoc($sql1))
	    {
	      $row1['id'] = $data1['id'];
	      $row1['cat_id'] =  explode(",",$data1['cat_id']);
	      $row1['aid'] = $data1['aid'];
	      $row1['book_title'] = $data1['book_title'];
	      $row1['book_cover_img'] = $data1['book_cover_img'];
	      // $row1['book_bg_img'] = $data1['book_bg_img'];
	      $row1['book_file_type'] = $data1['book_file_type'];
	      $row1['book_file_url'] = $data1['book_file_url'];
	      $row1['book_description'] = $data1['book_description'];
	      
	      $row1['total_rate'] = $data1['total_rate'];
	      $row1['rate_avg'] = $data1['rate_avg'];
	      $row1['book_views'] = $data1['book_views'];

	      $row1['author_id'] = $data1['author_id'];
	      $row1['author_name'] = $data1['author_name'];
	      $row1['author_description'] = $data1['author_description'];
	 
	      $row1['cid'] = $data1['cid'];
	      $row1['category_name'] = $data1['category_name'];
	      $row1['category_image'] = $file_path . 'images/' . $data1['category_image'];
		    $row1['category_image_thumb'] = $file_path . 'images/thumbs/' . $data1['category_image'];
 	       
	      array_push($jsonObj1,$row1);
	    }

	    $row['featured_books'] = $jsonObj1;

	    $jsonObj2= array(); 
	 
	    $query2="SELECT * FROM tbl_books
	    LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
	    LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id  where tbl_books.status = 1
	    ORDER BY tbl_books.id DESC LIMIT 3";
	    
	    // Adicionar filtro de acervo
	    $query2 = add_acervo_filter($query2, $acervo_id);

	    $sql2 = mysqli_query($mysqli,$query2)or die(mysqli_error($mysqli));

	    while($data2 = mysqli_fetch_assoc($sql2))
	    {
	      $row2['id'] = $data2['id'];
	      $row2['cat_id'] =  explode(",",$data2['cat_id']);
	      $row2['aid'] = $data2['aid'];
	      $row2['book_title'] = $data2['book_title'];
	      $row2['book_cover_img'] = $data2['book_cover_img'];
	      // $row2['book_bg_img'] = $data2['book_bg_img'];
	      $row2['book_file_type'] = $data2['book_file_type'];
	      $row2['book_file_url'] = $data2['book_file_url'];
	      $row2['book_description'] = $data2['book_description'];
	      
	      $row2['total_rate'] = $data2['total_rate'];
	      $row2['rate_avg'] = $data2['rate_avg'];
	      $row2['book_views'] = $data2['book_views'];

	      $row2['author_id'] = $data2['author_id'];
	      $row2['author_name'] = $data2['author_name'];
	      $row2['author_description'] = $data2['author_description'];
	 
	      $row2['cid'] = $data2['cid'];
	      $row2['category_name'] = $data2['category_name'];
	      $row2['category_image'] = $file_path . 'images/' . $data2['category_image'];
		    $row2['category_image_thumb'] = $file_path . 'images/thumbs/' . $data2['category_image'];
 	      
	      array_push($jsonObj2,$row2);
	    } 
	    $row['latest_books'] = $jsonObj2;

		 	$jsonObj3= array(); 
	   
	    $query3="SELECT * FROM tbl_books
	    LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
	    LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
	    ORDER BY tbl_books.book_views DESC,tbl_books.total_rate DESC LIMIT 3";
	    
	    // Adicionar filtro de acervo
	    $query3 = add_acervo_filter($query3, $acervo_id);

	    $sql3 = mysqli_query($mysqli,$query3)or die(mysqli_error($mysqli));

	    while($data3 = mysqli_fetch_assoc($sql3))
	    {
	      $row3['id'] = $data3['id'];
	      $row3['cat_id'] =  explode(",",$data3['cat_id']);
	      $row3['aid'] = $data3['aid'];
	      $row3['book_title'] = $data3['book_title'];
	      $row3['book_description'] = stripslashes($data3['book_description']);
	      $row3['book_cover_img'] = $data3['book_cover_img'];
	      // $row3['book_bg_img'] = $data3['book_bg_img'];
	      $row3['book_file_type'] = $data3['book_file_type'];
	      $row3['book_file_url'] = $data3['book_file_url'];
	      $row3['book_description'] = $data3['book_description'];
	      
	      $row3['total_rate'] = $data3['total_rate'];
	      $row3['rate_avg'] = $data3['rate_avg'];
	      $row3['book_views'] = $data3['book_views'];

	      $row3['author_id'] = $data3['author_id'];
	      $row3['author_name'] = $data3['author_name'];
	      $row3['author_description'] = $data3['author_description'];
	 
	      $row3['cid'] = $data3['cid'];
	      $row3['category_name'] = $data3['category_name'];
	      $row3['category_image'] = $file_path . 'images/' . $data3['category_image'];
		    $row3['category_image_thumb'] = $file_path . 'images/thumbs/' . $data3['category_image'];
	       
	      array_push($jsonObj3,$row3);
	    } 
	    $row['popular_books'] = $jsonObj3;
	    $set['EBOOK_APP'] = $row;
	    header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
	    die();
  }
    else if($_GET['method_name'] == 'cat_list')
	{
	    // Buscar acervo_id do usuário se fornecido
	    $acervo_id = null;
	    if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
	        $acervo_id = get_user_acervo_id($_GET['user_id']);
	    }
	    // Também aceitar acervo_id direto (do app Flutter)
	    if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
	        $acervo_id = intval($_GET['acervo_id']);
	    }
	    
		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;


		$query="SELECT * FROM tbl_category ORDER BY tbl_category.cid ".$cat_order."";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
 			$row['total_books'] = get_total_books($data['cid'], $acervo_id); 

			array_push($jsonObj,$row);
		
		}


		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
 	else if($_GET['method_name'] == 'removecomment')
 	{
 		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;
    $id = isset($_GET['comment_id']) ? $_GET['comment_id'] : 0;

		$query="DELETE FROM tbl_comments WHERE `id`=$id";
		if(mysqli_query($mysqli, $query))
		{
      $set['EBOOK_APP'][]=array('msg' => "Comentário excluído com sucesso!",'success'=>'1');
    } 
    else
    {
      $set['EBOOK_APP'][]=array('msg' => "Comentário não excluído!",'success'=>'0');
    }

 		// array_push($jsonObj,$row);
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
	else if($_GET['method_name'] == 'add_comment')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
		$comment_text = isset($_GET['comment_text']) ? trim(urldecode($_GET['comment_text'])) : '';

		// Validar dados
		if (empty($comment_text)) {
			$set['EBOOK_APP'][] = array('msg' => "Comentário não pode estar vazio!", 'success' => '0');
		} else {
			// Buscar dados do usuário usando prepared statement
			$stmt = $mysqli->prepare("SELECT * FROM tbl_users WHERE id = ?");
			$stmt->bind_param("i", $user_id);
			$stmt->execute();
			$user_result = $stmt->get_result();
			
			if ($user_result && $row_user = mysqli_fetch_assoc($user_result)) {
				$user_name = mysqli_real_escape_string($mysqli, $row_user['name']);
				$user_image = mysqli_real_escape_string($mysqli, $row_user['user_image']);
				$user_type = mysqli_real_escape_string($mysqli, $row_user['type']);
				
				// Sanitizar comentário
				$comment_text = mysqli_real_escape_string($mysqli, $comment_text);
				
				// Inserir comentário usando prepared statement
				$stmt2 = $mysqli->prepare("INSERT INTO tbl_comments (book_id, user_id, user_name, user_image, user_type, comment_text, dt_rate) VALUES (?, ?, ?, ?, ?, ?, NOW())");
				$stmt2->bind_param("iissss", $book_id, $user_id, $user_name, $user_image, $user_type, $comment_text);
				
				if ($stmt2->execute()) {
					$set['EBOOK_APP'][] = array('msg' => "Comentário enviado com sucesso!", 'success' => '1');
				} else {
					$set['EBOOK_APP'][] = array('msg' => "Erro ao enviar comentário!", 'success' => '0');
				}
				$stmt2->close();
			} else {
				$set['EBOOK_APP'][] = array('msg' => "Usuário não encontrado!", 'success' => '0');
			}
			$stmt->close();
		}

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
 	else if($_GET['method_name'] == 'removeuser')
 	{
 		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;
    $id = isset($_GET['user_id']) ? $_GET['user_id'] : 0;
		$query="DELETE FROM tbl_users WHERE `id`=$id";
		
		if(mysqli_query($mysqli, $query))
		{
      $set['EBOOK_APP'][]=array('msg' => "Usuário excluído com sucesso!",'success'=>'1');
    } 
    else
    {
      $set['EBOOK_APP'][]=array('msg' => "Usuário não excluído!",'success'=>'0');
    }

 		// array_push($jsonObj,$row);
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
	else if($_GET['method_name'] == "home_section_id") 
	{
		$user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
		
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (!empty($user_id)) {
			$acervo_id = get_user_acervo_id($user_id);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}
		
		$post_order_by = API_CAT_POST_ORDER_BY;
		$banner_id=isset($_GET['homesection_id']) ? $_GET['homesection_id'] : 0;
		$page=isset($_GET['page']) ? $_GET['page'] : 1;

		$sql_banner="SELECT * FROM tbl_home_section WHERE status='1' AND `id`='$banner_id' ORDER BY tbl_home_section.`id` DESC";
		$res_banner = mysqli_query($mysqli,$sql_banner);
		$row_banner=mysqli_fetch_assoc($res_banner);

		// Combinar livros da própria seção com livros que referenciam essa seção em tbl_books.section_ids
		$raw_section_books = isset($row_banner['section_books']) ? trim($row_banner['section_books']) : '';
		$songs_ids = get_all_book_ids_for_section_api($banner_id, $raw_section_books);
		
		// Filtrar IDs de livros por acervo
		if (!empty($acervo_id) && !empty($songs_ids)) {
			$songs_ids = filter_book_ids_by_acervo($songs_ids, $acervo_id);
		}
		
		// Se não houver livros após filtro, retornar array vazio
		if (empty($songs_ids)) {
			$set['EBOOK_APP'] = array();
			header('Content-Type: application/json; charset=utf-8');
			echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
			die();
		}
		
    $query_rec = "SELECT COUNT(*) as num FROM tbl_books LEFT JOIN tbl_category ON tbl_books.`cat_id`= tbl_category.`cid` WHERE tbl_books.`id` IN ($songs_ids) AND tbl_books.`status`='1'";
		$total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query_rec));

		$page_limit = 10;

		$limit = ($page - 1) * $page_limit;

		$jsonObj = array();

    $sql = "SELECT * FROM tbl_books	LEFT JOIN tbl_category ON tbl_books.`cat_id`= tbl_category.`cid` LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id WHERE tbl_books.`id` IN ($songs_ids) AND tbl_books.`status`='1' ORDER BY tbl_books.`id` $post_order_by LIMIT $limit, $page_limit";
		$result = mysqli_query($mysqli, $sql);

		while ($data = mysqli_fetch_assoc($result))
		{
			$row['total_records'] = $total_pages['num'];
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['featured'] = $data['featured'];
			$row['book_title'] = $data['book_title'];
			// $row['book_price'] = $data['book_price'];
			$row['book_description'] = $data['book_description'];
			$row['book_cover_img'] = $data['book_cover_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];

			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];

			array_push($jsonObj, $row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		mysqli_free_result($result);

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
 	else if($_GET['method_name'] == "home_section") 
	{
		$user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
		
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (!empty($user_id)) {
			$acervo_id = get_user_acervo_id($user_id);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}

		$query_rec = "SELECT COUNT(*) as num FROM tbl_home_section WHERE status = '1' ORDER BY tbl_home_section.`id` DESC";
		$total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query_rec));

		$jsonObj = array();

		$query = "SELECT * FROM tbl_home_section WHERE status = '1' ORDER BY tbl_home_section.`id` DESC";
		$sql = mysqli_query($mysqli, $query);
		while ($data = mysqli_fetch_assoc($sql)) 
		{
			$section_id = isset($data['id']) ? intval($data['id']) : 0;
			$raw_section_books = isset($data['section_books']) ? $data['section_books'] : '';

			// Combinar livros definidos diretamente na seção com os livros que apontam para essa seção em tbl_books.section_ids
			$section_books = get_all_book_ids_for_section_api($section_id, $raw_section_books);
			
			// Filtrar livros da seção por acervo
			if (!empty($acervo_id) && !empty($section_books)) {
				$section_books = filter_book_ids_by_acervo($section_books, $acervo_id);
			}
			
			$row['id'] = $data['id'];
			$row['section_title'] = $data['section_title'];
			$row['song_list'] = $section_books;

			array_push($jsonObj, $row);
		}

		$set['EBOOK_APP'] = $jsonObj;

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	} 
  else if($_GET['method_name'] == 'rating_check')
  {	  
	  $user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
	  $book_id=isset($_GET['book_id']) ? $_GET['book_id'] : 0;

	  $query1 = mysqli_query($mysqli,"select * from tbl_rating where book_id  = '$book_id' && user_id = '$user_id' "); 
	  while($data1 = mysqli_fetch_assoc($query1))
	  {
	    $rate_db1[] = $data1;
	  }

	  // print_r($rate_db1);

	  if(@count($rate_db1) == 0 )
	  {
	 		echo '{"EBOOK_APP":[{"MSG":"Você ainda não avaliou","sucess" : "0", "rate" : "0"}]}';
	  }
	  else
	  {
	    $user_rate = $rate_db1[0]['rate'];
	    echo '{"EBOOK_APP":[{"MSG":"Você já avaliou","sucess" : "1", "rate" : "'.$user_rate.'"}]}';
	  }
	  die();
	}
	else if($_GET['method_name'] == 'submit_rating')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
		$rate = isset($_GET['rate']) ? intval($_GET['rate']) : 0;
		
		// Validar rate (1-5 estrelas)
		if ($rate < 1 || $rate > 5) {
			echo '{"EBOOK_APP":[{"MSG":"Avaliação inválida","success" : "0"}]}';
			die();
		}
		
		// Verificar se já existe avaliação deste usuário para este livro
		$check_query = "SELECT * FROM tbl_rating WHERE book_id = '$book_id' AND user_id = '$user_id'";
		$check_result = mysqli_query($mysqli, $check_query);
		$existing_rating = mysqli_fetch_assoc($check_result);
		
		if ($existing_rating) {
			// Atualizar avaliação existente
			$update_query = "UPDATE tbl_rating SET rate = '$rate', dt_rate = NOW() WHERE book_id = '$book_id' AND user_id = '$user_id'";
			mysqli_query($mysqli, $update_query);
			$message = "Avaliação atualizada com sucesso";
		} else {
			// Inserir nova avaliação
			$insert_query = "INSERT INTO tbl_rating (book_id, user_id, ip, rate, dt_rate) VALUES ('$book_id', '$user_id', '', '$rate', NOW())";
			mysqli_query($mysqli, $insert_query);
			$message = "Avaliação enviada com sucesso";
		}
		
		// Recalcular média e total de avaliações
		$avg_query = "SELECT AVG(rate) as avg_rate, COUNT(*) as total_rates FROM tbl_rating WHERE book_id = '$book_id'";
		$avg_result = mysqli_query($mysqli, $avg_query);
		$avg_data = mysqli_fetch_assoc($avg_result);
		$avg_rate = round($avg_data['avg_rate'], 1);
		$total_rates = $avg_data['total_rates'];
		
		// Atualizar tabela de livros
		$update_book = "UPDATE tbl_books SET rate_avg = '$avg_rate', total_rate = '$total_rates' WHERE id = '$book_id'";
		mysqli_query($mysqli, $update_book);
		
		echo '{"EBOOK_APP":[{"MSG":"' . $message . '","success":"1","avg_rate":"' . $avg_rate . '","total_rates":"' . $total_rates . '"}]}';
		die();
	}
	else if($_GET['method_name'] == 'cat_id')
	{  
		$post_order_by=API_CAT_POST_ORDER_BY;

		$cat_id=isset($_GET['cat_id']) ? $_GET['cat_id'] : 0;
		
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$acervo_id = get_user_acervo_id($_GET['user_id']);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}

		$jsonObj= array();	
	
	  $query="SELECT * FROM tbl_books
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id 
		where tbl_books.cat_id='".$cat_id."' ORDER BY tbl_books.id ".$post_order_by."";
		
		// Adicionar filtro de acervo
		$query = add_acervo_filter($query, $acervo_id);

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
 			 

			array_push($jsonObj,$row);
		
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'author_list')
 	{
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$acervo_id = get_user_acervo_id($_GET['user_id']);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}
		
 		$jsonObj= array();
		
		$author_order=API_AUTHOR_ORDER_BY;
		
		// Se houver acervo_id, filtrar apenas autores que têm livros no acervo
		if (!empty($acervo_id)) {
			$query="SELECT DISTINCT tbl_author.* FROM tbl_author 
			INNER JOIN tbl_books ON tbl_author.author_id = tbl_books.aid
			INNER JOIN livros_acervos la ON la.book_id = tbl_books.id
			WHERE la.acervo_id = " . intval($acervo_id) . "
			ORDER BY tbl_author.".$author_order."";
		} else {
			$query="SELECT * FROM tbl_author ORDER BY tbl_author.".$author_order."";
		}
		
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_image'] = $data['author_image'];
			$row['author_description'] = $data['author_description'];
 			  
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
 	else if($_GET['method_name'] == 'author_id')
	{
		$post_order_by=API_AUTHOR_POST_ORDER_BY;

		$author_id=isset($_GET['author_id']) ? $_GET['author_id'] : 0;
		
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$acervo_id = get_user_acervo_id($_GET['user_id']);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}	

		$jsonObj= array();	
	
	  $query="SELECT * FROM tbl_books
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id  
		where tbl_books.aid='".$author_id."' ORDER BY tbl_books.id ".$post_order_by."";
		
		// Adicionar filtro de acervo
		$query = add_acervo_filter($query, $acervo_id);
	

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_image'] = $data['author_image'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
 			 
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}	
	else if($_GET['method_name'] == 'latest')
	{
	    // Buscar acervo_id do usuário se fornecido
	    $acervo_id = null;
	    if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
	        $acervo_id = get_user_acervo_id($_GET['user_id']);
	    }
	    // Também aceitar acervo_id direto (do app Flutter)
	    if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
	        $acervo_id = intval($_GET['acervo_id']);
	    }
	    
		$limit=API_LATEST_LIMIT;

		$jsonObj= array();	
 
		$query="SELECT * FROM tbl_books
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
		ORDER BY tbl_books.id DESC LIMIT $limit";
		
		// Adicionar filtro de acervo
		$query = add_acervo_filter($query, $acervo_id);

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			// $row['book_bg_img'] = $data['book_bg_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'allbook')
	{
	    // Buscar acervo_id do usuário se fornecido
	    $acervo_id = null;
	    if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
	        $acervo_id = get_user_acervo_id($_GET['user_id']);
	    }
	    // Também aceitar acervo_id direto (do app Flutter)
	    if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
	        $acervo_id = intval($_GET['acervo_id']);
	    }
	    
		//$limit=$_GET['latest'];	 

		$limit=API_LATEST_LIMIT;

		$jsonObj= array();	
 
		$query="SELECT * FROM tbl_books
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
		ORDER BY tbl_books.id";
		
		// Adicionar filtro de acervo
		$query = add_acervo_filter($query, $acervo_id);

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			// $row['book_bg_img'] = $data['book_bg_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'search_text')
	{
    $search_text=isset($_GET['search_text']) ? $_GET['search_text'] : '';
    
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$acervo_id = get_user_acervo_id($_GET['user_id']);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}
		
		$jsonObj= array();	
 
		$query="SELECT * FROM tbl_books
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id 
		WHERE  tbl_books.book_title LIKE '%".$search_text."%'
		ORDER BY tbl_books.book_title";
		
		// Adicionar filtro de acervo
		$query = add_acervo_filter($query, $acervo_id);

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			// $row['book_bg_img'] = $data['book_bg_img'];
			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
 			
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}	
	else if($_GET['method_name'] == 'book_id')
	{
		$book_id=isset($_GET['book_id']) ? $_GET['book_id'] : 0;	 
		
		// Buscar acervo_id do usuário se fornecido
		$acervo_id = null;
		if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
			$acervo_id = get_user_acervo_id($_GET['user_id']);
		}
		// Também aceitar acervo_id direto (do app Flutter)
		if (isset($_GET['acervo_id']) && !empty($_GET['acervo_id'])) {
			$acervo_id = intval($_GET['acervo_id']);
		}
		
		// Se houver acervo_id, verificar se o livro pertence ao acervo
		if (!empty($acervo_id)) {
			$book_id_int = intval($book_id);
			$acervo_id_int = intval($acervo_id);
			$chk = mysqli_query(
				$mysqli,
				"SELECT 1 FROM livros_acervos WHERE book_id = $book_id_int AND acervo_id = $acervo_id_int LIMIT 1"
			);
			if ($chk && $chk->num_rows === 0) {
				$set['EBOOK_APP'] = array();
				header('Content-Type: application/json; charset=utf-8');
				echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
				die();
			}
		}
				 
		$jsonObj= array();	

		$query="SELECT * FROM tbl_books 
		LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
		LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
		WHERE id='".$book_id."'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{
			 
			$row['id'] = $data['id'];
			$row['cat_id'] = $data['cat_id'];
			$row['aid'] = $data['aid'];
			$row['featured'] = $data['featured'];
			$row['book_title'] = $data['book_title'];
			$row['book_description'] = stripslashes($data['book_description']);
			$row['book_cover_img'] = $data['book_cover_img'];
			// $row['book_bg_img'] = $data['book_bg_img'];

			$row['book_file_type'] = $data['book_file_type'];
			$row['book_file_url'] = $data['book_file_url'];
			
			$row['total_rate'] = $data['total_rate'];
			$row['rate_avg'] = $data['rate_avg'];
			$row['book_views'] = $data['book_views'];

			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_description'] = $data['author_description'];
 
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
  			
			//Related book
      $qry2="SELECT * FROM tbl_books 
			LEFT JOIN tbl_category ON tbl_books.cat_id= tbl_category.cid
			LEFT JOIN tbl_author ON tbl_books.aid= tbl_author.author_id   
			WHERE id!='".$book_id."' AND cat_id='".$data['cat_id']."'";
			// Adicionar filtro de acervo para livros relacionados
			$qry2 = add_acervo_filter($qry2, $acervo_id);
      $result2=mysqli_query($mysqli,$qry2); 

      if($result2->num_rows > 0)
      {
      	while ($related_books=mysqli_fetch_array($result2)) 
      	{
	 		    $row2['id'] = $related_books['id'];
					$row2['cat_id'] = $related_books['cat_id'];
					$row2['aid'] = $related_books['aid'];
					$row2['book_title'] = $related_books['book_title'];
					$row2['book_description'] = $related_books['book_description'];
					$row2['book_cover_img'] = $related_books['book_cover_img'];
					$row2['book_file_type'] = $related_books['book_file_type'];
					$row2['book_file_url'] = $related_books['book_file_url'];
					
					$row2['total_rate'] = $related_books['total_rate'];
					$row2['rate_avg'] = $related_books['rate_avg'];
					$row2['book_views'] = $related_books['book_views'];

					$row2['author_id'] = $related_books['author_id'];
					$row2['author_name'] = $related_books['author_name'];
					$row2['author_description'] = $related_books['author_description'];
		 
					$row2['cid'] = $related_books['cid'];
					$row2['category_name'] = $related_books['category_name'];
					$row2['category_image'] = $file_path . 'images/' . $related_books['category_image'];
	        $row2['category_image_thumb'] = $file_path . 'images/thumbs/' . $related_books['category_image'];
	 		    $row['related_books'][]= $row2;
			  }
      }
      else
      {	
      	$row['related_books']= array();
      }

			//Comments
		  $qry3="SELECT * FROM tbl_comments where book_id='".$book_id."' ORDER BY id";
		  $result3=mysqli_query($mysqli,$qry3); 

      if($result3->num_rows > 0)
      {
      		while ($row_comments=mysqli_fetch_array($result3)) 
      		{
 		      	$row3['book_id'] = $row_comments['book_id'];
 		      	$row3['user_name'] = $row_comments['user_name'];
	 		      	//$row3['user_name'] = get_user_name($row_comments['user_id']);
	 		      	$row3['comment_text'] = $row_comments['comment_text'];

	 		      	$user_image = $row_comments['user_image'];
			 			$user_type = $row_comments['user_type'];
			 			if(empty($user_image))
			 			{
			 			  $row3['user_image'] = $file_path . 'images/add-image.png';
			 			}
			 			else if($user_type == 'Google' || $user_type == 'Facebook')
			 			{
			        $row3['user_image'] = $row_comments['user_image'];
			 			}
			 			else
			 			{
			 				$row3['user_image'] = $file_path . 'images/' .$row_comments['user_image'];    
			 			}
	 			
 		      	// Formatação de data em português
				$date = strtotime($row_comments['dt_rate']);
				$meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
				$row3['dt_rate'] = date('d', $date) . '-' . $meses[date('n', $date) - 1] . '-' . date('Y', $date);
 		      	$row['user_comments'][]= $row3;
		      }
      }
      else
      {	
      	$row['user_comments']=array();
      }
			array_push($jsonObj,$row);
		}

		$view_qry=mysqli_query($mysqli,"UPDATE tbl_books SET book_views = book_views + 1 WHERE id = '".$_GET['book_id']."'");

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();	
	}
	else if($_GET['method_name'] == 'get_all_comments')
	{
		$book_id=isset($_GET['books_id']) ? $_GET['books_id'] : 0;

	  $query="SELECT * FROM tbl_comments where book_id='".$book_id."'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));
    $jsonObj= array();
		while($data = mysqli_fetch_assoc($sql))
		{
	
			$row['id'] = $data['id'];
			$row['book_id'] = $data['book_id'];
 			$row['user_id'] = $data['user_id'];
 			$user_image = $data['user_image'];
 			$user_type = $data['user_type'];

 			if(empty($user_image))
 			{
 			  $row['user_image'] = $file_path . 'images/add-image.png';
 			}
 			else if($user_type == 'Google' || $user_type == 'Facebook')
 			{
        $row['user_image'] = $data['user_image'];
 			}
 			else
 			{
 				$row['user_image'] = $file_path . 'images/' .$data['user_image'];    
 			}
			$row['user_name'] = $data['user_name'];	
			$row['user_email'] = $data['user_email'];
			$row['comment_text'] = $data['comment_text'];
			//$row['dt_rate'] = $data['dt_rate'];
			
			// Formatação de data em português
			$date = $data['dt_rate'];
			$timestamp = strtotime($date);
			$meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
			$row['dt_rate'] = date('d', $timestamp) . '-' . $meses[date('n', $timestamp) - 1] . '-' . date('Y', $timestamp);   
			$row['comment_on'] = $data['comment_on'];
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'toggle_favourite')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

		if ($user_id <= 0 || $book_id <= 0) {
			$set['EBOOK_APP'][] = array(
				'msg' => 'Parâmetros inválidos',
				'success' => '0',
				'is_favourite' => '0',
			);
			header('Content-Type: application/json; charset=utf-8');
			echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
			die();
		}

		$qry = "SELECT id FROM tbl_favourite WHERE user_id = $user_id AND book_id = $book_id LIMIT 1";
		$res = mysqli_query($mysqli, $qry);

		if ($res && mysqli_num_rows($res) > 0) {
			// Já é favorito → remover
			$row = mysqli_fetch_assoc($res);
			$fav_id = intval($row['id']);
			mysqli_query($mysqli, "DELETE FROM tbl_favourite WHERE id = $fav_id");
			$set['EBOOK_APP'][] = array(
				'msg' => $app_lang['favourite_remove_success'],
				'success' => '1',
				'is_favourite' => '0',
			);
		} else {
			// Não é favorito → adicionar
			$data = array(
				'book_id' => $book_id,
				'user_id' => $user_id,
			);
			$insert = Insert('tbl_favourite', $data);
			if ($insert) {
				$set['EBOOK_APP'][] = array(
					'msg' => $app_lang['favourite_success'],
					'success' => '1',
					'is_favourite' => '1',
				);
			} else {
				$set['EBOOK_APP'][] = array(
					'msg' => $app_lang['favourite_remove_error'],
					'success' => '0',
					'is_favourite' => '0',
				);
			}
		}

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'favourite_list')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$jsonObj = array();

		if ($user_id > 0) {
			$query = "SELECT book_id FROM tbl_favourite WHERE user_id = $user_id";
			$sql = mysqli_query($mysqli, $query) or die(mysqli_error($mysqli));
			while ($data = mysqli_fetch_assoc($sql)) {
				$row = array();
				$row['book_id'] = $data['book_id'];
				$jsonObj[] = $row;
			}
		}

		$set['EBOOK_APP'] = $jsonObj;
		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'book_page_state_list')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

		$jsonObj = array();

		if ($user_id > 0 && $book_id > 0) {
			$qry = "SELECT page, note, is_bookmark, updated_at
              FROM tbl_book_page_notes
              WHERE user_id = $user_id AND book_id = $book_id
              ORDER BY page ASC";
			$res = mysqli_query($mysqli, $qry);
			if ($res) {
				while ($rowDb = mysqli_fetch_assoc($res)) {
					$row = array();
					$row['page'] = intval($rowDb['page']);
					$row['note'] = isset($rowDb['note']) ? $rowDb['note'] : '';
					$row['is_bookmark'] = !empty($rowDb['is_bookmark']) ? '1' : '0';
					$row['updated_at'] = isset($rowDb['updated_at']) ? $rowDb['updated_at'] : '';
					$jsonObj[] = $row;
				}
			}
		}

		$set['EBOOK_APP'] = $jsonObj;
		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'book_page_state_save')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
		$page    = isset($_GET['page']) ? intval($_GET['page']) : 0;
		$is_bookmark = isset($_GET['is_bookmark']) ? intval($_GET['is_bookmark']) : 0;
		$has_note_param = isset($_GET['note']);
		$note_raw = $has_note_param ? trim($_GET['note']) : null;
		$note = $has_note_param ? mysqli_real_escape_string($mysqli, $note_raw) : null;

		if ($user_id <= 0 || $book_id <= 0 || $page <= 0) {
			$set['EBOOK_APP'][] = array(
				'success' => '0',
				'msg' => 'Parâmetros inválidos',
			);
			header('Content-Type: application/json; charset=utf-8');
			echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
			die();
		}

		$qry = "SELECT id, note, is_bookmark FROM tbl_book_page_notes
            WHERE user_id = $user_id AND book_id = $book_id AND page = $page
            LIMIT 1";
		$res = mysqli_query($mysqli, $qry);

		$existing_id = 0;
		$existing_note = '';
		$existing_is_bookmark = 0;
		if ($res && mysqli_num_rows($res) > 0) {
			$row = mysqli_fetch_assoc($res);
			$existing_id = intval($row['id']);
			$existing_note = isset($row['note']) ? $row['note'] : '';
			$existing_is_bookmark = !empty($row['is_bookmark']) ? 1 : 0;
		}

		$new_is_bookmark = $is_bookmark > 0 ? 1 : 0;
		$new_note = $existing_note;
		if ($has_note_param) {
			$new_note = $note_raw;
		}

		// Se não há bookmark nem texto, apagamos o registro (se existir)
		if ($existing_id > 0 && $new_is_bookmark === 0 && ($new_note === null || $new_note === '')) {
			mysqli_query($mysqli, "DELETE FROM tbl_book_page_notes WHERE id = $existing_id");
		} else if ($existing_id > 0) {
			// Atualiza registro existente
			$update_fields = "is_bookmark = $new_is_bookmark";
			if ($has_note_param) {
				$update_fields .= ", note = '" . mysqli_real_escape_string($mysqli, $new_note) . "'";
			}
			$sql = "UPDATE tbl_book_page_notes SET $update_fields WHERE id = $existing_id";
			mysqli_query($mysqli, $sql);
		} else {
			// Criar registro apenas se houver bookmark ou texto
			if ($new_is_bookmark === 1 || ($has_note_param && $new_note !== '')) {
				$data = array(
					'user_id' => $user_id,
					'book_id' => $book_id,
					'page' => $page,
					'is_bookmark' => $new_is_bookmark,
					'note' => $has_note_param ? $new_note : '',
				);
				Insert('tbl_book_page_notes', $data);
			}
		}

		$set['EBOOK_APP'][] = array(
			'success' => '1',
			'page' => $page,
			'is_bookmark' => strval($new_is_bookmark),
			'note' => $new_note === null ? '' : $new_note,
		);
		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'toggle_wishlist')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;

		if ($user_id <= 0 || $book_id <= 0) {
			$set['EBOOK_APP'][] = array(
				'msg' => 'Parâmetros inválidos',
				'success' => '0',
				'in_wishlist' => '0',
			);
			header('Content-Type: application/json; charset=utf-8');
			echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
			die();
		}

		$qry = "SELECT id FROM tbl_wishlist WHERE user_id = $user_id AND book_id = $book_id LIMIT 1";
		$res = mysqli_query($mysqli, $qry);

		if ($res && mysqli_num_rows($res) > 0) {
			$row = mysqli_fetch_assoc($res);
			$wish_id = intval($row['id']);
			mysqli_query($mysqli, "DELETE FROM tbl_wishlist WHERE id = $wish_id");
			$set['EBOOK_APP'][] = array(
				'msg' => 'Removido da lista Quero Ler',
				'success' => '1',
				'in_wishlist' => '0',
			);
		} else {
			$data = array(
				'book_id' => $book_id,
				'user_id' => $user_id,
			);
			$insert = Insert('tbl_wishlist', $data);
			if ($insert) {
				$set['EBOOK_APP'][] = array(
					'msg' => 'Adicionado à lista Quero Ler',
					'success' => '1',
					'in_wishlist' => '1',
				);
			} else {
				$set['EBOOK_APP'][] = array(
					'msg' => 'Erro ao atualizar lista Quero Ler',
					'success' => '0',
					'in_wishlist' => '0',
				);
			}
		}

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'wishlist_list')
	{
		$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
		$jsonObj = array();

		if ($user_id > 0) {
			$query = "SELECT book_id FROM tbl_wishlist WHERE user_id = $user_id";
			$sql = mysqli_query($mysqli, $query) or die(mysqli_error($mysqli));
			while ($data = mysqli_fetch_assoc($sql)) {
				$row = array();
				$row['book_id'] = $data['book_id'];
				$jsonObj[] = $row;
			}
		}

		$set['EBOOK_APP'] = $jsonObj;
		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'continue_reading')
	{
	    if(isset($_GET['con_user_id']) && isset($_GET['con_book_id']))
	    {
	        $book_id = intval($_GET['con_book_id']);
	        $user_id = intval($_GET['con_user_id']);
	        $current_page = isset($_GET['current_page']) ? intval($_GET['current_page']) : 1;
	        $total_pages = isset($_GET['total_pages']) ? intval($_GET['total_pages']) : 0;
	        if ($current_page < 1) $current_page = 1;
	        $jsonObj = array();
	        // Permitir múltiplos livros por usuário: 1 linha por (user, book)
	        $qry3 = "SELECT * FROM tbl_reading WHERE user_id = " . $user_id . " AND book_id = " . $book_id;
	        $result3 = mysqli_query($mysqli, $qry3);

	        if ($total_pages > 0 && $current_page >= $total_pages)
	        {
	            // Livro concluído: remover da lista de leitura contínua
	            $sql = "DELETE FROM tbl_reading WHERE user_id = $user_id AND book_id = $book_id";
	        }
	        else if ($result3 && $result3->num_rows > 0)
	        {
	            $sql = "UPDATE tbl_reading SET current_page = $current_page, total_pages = $total_pages WHERE user_id = $user_id AND book_id = $book_id";
	        }
	        else
	        {
	            $sql = "INSERT INTO tbl_reading (user_id, book_id, current_page, total_pages) VALUES ($user_id, $book_id, $current_page, $total_pages)";
	        }

	        if (mysqli_query($mysqli, $sql))
	        {
	            if ($total_pages > 0 && $current_page >= $total_pages) {
	                $set['EBOOK_APP'][] = array('msg' => "Leitura concluída e removida da lista de leitura contínua!", 'success' => '1');
	            } else {
	                $set['EBOOK_APP'][] = array('msg' => "Leitura contínua salva com sucesso!", 'success' => '1');
	            }
	        }
	        else
	        {
	            $set['EBOOK_APP'][] = array('msg' => "Leitura contínua não salva!", 'success' => '0');
	        }

	        header('Content-Type: application/json; charset=utf-8');
	        echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
	        die();
	    }
	    else
	    {
	        $set['EBOOK_APP'][] = array('msg' => "con_user_id ou con_book_id está faltando.... !", 'success' => '0');
	        header('Content-Type: application/json; charset=utf-8');
	        $json = json_encode($set);
	        echo $json;
	        exit;
	    }
	}
	else if($_GET['method_name'] == 'con_reding_book')
	{
		$con_read_user_id = isset($_GET['con_read_user_id']) ? intval($_GET['con_read_user_id']) : 0;
		$jsonObj = array();

		if ($con_read_user_id > 0)
		{
			$qry_books2 = "SELECT * FROM tbl_reading WHERE user_id = " . $con_read_user_id;
			$res_reading = mysqli_query($mysqli, $qry_books2);

			if ($res_reading && mysqli_num_rows($res_reading) > 0)
			{
				while ($total_books2 = mysqli_fetch_assoc($res_reading))
				{
					$book_id = (int)$total_books2['book_id'];
					$reading_current_page = isset($total_books2['current_page']) ? (int)$total_books2['current_page'] : 1;
					$reading_total_pages = isset($total_books2['total_pages']) ? (int)$total_books2['total_pages'] : 0;

					if ($book_id <= 0) {
						continue;
					}

					$query = "SELECT * FROM tbl_books LEFT JOIN tbl_category ON tbl_books.cat_id = tbl_category.cid
						LEFT JOIN tbl_author ON tbl_books.aid = tbl_author.author_id WHERE tbl_books.id = " . $book_id;
					$sql = mysqli_query($mysqli, $query) or die(mysqli_error($mysqli));

					while ($data = mysqli_fetch_assoc($sql))
					{
						$row['user_id'] = $con_read_user_id;
						$row['id'] = $data['id'];
						$row['cat_id'] = $data['cat_id'];
						$row['aid'] = $data['aid'];
						$row['featured'] = $data['featured'];
						$row['book_title'] = $data['book_title'];
						$row['book_description'] = stripslashes($data['book_description']);
						$row['book_cover_img'] = $file_path . 'images/' . $data['book_cover_img'];

						$row['book_file_type'] = $data['book_file_type'];
						$row['book_file_url'] = $data['book_file_url'];

						$row['total_rate'] = $data['total_rate'];
						$row['rate_avg'] = $data['rate_avg'];
						$row['book_views'] = $data['book_views'];

						$row['author_id'] = $data['author_id'];
						$row['author_name'] = $data['author_name'];
						$row['author_description'] = $data['author_description'];
		 
						$row['cid'] = $data['cid'];
						$row['category_name'] = $data['category_name'];
						$row['category_image'] = $file_path . 'images/' . $data['category_image'];
						$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
						$row['current_page'] = $reading_current_page;
						$row['total_pages'] = $reading_total_pages;
						array_push($jsonObj, $row);
					}
				}
			}
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name']=="delete_userdata")
	{
	  $user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
		$sql = "SELECT * FROM tbl_users WHERE id = '$user_id'";
		$res=mysqli_query($mysqli, $sql);

 		if(mysqli_num_rows($res) > 0)
 		{
        $data = array(				    
    			'is_deleted'  => 1,				    
    		);	
			  $updatePlayerID=Update('tbl_users', $data, "WHERE `id` =".$user_id);
			  $set['EBOOK_APP'][]=array('MSG' => 'Este usuário foi excluído. Entre em contato com o administrador.','success'=>'1');
 		}
 		else
 		{
 			$set['EBOOK_APP'][]=array('MSG' => "Usuário não encontrado",'success'=>'0');
 		}

 		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name']=="app_details")
	{
	    $jsonObj= array();	

		$query="SELECT * FROM tbl_settings WHERE id='1'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error($mysqli));

		while($data = mysqli_fetch_assoc($sql))
		{ 
			$row['app_name'] = $data['app_name'];
			$row['onesignal_rest_key'] = $data['onesignal_rest_key'];
			$row['onesignal_app_id'] = $data['onesignal_app_id'];
			$row['app_logo'] = $data['app_logo'];
			$row['app_version'] = $data['app_version'];
			$row['app_author'] = $data['app_author'];
			$row['app_contact'] = $data['app_contact'];
			$row['app_email'] = $data['app_email'];
			$row['app_website'] = $data['app_website'];
			$row['app_description'] = stripslashes($data['app_description']);
 			$row['publisher_id'] = $data['publisher_id'];
 			$row['interstital_ad_id'] = $data['interstital_ad_id'];
 			$row['interstital_ad_id_status'] = $data['interstital_ad_id_status'];
 			$row['banner_ad_id'] = $data['banner_ad_id'];
 			$row['banner_ad_id_status'] = $data['banner_ad_id_status'];
 			$row['interstital_ad_id_ios'] = $data['interstital_ad_id_ios'];
 			$row['interstital_ad_id_ios_status'] = $data['interstital_ad_id_ios_status'];
 			$row['banner_ad_id_ios'] = $data['banner_ad_id_ios'];
 			$row['banner_ad_id_ios_status'] = $data['banner_ad_id_ios_status'];
 			$row['app_open_ad_id'] = $data['app_open_ad_id'];
 			$row['app_open_ad_id_status'] = $data['app_open_ad_id_status'];
 			$row['ios_app_open_ad_id'] = $data['ios_app_open_ad_id'];
 			$row['ios_app_open_ad_id_status'] = $data['ios_app_open_ad_id_status'];
 			$row['app_privacy_policy'] = stripslashes($data['app_privacy_policy']);
 			
			array_push($jsonObj,$row);
		}

		$set['EBOOK_APP'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	   echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
	    die();	
	}
	else 
	{
			$set['EBOOK_APP'][] = array('msg' => 'Acesso negado ou dados não encontrados', 'success' => '1');
        	header('Content-Type: application/json; charset=utf-8');
        	echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        	die();
	}		
	 
	 
?>