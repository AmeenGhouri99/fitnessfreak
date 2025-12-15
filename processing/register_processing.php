<?php 
	include_once 'dbcon.php';
	session_start();
	if(isset($_POST['signup'])){
		$name=	$_POST['name'];
		$email=	$_POST['email'];
		$password=	$_POST['password'];

		$selectQuery="SELECT * FROM user WHERE email='$email'";
		$result=mysqli_query($con,$selectQuery);
		$row=mysqli_fetch_assoc($result);
		if($row){
			$_SESSION['errormessage']="Already Taken Try Another Once!";
			    header("Location:../login/register.php");
			
		}else{
			$insert="INSERT INTO user(name,email,password,type) VALUES('$name','$email','$password','user')";
			$results=mysqli_query($con,$insert);
			$_SESSION['success']="Account Created Successfully! Please Log in";
			    header("Location:../login/signin.php");
		}


	}


 ?>