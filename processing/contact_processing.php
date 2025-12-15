<?php 
session_start();
	include_once 'dbcon.php';

	if(isset($_POST['sendMess'])){
		$name=$_POST['name'];
		$contact=$_POST['contact'];
		$user_message=$_POST['user_message'];

		$insert="INSERT INTO contact_us (user_name,user_contact,user_message) VALUES ('$name','$contact','$user_message')";
		$query=mysqli_query($con,$insert);
		if($query){
			$_SESSION['success']="Message Send Successfully";
			header("location:../contact.php");
		}
	}
?>