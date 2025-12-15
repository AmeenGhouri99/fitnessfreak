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
		            	<li class="list-inline-item"><a href="index.html" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
		            	<li class="list-inline-item"><span class="text-white">|</span></li>
		            	<li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">Fitness Programs</a></li>
		          	</ul>
		          	<h1 class="text-lg text-white mt-2">What We do</h1>
			    </div>
		    </div>
		</div>
	</section>
	<!-- Section About start -->
	<section class="section services">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-8 text-center">
					<div class="section-title">
						<div class="divider mb-3"></div>
						<h2>Our Programs</h2>
						<p class="mt-3">Fitness programs should be enjoyable and sustainable in the long term. The best program is one that an individual enjoys and is motivated to stick with over time, leading to lifelong habits of health and fitness!</p>
					</div>
				</div>
			</div>
			<div class="row">
				<?php 
				 $selectQuery="SELECT * FROM fprogram";
               $results=mysqli_query($con,$selectQuery);
               
               while($row=mysqli_fetch_assoc($results)){
			 ?>
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="media align-items-center mb-4">
					  	<img src="dashboard/images/fprogram/<?php echo $row['image']; ?>" class="mr-3 w-50" alt="...">
					  	<div class="media-body">					    	
					    	<h4 class="mb-2 text-uppercase"><?php echo $row['fprogram']; ?></h4>
					   		<p><?php echo $row['details']; ?></p>
					  	</div>
					</div>
				</div>
			<?php } ?>
							
			</div>
			
		</div>
	</section>
	<!-- Section About End -->

<?php include_once "layout/footer.php" ?>