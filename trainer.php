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
            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">Team</a></li>
          </ul>
           <h1 class="text-lg text-white mt-2">Trainer</h1>
      </div>
    </div>
  </div>
</section>

<!-- Section pricing start -->
<section class="section bg-gray">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 text-center">
				<div class="section-title">
					<div class="divider mb-3"></div>
					<h2>Our Trainer</h2>
				</div>
			</div>
		</div>
	
		<div class="row">
			<?php 
				 $selectQuery="SELECT * FROM trainer_detail";
               $results=mysqli_query($con,$selectQuery);
               
               while($row=mysqli_fetch_assoc($results)){
			 ?>
			<div class="col-lg-6">
				<div class="card border-0 mb-1  bg-transparent rounded-0 mb-4">
				  <div class="row no-gutters ">
				    <div class="col-md-6">
				      <img src="dashboard/images/trainer/<?php echo $row['image']; ?>" alt="" style="height: 400px;" class="img-fluid w-100">
				    </div>
				    <div class="col-md-6">
				      <div class="card-body team-wrap pl-4">
				        <h3 class="card-title text-color"><?php echo $row['t_name']; ?></h3>
				        <h6 class="card-subtitle pb-4 letter-spacing"><?php echo $row['speciality']; ?></h6>
				        <p class="mb-5">The Goal is to make you strong & healthy.</p>
			        	
				      </div>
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
