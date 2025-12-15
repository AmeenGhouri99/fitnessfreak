<?php 
	include_once "dbcon.php";

	// add data with ajax
	if(isset($_POST['action']) AND $_POST['action']=='add'){

		$trainer=$_POST['trainer'];
		$member=$_POST['member'];
		
		
		
		$select="SELECT * FROM assigntrainer where trainer_id='$trainer' AND member_id='$member'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		if($row){
			$message=array(
			   	"msg" => "Member Is Already Assigned!",
			   	"status" => "danger"
			);
				echo json_encode($message);
		}else{
		
			
			$insert="INSERT INTO assigntrainer(trainer_id,member_id) VALUES('$trainer','$member')";
			$res=mysqli_query($con,$insert);
			if($res){
			   	$message=array(
			  	   	"msg" => "Assigned Successfully",
			  	   	"status" => "success"
				);
				echo json_encode($message);
			}
				
			
		}
	}

	if(isset($_POST['action']) AND $_POST['action']=='showdata'){
        $selectQuery="SELECT * FROM assigntrainer
         JOIN trainer_detail ON trainer_detail.t_id=assigntrainer.trainer_id
         JOIN cpackages ON cpackages.cpack_id=assigntrainer.member_id";
               $results=mysqli_query($con,$selectQuery);
               $depData=array();
               while($row=mysqli_fetch_assoc($results)){
                   $depData[]=$row;
              }


              $xyz['data']=$depData;   
               echo json_encode($xyz);
    
    }

	if(isset($_POST['action']) AND $_POST['action']=='showTrainer'){
        $selectQuery="SELECT * FROM trainer_detail";
               $results=mysqli_query($con,$selectQuery);
               $sessionData=array();
               while($row=mysqli_fetch_assoc($results)){
                   $sessionData[]=$row;
              }
               
               echo json_encode($sessionData);
    
    }

    if(isset($_POST['action']) AND $_POST['action']=='showMember'){
        $selectQuery="SELECT * FROM cpackages";
               $results=mysqli_query($con,$selectQuery);
               $sessionData=array();
               while($row=mysqli_fetch_assoc($results)){
                   $sessionData[]=$row;
              }
               
               echo json_encode($sessionData);
    
    }
	// show data with ajax table


    	
	// Delete data with ajax

	if(isset($_POST['action']) AND $_POST['action']=='deleteData'){
		$id=$_POST['id'];
		
				
			$del="DELETE FROM plan_detail WHERE plan_id='$id'";
			$res=mysqli_query($con,$del);

			

			


		
	}
?>