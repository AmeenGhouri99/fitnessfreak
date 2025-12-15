<?php 
	include_once "dbcon.php";
    session_start();

	// show data with ajax table
    if(isset($_POST['action']) AND $_POST['action']=='showUser'){
        $selectQuery="SELECT * FROM cpackages";
        $results=mysqli_query($con,$selectQuery);
        $depData=array();
            while($row=mysqli_fetch_assoc($results)){
                $depData[]=$row;
        	}

			$xyz['data']=$depData;   
               echo json_encode($xyz);
    }

     if(isset($_POST['action']) AND $_POST['action']=='showTeam'){
        $email=$_SESSION['email'];
        $select="SELECT t_id FROM trainer_detail WHERE t_email='$email'";
        $result=mysqli_query($con,$select);
        $ro=mysqli_fetch_assoc($result);
        $id=$ro['t_id'];


            $selectQuery="SELECT * FROM assigntrainer 
             JOIN cpackages ON assigntrainer.member_id=cpackages.cpack_id WHERE trainer_id='$id'";
        $results=mysqli_query($con,$selectQuery);
        $depData=array();
            while($row=mysqli_fetch_assoc($results)){
                $depData[]=$row;
            }

            $xyz['data']=$depData;   
               echo json_encode($xyz);
    }

     if(isset($_POST['action']) AND $_POST['action']=='updateStatus'){
        $id=$_POST['uid'];
        $sname=$_POST['status'];
    
        $updateQuery="UPDATE cpackages SET status='$sname'
         WHERE cpack_id = '$id'";
        
        $result=mysqli_query($con,$updateQuery);
    
        
    }
?>