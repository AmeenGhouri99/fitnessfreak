<?php 
	session_start();
  if(isset($_SESSION['AdminLoggedIn']) AND $_SESSION['AdminLoggedIn']==true OR 
		isset($_SESSION['trainerLoggedIn']) AND $_SESSION['trainerLoggedIn']==true){
?>
<?php

	include_once "layout/header.php";
    include_once "layout/navbar.php";
    include_once "layout/sidebar.php";
    include_once "processing/dbcon.php";

    // Select Plans From DB
    $Pselect="SELECT * FROM plan_detail";
    $Pquery=mysqli_query($con,$Pselect);
    $Prow=mysqli_num_rows($Pquery);

    // Select Packages From DB
    // $select="SELECT * FROM plan_detail";
    // $query=mysqli_query($con,$select);
    // $row=mysqli_num_rows($Pquery);

    // Select Members From DB
    $Mselect="SELECT * FROM user WHERE type='user'";
    $Mquery=mysqli_query($con,$Mselect);
    $Mrow=mysqli_num_rows($Mquery);

    // Select Trainer From DB
    $Tselect="SELECT * FROM user WHERE type='trainer'";
    $Tquery=mysqli_query($con,$Tselect);
    $Trow=mysqli_num_rows($Tquery);
?>
	<div class="content-header">
	    <div class="container-fluid">
	        <div class="row mb-2">
	    	    <div class="col-sm-6">
	        	    <h1 class="m-0">Dashboard</h1>
	          	</div><!-- /.col -->
	          	<div class="col-sm-6">
	            	<ol class="breadcrumb float-sm-right">
		              	<li class="breadcrumb-item"><a href="#" class="text-success	">Home</a></li>
		              	<li class="breadcrumb-item active">Dashboard</li>
		            </ol>
	          	</div><!-- /.col -->
	        </div><!-- /.row -->
	    </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
 <!-- Small boxes (Stat box) -->
 <?php if(isset($_SESSION['AdminLoggedIn']) AND $_SESSION['AdminLoggedIn']==true){ ?>

        <div class="row">
	        <div class="col-lg-3 col-6">
	            <!-- small box -->
	            <div class="small-box bg-info">
	              	<div class="inner">
	                	<h3><?php echo $Prow ?></h3>

	                	<p>Total Plans</p>
	              	</div>
	              	<div class="icon">
	               		<i class="ion ion-bag"></i>
	              	</div>
	              	<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	            </div>
	        </div>
          		<!-- ./col -->
          	<div class="col-lg-3 col-6">
            	<!-- small box -->
	            <div class="small-box bg-success">
		            <div class="inner">
		           		<h3><?php  ?> 1</h3>

		                <p>Total Packages</p>
		            </div>
		            <div class="icon">
		                <i class="ion ion-stats-bars"></i>
		            </div>
		            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	            </div>
	        </div>
          		<!-- ./col -->
	        <div class="col-lg-3 col-6">
	            <!-- small box -->
	            <div class="small-box bg-warning">
	        	    <div class="inner">
	            		<h3><?php echo $Mrow; ?></h3>

	                	<p>Total Members</p>
	              	</div>
	              	<div class="icon">
	                	<i class="ion ion-person-add"></i>
	              	</div>
	              	<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	            </div>
	        </div>
	          <!-- ./col -->
	        <div class="col-lg-3 col-6">
	            <!-- small box -->
	            <div class="small-box bg-danger">
	        	    <div class="inner">
	                	<h3><?php echo $Trow ?></h3>

	                	<p>Total Trainer</p>
	              	</div>
	              	<div class="icon">
	                	<i class="ion ion-pie-graph"></i>
	              	</div>
	              	<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	            </div>
	        </div>
          	<!-- ./col -->
        </div>
        <!-- /.row -->
    <?php }elseif(isset($_SESSION['trainerLoggedIn']) AND $_SESSION['trainerLoggedIn']==true){
				
    	$email=$_SESSION['email'];
    	$team="SELECT * FROM assigntrainer WHERE trainer_id=(SELECT t_id FROM trainer_detail WHERE t_email='$email')";
    $uery=mysqli_query($con,$team);
    $r=mysqli_num_rows($uery);

     ?>

    	  <div class="row">
	        <div class="col-lg-3 col-6">
	            <!-- small box -->
	            <div class="small-box bg-info">
	              	<div class="inner">
	                	<h3><?php echo $r ?></h3>

	                	<p>Total Members</p>
	              	</div>
	              	<div class="icon">
	               		<i class="ion ion-person"></i>
	              	</div>
	              	<a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
	            </div>
	        </div>
          	
        </div>
    <?php } ?>

<?php 
    include_once "layout/footer.php";
}else{
	header("location: ../login/signin.php");
}

?>

