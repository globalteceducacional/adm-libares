<?php include("includes/connection.php");
 
	include('includes/function.php');
	
	$file_path = getBaseUrl();
	
 
	$qry = "SELECT * FROM tbl_users WHERE id = '".$_GET['id']."'"; 
	$result = mysqli_query($mysqli,$qry);
	 
	$row = mysqli_fetch_assoc($result);
	
//	echo $row['user_image'];
	if($row['user_image'] == NULL)
	{
	     $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path . 'images/add-image.png','email'=>$row['email'],'phone'=>$row['phone'],'success'=>'1');
	}
  	else
  	{
  		if($row['user_type'] == 'Google' || $row['user_type'] == 'Facebook')
  		{
           $user_image = $row['user_image'];
  		}
  		else
  		{
  			$user_image = $file_path.'images/'.$row['user_image'];
  		}



  	     $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$user_image,'email'=>$row['email'],'phone'=>$row['phone'],'success'=>'1');
  	}			 
   
			  
		 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	 exit;
	 
?>