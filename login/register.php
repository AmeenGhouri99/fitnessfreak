<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Fitness | Signup</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css'><link rel="stylesheet" href="./style.css">
  <link href="../images/logo3.png" rel="icon" width="200px" height="200px">

</head>
<body>


<div class="container" id="container">
	
	<div class="form-container  sign-up-container">
		<form method="post" action="../processing/register_processing.php">
			<h1>Create Account</h1>
			<div class="social-container">
				
				<!-- <a href="../index.php" class="social"><i class="fab fa-linkedin-in"></i></a> -->
			</div>
			
			<?php
			if(isset($_SESSION['errormessage'])){
			echo $_SESSION['errormessage'];
			unset($_SESSION['errormessage']);
			}
			
			?>
			
			<span>or use your email for registration</span>
			<input type="text" placeholder="Name" required="" name="name" />
			<input type="email" placeholder="Email" required="" name="email" />
			<input type="password" placeholder="Password" required="" name="password" />
			<input type="password" placeholder="Confirm Password" required="" name="cpassword" />
		    
			<!-- <input type="radio" name="type" value="admin"/>admin
			<input type="radio" name="type" value="trainer"/>trainer
			<input type="radio" name="type" value="user"/>user -->
			
			<input type="submit" name="signup" value="SIGN UP" class="btnn">

			<p>Not a Account <a href="signin.php" class=""><span style="color:green;font-size:18px;">Login</span></a> Here</p>
		</form>
	</div>
	
</div>

<footer>
	
</footer>
<!-- partial -->
  <script  src="./script.js"></script>

</body>
</html>

