<?php 
	include_once"layout/header.php";
	include_once"layout/navbar.php";
	include_once 'processing/dbcon.php';

?>
<section class="page-title bg-2">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
          <ul class="list-inline mb-0">
            <li class="list-inline-item"><a href="index.php" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
            <li class="list-inline-item"><span class="text-white">|</span></li>
            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">Packages</a></li>
          </ul>
           <h1 class="text-lg text-white mt-2">Packages </h1>
      </div>
    </div>
  </div>
</section>

<!-- Section pricing start -->
<section class="section pricing bg-gray">
	<div class="container">
		
			<?php 
				session_start();
				if(isset($_SESSION['success'])){
					echo '<div class="alert alert-success alert-dismissible">';
					echo $_SESSION['success'];
					echo '</div>';
					unset($_SESSION['success']);
				}
				if(isset($_SESSION['danger'])){
					echo '<div class="alert alert-danger alert-dismissible">';
					echo $_SESSION['danger'];
					echo '</div>';
					unset($_SESSION['danger']);
				}

			 ?>
		
		<div class="row justify-content-center">
			<div class="col-lg-8 text-center">
				<div class="section-title">
					<div class="divider mb-3"></div>
					<h2>Package Pricing</h2>
				</div>
			</div>
		</div>
		<div class="row justify-content-center">
			<?php 
				 $selectQuery="SELECT * FROM plan_detail";
               $results=mysqli_query($con,$selectQuery);
               
               while($row=mysqli_fetch_assoc($results)){
			 ?>
			<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
				<div class="card rounded-0 px-4 py-5 bg-4" style="height: 600px;">
					<div class="position-relative">
						<h4 class="card-title text-capitalize font-weight-normal font-secondary text-white "><?php echo $row['plan_name']; ?></h4>
						<h3 class="text-lg text-white font-secondary position-relative mt-2"><sup class="text-sm position-absolute">PKR</sup>&nbsp;<?php echo $row['plan_amount']; ?> </h3>
						<p class="text-white"><?php echo $row['duration']; ?></p>

	 					<div class="card-body mt-2">
							<ul class="list-unstyled lh-35 mb-4"  style="height: 200px;">
								<?php 
									$ben=$row['benifits'];
								$benifit = explode(".", $ben);
								$len=count($benifit);
								for($i=0;$i<$len;$i++){


								 ?>
								 <li class="text-white"><?php echo $benifit[$i]; ?></li>
								<?php } ?>
							</ul>
							<a href="buyPackage.php?pname=<?php echo $row['plan_name']; ?>&price=<?php echo $row['plan_amount']; ?>" class="btn btn-solid-border text-white">Buy Now</a>
						</div>
					</div>
				</div>
			</div>
		<?php } ?>
		</div>
	</div>
</section>
<!-- Section pricing End -->

<?php 
	include_once"layout/footer.php";
?>
