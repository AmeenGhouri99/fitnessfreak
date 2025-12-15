<?php 
session_start();
	include_once 'dbcon.php';

	if(isset($_POST['sendMess'])){
		$name=$_POST['name'];
		$contact=$_POST['contact'];
		$email=$_POST['email'];
		$pack=$_POST['pack'];
		$pass=$_POST['pass'];

		$select="SELECT * FROM cpackages where email='$email'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		if($row){
				$_SESSION['danger']="Error! This Email is Already Exists. Please type another one.";
			header("location:../packages.php");
		}else{

		$insert="INSERT INTO cpackages (cpack_name,customer_name,email,password,contact,status) VALUES ('$pack','$name','$email','$pass','$contact','unactive')";
		$query=mysqli_query($con,$insert);
		if($query){
			$insertt="INSERT INTO user (name,email,password,type) VALUES ('$name','$email','$pass','user')";
				$queryy=mysqli_query($con,$insertt);
				if($queryy){

			$_SESSION['success']="Success! Your ".$pack." Package is booked successfully. Please remember your email & password and signin. Our team will contact you soon for further process!";
			header("location:../packages.php");
		  }
		}
	}
	}
?>