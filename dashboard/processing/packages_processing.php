<?php 
	include_once "dbcon.php";

	// add data with ajax
	if(isset($_POST['action']) AND $_POST['action']=='add'){

		$pname=$_POST['pname'];
		$duration=$_POST['duration'];
		$benifits=$_POST['benifits'];
		$amount=$_POST['amount'];
		
		
		$select="SELECT * FROM plan_detail where plan_name='$pname'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		if($row){
			$message=array(
			   	"msg" => "Package Is Already Taken!",
			   	"status" => "danger"
			);
				echo json_encode($message);
		}else{
		
			
			$insert="INSERT INTO plan_detail(plan_name,duration,plan_amount,benifits) VALUES('$pname','$duration','$amount','$benifits')";
			$res=mysqli_query($con,$insert);
			if($res){
			   	$message=array(
			  	   	"msg" => "Package Added Successfully",
			  	   	"status" => "success"
				);
				echo json_encode($message);
			}
				
			
		}
	}

	// show data with ajax table

	if(isset($_POST['action']) AND $_POST['action']=='showPlan'){
        $selectQuery="SELECT * FROM plan_detail";
               $results=mysqli_query($con,$selectQuery);
               $depData=array();
               	while($row=mysqli_fetch_assoc($results)){
                   $depData[]=$row;
              	}


            $xyz['data']=$depData;   
               echo json_encode($xyz);
    
    }

    	
	// Delete data with ajax

	if(isset($_POST['action']) AND $_POST['action']=='deleteData'){
		$id=$_POST['id'];
		
				
			$del="DELETE FROM plan_detail WHERE plan_id='$id'";
			$res=mysqli_query($con,$del);

			

			


		
	}
?>