<?php 
        include("includes/connection.php");
	    include('includes/function.php');
	    include("language/app_language.php");

  		$user_type=trim($_GET['type']); //Google, Normal, Facebook
		$email=addslashes(trim($_GET['email']));
		$auth_id=addslashes(trim($_GET['auth_id']));
        $nameee = $_GET['name'];
	 
	 	if($user_type=='Google' || $user_type=='google')
	 	{
			// register with google

			$sql="SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND `user_type`='Google'";
			$res=mysqli_query($mysqli,$sql);
			$num_rows = mysqli_num_rows($res);
 			$row = mysqli_fetch_assoc($res);
		
    		if($num_rows == 0)
    		{
    			// data is not available
    			$data = array(
					'user_type'=>'Google',
					'name'  => $_GET['name'],				    
					'email'  =>  $_GET['email'],
					'password'  => $_GET['password'],
					'phone'  =>  $_GET['phone'],
                    'user_image'  =>  $_GET['user_image'],
					'auth_id'  =>  $_GET['auth_id'],
					'registered_on'  =>  strtotime(date('d-m-Y h:i:s A')), 
					'status'  =>  '1'
				);		
	 			 
				$qry = Insert('tbl_users',$data);

				$user_id=mysqli_insert_id($mysqli);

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

			

				$set['EBOOK_APP'][]=array('user_id' => strval($user_id),'name'=>$_GET['name'],'email'=>$_GET['email'],'user_image' => $_GET['user_image'] ,'success'=>'1', 'MSG' =>'Register successflly...!', 'auth_id' => $auth_id);
    		}
    		else
    		{
    			$data = array(
		            'auth_id'  =>  $auth_id,
		        ); 
   
		        $update=Update('tbl_users', $data, "WHERE id = '".$row['id']."'");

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


				if($row['status']==0)
				{
					$set['EBOOK_APP'][]=array('MSG' =>"account_deactive",'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => "Login successflly...!", 'auth_id' => $auth_id, 'success'=>'1');
				}
    		}
		}
		else if($user_type=='Facebook' || $user_type=='facebook')
		{
			        
			// register with google

			$sql="SELECT * FROM tbl_users WHERE (`email` = '$email' OR `auth_id`='$auth_id') AND `user_type`='Facebook'";
			$res=mysqli_query($mysqli,$sql);
			$num_rows = mysqli_num_rows($res);
 			$row = mysqli_fetch_assoc($res);
		
    		if($num_rows == 0)
    		{
    			// data is not available
    			$data = array(
					'user_type'=>'Facebook',
					'name'  => $_GET['name'],				    
					'email'  =>  $_GET['email'],
					'password'  => $_GET['password'],
					'phone'  =>  $_GET['phone'],
					'user_image'  =>  $_GET['user_image'],
					'auth_id'  =>  $_GET['auth_id'],
					'registered_on'  =>  strtotime(date('d-m-Y h:i:s A')), 
					'status'  =>  '1'
				);		
	 			 
				$qry = Insert('tbl_users',$data);

				$user_id=mysqli_insert_id($mysqli);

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

			

				$set['EBOOK_APP'][]=array('user_id' => strval($user_id),'name'=>$_GET['name'],'email'=>$_GET['email'], 'user_image' => $_GET['user_image'] ,'success'=>'1', 'MSG' =>'Register successflly...!', 'auth_id' => $auth_id);
    	    }
    	    else
    	    {
    			$data = array(
		            'auth_id'  =>  $auth_id,
		        ); 
   
		        $update=Update('tbl_users', $data, "WHERE id = '".$row['id']."'");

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


				if($row['status']==0)
				{
					$set['EBOOK_APP'][]=array('MSG' =>"account_deactive",'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => "Login successflly...!", 'auth_id' => $auth_id, 'success'=>'1');
				}
    	    }
        }
        else if($user_type=='Apple' || $user_type=='apple')
		{
			        
			// register with google

			$sql="SELECT * FROM tbl_users WHERE `auth_id`='$auth_id' AND `user_type`='Apple'";
			$res=mysqli_query($mysqli,$sql);
			$num_rows = mysqli_num_rows($res);
 			$row = mysqli_fetch_assoc($res);

    		if($num_rows == 0)
    		{
    			// data is not available
    			$data = array(
					'user_type'=>'Apple',
					'name'  => $_GET['name'],				    
					'email'  =>  $_GET['email'],
					'password'  => $_GET['password'],
					'phone'  =>  $_GET['phone'],
					'auth_id'  =>  $_GET['auth_id'],
					'registered_on'  =>  strtotime(date('d-m-Y h:i:s A')), 
					'status'  =>  '1'
				);		
	 			 
				$qry = Insert('tbl_users',$data);

				$user_id=mysqli_insert_id($mysqli);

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

			

				$set['EBOOK_APP'][]=array('user_id' => strval($user_id),'name'=>$_GET['name'],'email'=>$_GET['email'], 'success'=>'1', 'MSG' =>'Register successflly...!', 'auth_id' => $auth_id);
    	    }
    	    else
    	    {
    	    	// echo $nameee;
    	    	// echo $email;
    	    	if (empty($nameee) && empty($email)) 
    	    	{
    	    		$data = array(
		            'auth_id'  =>  $auth_id
		           
		        ); 
    	    	}
    	    	else if (empty($nameee)) 
    	    	{
    	    		$data = array(
		            'auth_id'  =>  $auth_id,
		            'email' => $email
		            ); 

    	    	}
    	    	elseif (empty($email)) 
    	    	{
    	    		$data = array(
		            'auth_id'  =>  $auth_id,
		            'name' => $nameee
		            ); 
    	    	}
    	    	else
    	    	{
	    			$data = array(
			            'auth_id'  =>  $auth_id,
			            'name' => $nameee,
			            'email' => $email
			        ); 
				}
		        $update=Update('tbl_users', $data, "WHERE id = '".$row['id']."'");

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


				if($row['status']==0)
				{
					$set['EBOOK_APP'][]=array('MSG' =>$app_lang['account_deactive'],'success'=>'0');
				}
				else if($row['is_deleted']==1)
				{
		            // $set['EBOOK_APP'][]=array('msg'  => $app_lang['user_deleted'],'success'=>'0');
					$set['EBOOK_APP'][]=array('user_id' => $row['id'],'name'=>$row['name'],'email'=>$row['email'],'MSG' =>$app_lang['user_deleted'],'auth_id' => $auth_id,'success'=>'0');
				}	
				else
				{

		            $sql="SELECT * FROM tbl_users WHERE (`auth_id`='$auth_id') AND `user_type`='Apple'";
					$res=mysqli_query($mysqli,$sql);
					$num_rows = mysqli_num_rows($res);
		 			$row = mysqli_fetch_assoc($res);

					$set['EBOOK_APP'][]=array('user_id' => $row['id'], 'name'=>$row['name'], 'email'=>$row['email'], 'MSG' => $app_lang['login_success'], 'auth_id' => $auth_id, 'success'=>'1');
				}
    	    }
        }
		else
		{
			$qry = "SELECT * FROM tbl_users WHERE email = '".$_GET['email']."'"; 
			$result = mysqli_query($mysqli,$qry);
			$row = mysqli_fetch_assoc($result);
				
			if (!filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) 
			{
					$set['EBOOK_APP'][]=array('msg' => "Invalid email format!",'success'=>'0');
			}
			else if($row['email']!="")
			{
					$set['EBOOK_APP'][]=array('msg' => "Email address already used!",'success'=>'0');
			}
			else
			{ 
		 			$data = array(
		 					'user_type'=>'Normal',											 
						    'name'  => $_GET['name'],				    
							'email'  =>  $_GET['email'],
							'password'  =>  $_GET['password'],
							'phone'  =>  $_GET['phone'],
							'registered_on'  =>  strtotime(date('d-m-Y h:i:s A')),
							'status'  =>  '1'
							);		

					$qry = Insert('tbl_users',$data);	
					$user_id=mysqli_insert_id($mysqli);
							 
					$set['EBOOK_APP'][]=array('msg' => "Register successflly...!",'success'=>'1','user_id' => strval($user_id));		
			}
		}

		header( 'Content-Type: application/json; charset=utf-8');
		$json = json_encode($set);				
		echo $json;
		exit;
	 
?>