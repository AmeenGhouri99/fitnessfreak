<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Fitness | login</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css'><link rel="stylesheet" href="./style.css">
  <link href="../images/logo3.png" rel="icon" width="200px" height="200px">

</head>
<body>


<div class="container" id="container">
	
	<div class="form-container sign-in-container">
		<form method="POST" action="../processing/signin_processing.php">
			<?php
			if (isset($_SESSION['errorMsg'])){

				echo $_SESSION['errorMsg'];
				unset($_SESSION['errorMsg']);
			}
			
			?>
			<?php
			if (isset($_SESSION['success'])){

				echo $_SESSION['success'];
				unset($_SESSION['success']);
			}
			
			?>
			<h1>Sign in</h1>
			
			<div class="social-container">
			<!-- <a href="../index.php" class="social"><i class="fab fa-linkedin-in"></i></a> -->
			</div>
			<span style="color:green; font-size:15;"> use your account info</span>
			<input type="email" name="email" required="" placeholder="Email" />
			<input type="password" name="password" required="" placeholder="Password"/>
			<select name="type" required="" id="slct">
				<option value="" selected="" disabled="">--Type--</option>
				<option value="admin">Admin</option>
				<option value="trainer">Trainer</option>
				<option value="user">User</option>
			</select>
			<input type="submit" name="signin" value="SIGN IN" class="btnn">
			
		</form>

	</div>
	
</div>

<footer>
	
</footer>
<!-- partial -->
  <script  src="./script.js"></script>

</body>
</html>

