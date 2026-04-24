  <?php 
    include("includes/connection.php");
	include('includes/function.php');
	include('language/language.php'); 

		$qry = "SELECT * FROM tbl_users WHERE email = '".$_POST['email']."'"; 
		$result = mysqli_query($mysqli,$qry);
		$row = mysqli_fetch_assoc($result);
						
 	 
//  	 	if (!filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) 
// 		{
// 			$set['EBOOK_APP'][]=array('msg' => "Invalid email format!",'success'=>'0');

// 			header( 'Content-Type: application/json; charset=utf-8' );
// 			$json = json_encode($set);
// 			echo $json;
// 			 exit;
// 		}
		 if($row['email']==$_POST['email'] AND $row['id']!=$_POST['user_id'])
		{
			$set['EBOOK_APP'][]=array('msg' => "Email address already used!",'success'=>'0');

			header( 'Content-Type: application/json; charset=utf-8' );
			$json = json_encode($set);
			echo $json;
			exit;
		}
 	 	else if($_POST['password']!="")
		{  
		 if($_FILES['user_image']['name']!="")
		 {	
		     if($row['user_image']!="")
			{
				unlink('images/thumbs/'.$row['user_image']);
				unlink('images/'.$row['user_image']);
			}

			$file_name= str_replace(" ","-",$_FILES['user_image']['name']);

			$user_image=rand(0,99999)."_".$file_name;

			//Main Image
			$tpath1='images/'.$user_image; 			 
			$pic1=compress_image($_FILES["user_image"]["tmp_name"], $tpath1, 80);

			//Thumb Image 
			$thumbpath='images/thumbs/'.$user_image;		
			$thumb_pic1=create_thumb_image($tpath1,$thumbpath,'250','150'); 
			
			$data = array(
			'name'  =>  $_POST['name'],
			'user_image' => $user_image,
			'email'  =>  $_POST['email'],
			'password'  =>  $_POST['password'],
			'phone'  =>  $_POST['phone'] 
			);
		 }
		 else
		 {
		     $data = array(
			'name'  =>  $_POST['name'],
			'email'  =>  $_POST['email'],
			'password'  =>  $_POST['password'],
			'phone'  =>  $_POST['phone'] 
			);
		 }
		}
		else
		{
		 if($_FILES['user_image']['name']!="")
		 {	
		     if($row['user_image']!="")
			{
				unlink('images/thumbs/'.$row['user_image']);
				unlink('images/'.$row['user_image']);
			}

			$file_name= str_replace(" ","-",$_FILES['user_image']['name']);

			$user_image=rand(0,99999)."_".$file_name;

			//Main Image
			$tpath1='images/'.$user_image; 			 
			$pic1=compress_image($_FILES["user_image"]["tmp_name"], $tpath1, 80);

			//Thumb Image 
			$thumbpath='images/thumbs/'.$user_image;		
			$thumb_pic1=create_thumb_image($tpath1,$thumbpath,'250','150'); 
			
			$data = array(
			'name'  =>  $_POST['name'],
			'user_image' => $user_image,
			'email'  =>  $_POST['email'],			 
			'phone'  =>  $_POST['phone'] 
			);
		 }
		 else
		 {
		     $data = array(
			'name'  =>  $_POST['name'],
			'email'  =>  $_POST['email'],			 
			'phone'  =>  $_POST['phone'] 
			);
		 }
			
		}
					
	$user_edit=Update('tbl_users', $data, "WHERE id = ".$_POST['user_id']."");
	// 	print_r($data);
	// 	echo $user_edit;
 		 
  	if($user_edit > 0)
  	{
  	    $set['EBOOK_APP'][]=array('msg'=>'Updated','success'=>'1');	
  	}
  	// else
  	//{
  	//     echo "no";
  	// }		 
		 
		 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	exit;
	 
?>