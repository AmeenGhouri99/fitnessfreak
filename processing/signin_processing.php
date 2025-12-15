<?php
	include_once 'dbcon.php';
	
	session_start();
	if (isset($_POST['signin'])){
		$email=	$_POST['email'];
		$password=	$_POST['password'];
		$type=	$_POST['type'];
		
		$selectQuery="SELECT * FROM user WHERE email='$email' AND password='$password' AND type='$type'";
		$result=mysqli_query($con,$selectQuery);
		$row=mysqli_fetch_assoc($result);

		if($row){
			if($type=='admin'){
				$_SESSION['AdminLoggedIn']=True;
				$_SESSION['username']=$row['name'];
				$_SESSION['id']=$row['user_id'];

				$_SESSION['email']=$row['email'];
				$_SESSION['password']=$row['password'];
				
				$_SESSION['type']=$row['type'];

				header("location:../dashboard");
			}else if($type=="trainer"){
				$_SESSION['trainerLoggedIn']=True;
				$_SESSION['id']=$row['user_id'];
				$_SESSION['username']=$row['name'];
				$_SESSION['email']=$row['email'];
				$_SESSION['password']=$row['password'];
				$_SESSION['type']=$row['type'];
				
				
				
				header("location:../dashboard");
			}else if($type=="user"){
				$_SESSION['UserLoggedIn']=True;
				$_SESSION['username']=$row['name'];
				$_SESSION['id']=$row['user_id'];

				$_SESSION['email']=$row['email'];
				$_SESSION['password']=$row['password'];
				
				$_SESSION['type']=$row['type'];
				
				header("location:../index.php");
			}

		}else{
			$_SESSION['errorMsg']="Invalid Username OR Password";
			header("location:../login/signin.php");
		}
	}
?>


	