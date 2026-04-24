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
		$u_sql = mysqli_query($mysqli,$u_query)or die(mysqli_error());

		$u_row=mysqli_fetch_assoc($u_sql);

		return $u_row['name'];
	}

	function get_total_books($cat_id)
	{	
		global $mysqli;

		$qry_books="SELECT COUNT(*) as num FROM Jogos WHERE cat_id='".$cat_id."'";
		$total_books = mysqli_fetch_array(mysqli_query($mysqli,$qry_books));
		$total_books = $total_books['num'];

		return $total_books;
	}

	if($_GET['method_name'] == 'home')
	{
	    $jsonObj1= array(); 
	  
	    $query1="SELECT * FROM Jogos
	    LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
	    LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
	    WHERE Jogos.featured=1
	    ORDER BY Jogos.id DESC";

	    $sql1 = mysqli_query($mysqli,$query1)or die(mysqli_error());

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
	 
	    $query2="SELECT * FROM Jogos
	    LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
	    LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id  where Jogos.status = 1
	    ORDER BY Jogos.id DESC LIMIT 3";

	    $sql2 = mysqli_query($mysqli,$query2)or die(mysqli_error());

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
	   
	    $query3="SELECT * FROM Jogos
	    LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
	    LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
	    ORDER BY Jogos.book_views DESC,Jogos.total_rate DESC LIMIT 3";

	    $sql3 = mysqli_query($mysqli,$query3)or die(mysqli_error());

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
	    $set['Bygames'] = $row;
	    header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
	    die();
  }
    else if($_GET['method_name'] == 'cat_list')
 	{
 		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;


		$query="SELECT * FROM Categoría_jogo ORDER BY Categoría_jogo.cid ".$cat_order."";
		$sql = mysqli_query($mysqli,$query)or die(mysql_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			
			$row['cid'] = $data['cid'];
			$row['category_name'] = $data['category_name'];
			$row['category_image'] = $file_path . 'images/' . $data['category_image'];
			$row['category_image_thumb'] = $file_path . 'images/thumbs/' . $data['category_image'];
 			$row['total_books'] = get_total_books($data['cid']); 

			array_push($jsonObj,$row);
		
		}


		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
 	else if($_GET['method_name'] == 'removecomment')
 	{
 		$jsonObj= array();
		
		$cat_order=API_CAT_ORDER_BY;
    $id = isset($_GET['comment_id']) ? $_GET['comment_id'] : 0;

		$query="DELETE FROM Comentarios_jogo WHERE `id`=$id";
		if(mysqli_query($mysqli, $query))
		{
      $set['Bygames'][]=array('msg' => "Comentário excluído com sucesso!",'success'=>'1');
    } 
    else
    {
      $set['Bygames'][]=array('msg' => "Comentário não excluído!",'success'=>'0');
    }

 		// array_push($jsonObj,$row);
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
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
      $set['Bygames'][]=array('msg' => "Usuário excluído com sucesso!",'success'=>'1');
    } 
    else
    {
      $set['Bygames'][]=array('msg' => "Usuário não excluído!",'success'=>'0');
    }

 		// array_push($jsonObj,$row);
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
	else if($_GET['method_name'] == "home_section_id") 
	{
		$user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
		$post_order_by = API_CAT_POST_ORDER_BY;
		$banner_id=isset($_GET['homesection_id']) ? $_GET['homesection_id'] : 0;
		$page=isset($_GET['page']) ? $_GET['page'] : 1;

		$sql_banner="SELECT * FROM Seções_jogo WHERE status='1' AND `id`='$banner_id' ORDER BY Seções_jogo.`id` DESC";
		$res_banner = mysqli_query($mysqli,$sql_banner);
		$row_banner=mysqli_fetch_assoc($res_banner);

		$songs_ids = trim($row_banner['section_books']);
    $query_rec = "SELECT COUNT(*) as num FROM Jogos LEFT JOIN Categoría_jogo ON Jogos.`cat_id`= Categoría_jogo.`cid` WHERE Jogos.`id` IN ($songs_ids) AND Jogos.`status`='1'";
		$total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query_rec));

		$page_limit = 10;

		$limit = ($page - 1) * $page_limit;

		$jsonObj = array();

    $sql = "SELECT * FROM Jogos	LEFT JOIN Categoría_jogo ON Jogos.`cat_id`= Categoría_jogo.`cid` LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id WHERE Jogos.`id` IN ($songs_ids) AND Jogos.`status`='1' ORDER BY Jogos.`id` $post_order_by LIMIT $limit, $page_limit";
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

		$set['Bygames'] = $jsonObj;
		mysqli_free_result($result);

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
 	else if($_GET['method_name'] == "home_section") 
	{
		$user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;

		$query_rec = "SELECT COUNT(*) as num FROM Seções_jogo WHERE status = '1' ORDER BY Seções_jogo.`id` DESC";
		$total_pages = mysqli_fetch_array(mysqli_query($mysqli, $query_rec));

		$jsonObj = array();

		$query = "SELECT * FROM Seções_jogo WHERE status = '1' ORDER BY Seções_jogo.`id` DESC";
		$sql = mysqli_query($mysqli, $query);
		while ($data = mysqli_fetch_assoc($sql)) 
		{
			$row['id'] = $data['id'];
			$row['section_title'] = $data['section_title'];
			$row['song_list'] = $data['section_books'];

			array_push($jsonObj, $row);
		}

		$set['Bygames'] = $jsonObj;

		header('Content-Type: application/json; charset=utf-8');
		echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	} 
  else if($_GET['method_name'] == 'rating_check')
  {	  
	  $user_id=isset($_GET['user_id']) ? $_GET['user_id'] : 0;
	  $book_id=isset($_GET['book_id']) ? $_GET['book_id'] : 0;

	  $query1 = mysqli_query($mysqli,"select * from rating_Jogos where book_id  = '$book_id' && user_id = '$user_id' "); 
	  while($data1 = mysqli_fetch_assoc($query1))
	  {
	    $rate_db1[] = $data1;
	  }

	  // print_r($rate_db1);

	  if(@count($rate_db1) == 0 )
	  {
	 		echo '{"Bygames":[{"MSG":"Você ainda não avaliou","sucess" : "0"}]}';
	  }
	  else
	  {
	    echo '{"Bygames":[{"MSG":"Você já avaliou","sucess" : "1"}]}';
	  }
	  die();
	}
	else if($_GET['method_name'] == 'cat_id')
	{  
		$post_order_by=API_CAT_POST_ORDER_BY;

		$cat_id=isset($_GET['cat_id']) ? $_GET['cat_id'] : 0;

		$jsonObj= array();	
	
	  $query="SELECT * FROM Jogos
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id 
		where Jogos.cat_id='".$cat_id."' ORDER BY Jogos.id ".$post_order_by."";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'author_list')
 	{
 		$jsonObj= array();
		
		$author_order=API_AUTHOR_ORDER_BY;
		$query="SELECT * FROM Autores_jogo ORDER BY Autores_jogo.".$author_order."";
		$sql = mysqli_query($mysqli,$query)or die(mysql_error());

		while($data = mysqli_fetch_assoc($sql))
		{
			$row['author_id'] = $data['author_id'];
			$row['author_name'] = $data['author_name'];
			$row['author_image'] = $data['author_image'];
			$row['author_description'] = $data['author_description'];
 			  
			array_push($jsonObj,$row);
		}

		$set['Bygames'] = $jsonObj;
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
 	}
 	else if($_GET['method_name'] == 'author_id')
	{
		$post_order_by=API_AUTHOR_POST_ORDER_BY;

		$author_id=isset($_GET['author_id']) ? $_GET['author_id'] : 0;	

		$jsonObj= array();	
	
	  $query="SELECT * FROM Jogos
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id  
		where Jogos.aid='".$author_id."' ORDER BY Jogos.id ".$post_order_by."";
	

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}	
	else if($_GET['method_name'] == 'latest')
	{
		$limit=API_LATEST_LIMIT;

		$jsonObj= array();	
 
		$query="SELECT * FROM Jogos
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
		ORDER BY Jogos.id DESC LIMIT $limit";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'allbook')
	{
		//$limit=$_GET['latest'];	 

		$limit=API_LATEST_LIMIT;

		$jsonObj= array();	
 
		$query="SELECT * FROM Jogos
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
		ORDER BY Jogos.id";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'search_text')
	{
    $search_text=isset($_GET['search_text']) ? $_GET['search_text'] : '';	
		$jsonObj= array();	
 
		$query="SELECT * FROM Jogos
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id 
		WHERE  Jogos.book_title LIKE '%".$search_text."%'
		ORDER BY Jogos.book_title";

		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}	
	else if($_GET['method_name'] == 'book_id')
	{
		$book_id=isset($_GET['book_id']) ? $_GET['book_id'] : 0;	 
				 
		$jsonObj= array();	

		$query="SELECT * FROM Jogos 
		LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
		LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
		WHERE id='".$book_id."'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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
      $qry2="SELECT * FROM Jogos 
			LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
			LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id   
			WHERE id!='".$book_id."' AND cat_id='".$data['cat_id']."'";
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
		  $qry3="SELECT * FROM Comentarios_jogo where book_id='".$book_id."' ORDER BY id";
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
	 			
 		      	$row3['dt_rate'] = date('d M Y',strtotime($row_comments['dt_rate']));
 		      	$row['user_comments'][]= $row3;
		      }
      }
      else
      {	
      	$row['user_comments']=array();
      }
			array_push($jsonObj,$row);
		}

		$view_qry=mysqli_query($mysqli,"UPDATE Jogos SET book_views = book_views + 1 WHERE id = '".$_GET['book_id']."'");

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();	
	}
	else if($_GET['method_name'] == 'get_all_comments')
	{
		$book_id=isset($_GET['books_id']) ? $_GET['books_id'] : 0;

	  $query="SELECT * FROM Comentarios_jogo where book_id='".$book_id."'";
		$sql = mysqli_query($mysqli,$query)or die(mysql_error());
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
			
			$date = $data['dt_rate'];
      $row['dt_rate'] = date('d-M-Y', strtotime($date));   
			$row['comment_on'] = $data['comment_on'];
			array_push($jsonObj,$row);
		}

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name'] == 'continue_reading')
	{
	    if(isset($_GET['con_user_id']) && isset($_GET['con_book_id']))
	    {
	        
	        $book_id = $_GET['con_book_id'];
          $user_id = $_GET['con_user_id'];
            
          $jsonObj= array();
            
          $qry3="SELECT * FROM vizualização_jogo where user_id='".$_GET['con_user_id']."'";
		      $result3=mysqli_query($mysqli,$qry3); 

		      if($result3->num_rows > 0)
		      {
            $sql = "UPDATE vizualização_jogo SET book_id=$book_id WHERE user_id=$user_id";
          }
          else
          {
            $sql = "INSERT INTO vizualização_jogo (user_id,book_id) VALUES ('$user_id', '$book_id')";
          }

          if(mysqli_query($mysqli, $sql))
          {
              $set['Bygames'][]=array('msg' => "Leitura contínua salva com sucesso!",'success'=>'1');
    
          } else{
              $set['Bygames'][]=array('msg' => "Leitura contínua não salva!",'success'=>'0');
          }
         
          // array_push($jsonObj,$row);
          header( 'Content-Type: application/json; charset=utf-8' );
	        echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		      die(); 
	    }
	    else
	    {
	      $set['Bygames'][]=array('msg' => "con_user_id ou con_book_id está faltando.... !",'success'=>'0');
	      header( 'Content-Type: application/json; charset=utf-8');
    	  $json = json_encode($set);				
    		echo $json;
    		exit;
	    }
	}
	else if($_GET['method_name'] == 'con_reding_book')
	{

		$con_read_user_id=isset($_GET['con_read_user_id']) ? $_GET['con_read_user_id'] : 0;
	  $qry_books="SELECT COUNT(*) as num FROM vizualização_jogo WHERE user_id='".$con_read_user_id."'";
		$total_books = mysqli_fetch_array(mysqli_query($mysqli,$qry_books));
		$total_books = $total_books['num'];

		$qry_books2="SELECT * FROM vizualização_jogo WHERE user_id='".$con_read_user_id."'";
		$total_books2 = mysqli_fetch_array(mysqli_query($mysqli,$qry_books2));
		$book_id = $total_books2['book_id'];
		
		if($total_books > 0)
		{
			
		  // $query="SELECT * FROM vizualização_jogo where user_id='".$_GET['con_read_user_id']."'";
			$query="SELECT * FROM Jogos LEFT JOIN Categoría_jogo ON Jogos.cat_id= Categoría_jogo.cid
			LEFT JOIN Autores_jogo ON Jogos.aid= Autores_jogo.author_id WHERE id='".$book_id."'";

			$sql = mysqli_query($mysqli,$query)or die(mysql_error());
	    $jsonObj= array();
			while($data = mysqli_fetch_assoc($sql))
			{
	    	$row['user_id'] = $con_read_user_id;
				$row['id'] = $data['id'];
				$row['cat_id'] = $data['cat_id'];
				$row['aid'] = $data['aid'];
				$row['featured'] = $data['featured'];
				$row['book_title'] = $data['book_title'];
				$row['book_description'] = stripslashes($data['book_description']);
				$row['book_cover_img'] = $file_path . 'images/' .$data['book_cover_img'];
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

			$set['Bygames'] = $jsonObj;
			
			header( 'Content-Type: application/json; charset=utf-8' );
		    echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
			die();
		}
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
			  $set['Bygames'][]=array('MSG' => 'Este usuário foi excluído. Entre em contato com o administrador.','success'=>'1');
 		}
 		else
 		{
 			$set['Bygames'][]=array('MSG' => "Usuário não encontrado",'success'=>'0');
 		}

 		header( 'Content-Type: application/json; charset=utf-8' );
	  echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
		die();
	}
	else if($_GET['method_name']=="app_details")
	{
	    $jsonObj= array();	

		$query="SELECT * FROM tbl_settings WHERE id='1'";
		$sql = mysqli_query($mysqli,$query)or die(mysqli_error());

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

		$set['Bygames'] = $jsonObj;
		
		header( 'Content-Type: application/json; charset=utf-8' );
	   echo $val= str_replace('\\/', '/', json_encode($set,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
	    die();	
	}
	else 
	{
			$set['Bygames'][] = array('msg' => 'Acesso negado ou dados não encontrados', 'success' => '1');
        	header('Content-Type: application/json; charset=utf-8');
        	echo $val = str_replace('\\/', '/', json_encode($set, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        	die();
	}		
	 
	 
?>