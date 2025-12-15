<?php 
	include_once"layout/header.php";
	include_once"layout/navbar.php";
	include_once 'processing/dbcon.php';

?>

<!-- Section Slider Start -->

<!-- Slider Start -->
<section class="slider">
	<div class="container">
		<div class="row">
			<div class="col-md-8">
				<span class="h6 d-inline-block mb-4 subhead text-uppercase">Fitness Freak</span>
				<h1 class="text-uppercase text-white mb-5">Step up your <br> <span class="text-color">fitness Challanges</span><br>with us</h1>
				<a href="" target="_blank" class="btn btn-main ">Join Us<i class="ti-angle-right ml-3"></i></a>
			</div>
		</div>
	</div>
</section>
<!-- Section Slider End -->
<?php 
	$text = "Online groceries is one of the few channels to market that is growing, though its profitability is questionable. According to industry research group IGD the UK online grocery market will nearly double to 18 billion pounds in the five years to 2020.Online groceries is one of the few channels to market that is growing, though its profitability is questionable. According to industry research group IGD the UK online grocery market will nearly double to 18 billion pounds in the five years to 2020.";
	$domain_fragmented = explode(".", $text);
	echo count($domain_fragmented);
 ?>


<!-- Section About start -->
<section class="section about">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6">
				<img src="images/about/wpb.jpg" alt="" class="img-fluid rounded shadow w-100">
			</div>
			
			<div class="col-lg-6">
				<div class="pl-3 mt-5 mt-lg-0">
					<h2 class="mt-1 mb-3">We’ve skill in wide range of fitness and Other <span class="text-color">Body Health </span>facility. </h2>

					<p class="mb-4">it's important to first identify what you want to achieve, whether it's a personal or professional goal. Once you have a clear goal in mind, break it down into smaller, manageable steps that you can take towards achieving it. Then, commit to taking action every day towards those steps.</p>

					<a href="" class="btn btn-main">Learn More<i class="fa fa-angle-right ml-2"></i></a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Section About End -->

<!-- section Call To action start -->
<section class="section cta">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 col-md-12 col-sm-12">
				<div class="text-center">
					<span class="h6 letter-spacing text-white">Dscover your potential</span>
					<h2 class="text-lg mt-4 mb-5 text-white">
						Book your early seat to get <span class="text-color">summer 25% </span>dicsount
					</h2>

					<a href="" class="btn btn-main text-white">Join Today</a>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- section Call To action start -->

<!-- Section Services Start -->
<section class="section services ">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 text-center">
				<div class="section-title">
					<div class="divider mb-3"></div>
					<h2>Our Services</h2>
					<p>We offer more than 35 group exercis, aerobic classes each week.</p>
				</div>
			</div>
		</div>

		<div class="row no-gutters">
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-gym-alt-2 text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">WEIGHT LIFTING</h4>
					<p>weight lifting build muscle and improve overall fitness.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-cycling-alt text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">Cycling</h4>
					<p>Cycling is very good for health.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-gym-alt-3 text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">YOGA MEDIDATION</h4>
					<p>physical and mental benefits that can be gained from regular meditation practice.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-muscle text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">Building body</h4>
					<p>No pain no gain.</p>
				</div>
			</div>

			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-dumbbell text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">Fitness track</h4>
					<p>Fitness Track used to monitor and improve physical fitness and health outcomes.</p>
				</div>
			</div>
			 
			<div class="col-lg-4 col-md-6 col-sm-6">
				<div class="text-center  px-4 py-5 hover-style-1">
					<i class="icofont-gym text-lg text-color"></i>
					<h4 class="mt-3 mb-4 text-uppercase">cardio Fitness</h4>
					<p>Pre-gym cardio is very good for health.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Section Services End -->



<section class="section pricing bg-gray">
	<div class="container">
		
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
<?php 
	include_once"layout/footer.php";
?>