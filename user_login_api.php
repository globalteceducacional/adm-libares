<?php 
        include("includes/connection.php");
	    include('includes/function.php');
	 	include("language/app_language.php"); 
	 	$file_path = getBaseUrl();	
		$email= $_GET['email'];
		$password = $_GET['password'];

		$auth_id = $_GET['auth_id'];

		$user_type = $_GET['type'];
  
  
  	    if($user_type=='normal' OR $user_type=='Normal')
  	    {

			// simple login
			$qry = "SELECT * FROM tbl_users WHERE email = '$email' AND (`user_type`='Normal' OR `user_type`='normal') AND `id` <> 0"; 
			$result = mysqli_query($mysqli,$qry);
			$num_rows = mysqli_num_rows($result);
			
			if($num_rows > 0)
			{
				$row = mysqli_fetch_assoc($result);

				if($row['status']==1)
				{
					if($row['is_deleted']==0)
					{
						if($row['password']==$password)
						{

							$user_id=$row['id'];

							$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
		                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

		                    if(mysqli_num_rows($res_activity_log) == 0){
		                        // insert active log

		                        $data_log = array(
		                            'user_id'  =>  $user_id,
		                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
		                        );

		                        $qry = Insert('tbl_active_log',$data_log);

		                    }
		                    else{
		                        // update active log
		                        $data_log = array(
		                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
		                        );

		                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
		                    }

		                    mysqli_free_result($res_activity_log);

							// $set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'],'user_image'=>$row['user_image'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => '', 'success'=>'1');

							if($row['user_image'] == NULL)
							{
							    $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path . 'images/add-image.png','email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['login_success'], 'auth_id' => '','success'=>'1');
							}
						  	else
						  	{
						  	    $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path.'images/'.$row['user_image'],'email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['login_success'], 'auth_id' => '','success'=>'1');
						  	}	
						}
						else
						{
							// invalid password
							$set['EBOOK_APP'][]=array('MSG' =>$app_lang['invalid_password'],'success'=>'0');
						}
					}
					else
					{
						// account is deleted
					    // $set['EBOOK_APP'][]=array('MSG' =>$app_lang['user_deleted'],'success'=>'0');
					    if($row['user_image'] == NULL)
						{
						    $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path . 'images/add-image.png','email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['user_deleted'], 'auth_id' => '','success'=>'0');
						}
					  	else
					  	{
					  	    $set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path.'images/'.$row['user_image'],'email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['user_deleted'], 'auth_id' => '','success'=>'0');
					  	}
					}
				}
				else
				{
					// account is deactivated
					$set['EBOOK_APP'][]=array('MSG' =>$app_lang['account_deactive'],'success'=>'0');
				}

			}
			else
			{
				// email not found
				$set['EBOOK_APP'][]=array('MSG' =>$app_lang['email_not_found'],'success'=>'0');	
			}
		}
		else if($user_type=='google' OR $user_type=='Google')
		{

			// login with google

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Google' OR `user_type`='google')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{

 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['EBOOK_APP'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0){
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['EBOOK_APP'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}
		}
		else if($user_type=='facebook' OR $user_type=='Facebook')
		{
			
			// login with facebook

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Facebook' OR `user_type`='facebook')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{
 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['EBOOK_APP'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0)
                    {
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['EBOOK_APP'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}

		}
		else if($user_type=='apple' OR $user_type=='Apple')
		{
			
			// login with Apple

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Apple' OR `user_type`='apple')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{
 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['EBOOK_APP'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0){
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array
					(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['EBOOK_APP'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}

		}
		else
		{
			$set['EBOOK_APP'][]=array('success'=>'0', 'MSG' =>$app_lang['invalid_user_type']);
		} 
		
	 if($user_type=='normal' OR $user_type=='Normal')
  	    {

			// simple login
			$qry = "SELECT * FROM tbl_users WHERE email = '$email' AND (`user_type`='Normal' OR `user_type`='normal') AND `id` <> 0"; 
			$result = mysqli_query($mysqli,$qry);
			$num_rows = mysqli_num_rows($result);
			
			if($num_rows > 0)
			{
				$row = mysqli_fetch_assoc($result);

				if($row['status']==1)
				{
					if($row['is_deleted']==0)
					{
						if($row['password']==$password)
						{

							$user_id=$row['id'];

							$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
		                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

		                    if(mysqli_num_rows($res_activity_log) == 0){
		                        // insert active log

		                        $data_log = array(
		                            'user_id'  =>  $user_id,
		                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
		                        );

		                        $qry = Insert('tbl_active_log',$data_log);

		                    }
		                    else{
		                        // update active log
		                        $data_log = array(
		                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
		                        );

		                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
		                    }

		                    mysqli_free_result($res_activity_log);

							// $set['Galileu'][]=array('user_id' => $row['id'], 'name'=>$row['name'],'user_image'=>$row['user_image'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => '', 'success'=>'1');

							if($row['user_image'] == NULL)
							{
							    $set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path . 'images/add-image.png','email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['login_success'], 'auth_id' => '','success'=>'1');
							}
						  	else
						  	{
						  	    $set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path.'images/'.$row['user_image'],'email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['login_success'], 'auth_id' => '','success'=>'1');
						  	}	
						}
						else
						{
							// invalid password
							$set['Galileu'][]=array('MSG' =>$app_lang['invalid_password'],'success'=>'0');
						}
					}
					else
					{
						// account is deleted
					    // $set['Galileu'][]=array('MSG' =>$app_lang['user_deleted'],'success'=>'0');
					    if($row['user_image'] == NULL)
						{
						    $set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path . 'images/add-image.png','email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['user_deleted'], 'auth_id' => '','success'=>'0');
						}
					  	else
					  	{
					  	    $set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'user_image'=>$file_path.'images/'.$row['user_image'],'email'=>$row['email'],'phone'=>$row['phone'],'MSG' => $app_lang['user_deleted'], 'auth_id' => '','success'=>'0');
					  	}
					}
				}
				else
				{
					// account is deactivated
					$set['Galileu'][]=array('MSG' =>$app_lang['account_deactive'],'success'=>'0');
				}

			}
			else
			{
				// email not found
				$set['Galileu'][]=array('MSG' =>$app_lang['email_not_found'],'success'=>'0');	
			}
		}
		else if($user_type=='google' OR $user_type=='Google')
		{

			// login with google

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Google' OR `user_type`='google')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{

 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['Galileu'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['Galileu'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0){
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['Galileu'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['Galileu'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}
		}
		else if($user_type=='facebook' OR $user_type=='Facebook')
		{
			
			// login with facebook

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Facebook' OR `user_type`='facebook')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{
 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['Galileu'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['Galileu'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0)
                    {
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['Galileu'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['Galileu'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}

		}
		else if($user_type=='apple' OR $user_type=='Apple')
		{
			
			// login with Apple

			$sql = "SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND (`user_type`='Apple' OR `user_type`='apple')";

			$res=mysqli_query($mysqli, $sql);

 			if(mysqli_num_rows($res) > 0)
 			{
 				$row = mysqli_fetch_assoc($res);

 				if($row['status']==0)
 				{
					$set['Galileu'][]=array('MSG' => $app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['Galileu'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['Galileu'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{
					$user_id=$row['id'];

					$sql_activity_log="SELECT * FROM tbl_active_log WHERE `user_id`='$user_id'";
                    $res_activity_log=mysqli_query($mysqli, $sql_activity_log);

                    if(mysqli_num_rows($res_activity_log) == 0){
                        // insert active log

                        $data_log = array(
                            'user_id'  =>  $user_id,
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $qry = Insert('tbl_active_log',$data_log);

                    }
                    else
                    {
                        // update active log
                        $data_log = array(
                            'date_time'  =>  strtotime(date('d-m-Y h:i:s A'))
                        );

                        $update=Update('tbl_active_log', $data_log, "WHERE user_id = '$user_id'");  
                    }

                    mysqli_free_result($res_activity_log);

					$set['Galileu'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');

					$data = array
					(
			            'auth_id'  =>  $auth_id
			        );  

			        $updatePlayerID=Update('tbl_users', $data, "WHERE `id` = '".$row['id']."'");
				}

 			}
 			else
 			{
 				$set['Galileu'][]=array('MSG' => $app_lang['email_not_found'],'success'=>'0');
 			}

		}
		else
		{
			$set['Galileu'][]=array('success'=>'0', 'MSG' =>$app_lang['invalid_user_type']);
		} 

	header( 'Content-Type: application/json; charset=utf-8' );
	$json = json_encode($set);
	echo $json;
	exit;
	 
?>