<?php 
	include_once "dbcon.php";

	// show data with ajax table
    if(isset($_POST['action']) AND $_POST['action']=='showContact'){
        $selectQuery="SELECT * FROM contact_us";
        $results=mysqli_query($con,$selectQuery);
        $depData=array();
            while($row=mysqli_fetch_assoc($results)){
                $depData[]=$row;
        	}

			$xyz['data']=$depData;   
               echo json_encode($xyz);
    }
?>