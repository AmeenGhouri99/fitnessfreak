<?php 
	include_once "dbcon.php";

	// add data with ajax
	if(isset($_POST['action']) AND $_POST['action']=='add'){

		$name=$_POST['name'];
		$email=$_POST['email'];
		$password=$_POST['password'];
		$special=$_POST['special'];
		$img=$_FILES['image'];
		$imgname=$img["name"];
	    $dir="../images/trainer/";
	    $img_target=$dir. basename($img["name"]);

		
		$select="SELECT * FROM trainer_detail where t_email='$email'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		if($row){
			$message=array(
			   	"msg" => "Email Is Already Taken!",
			   	"status" => "danger"
			);
				echo json_encode($message);
		}else{
		
			 if (move_uploaded_file($img["tmp_name"], $img_target)){
			$insertquery="INSERT INTO trainer_detail(t_name,t_email,t_password,image,speciality) VALUES('$name','$email','$password','$imgname','$special')";
				$result=mysqli_query($con,$insertquery);
				if($result){
					$insert="INSERT INTO user(name,email,password,type) VALUES('$name','$email','$password','trainer')";
					$res=mysqli_query($con,$insert);
					if($res){
						   	$message=array(
						  	   	"msg" => "Trainer Added Successfully",
						  	   	"status" => "success"
							);
						echo json_encode($message);
					}
				}
			}
			
		}
	}



	if(isset($_POST['action']) AND $_POST['action']=='addClass'){

		$title=$_POST['title'];
		$date=$_POST['dat'];
		$addby=$_POST['addby'];
		
		$vid=$_FILES['video'];
		$vidname=$vid["name"];
	    $dir="../videos/training/";
	    $vid_target=$dir. basename($vid["name"]);

		
		
	if (move_uploaded_file($vid["tmp_name"], $vid_target)){
		
			$insertquery="INSERT INTO class(title,video,date,added_by) VALUES('$title','$vidname','$date','$addby')";
				$result=mysqli_query($con,$insertquery);
				if($result){
				
						   	$message=array(
						  	   	"msg" => "Class Uploaded Successfully",
						  	   	"status" => "success"
							);
						echo json_encode($message);
					}else{
						echo "ERROR";
					}
 				
			
			
		 }
	}


	// show data with ajax table

	if(isset($_POST['action']) AND $_POST['action']=='showTrainer'){
        $selectQuery="SELECT * FROM trainer_detail";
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
		 $queryString="SELECT image FROM trainer_detail WHERE t_id='$id';";
        $result=mysqli_query($con,$queryString);
        $row=mysqli_fetch_assoc($result);
        $dimg=$row["image"];
        $path="../images/trainer/".$dimg;
        if(unlink($path)){
		
		$select="SELECT t_email  FROM trainer_detail JOIN user ON user.email=trainer_detail.t_email WHERE t_id='$id'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		$email=$row['t_email'];
			
			$del="DELETE FROM user WHERE email='$email'";
			$res=mysqli_query($con,$del);

			$delete="DELETE FROM trainer_detail WHERE t_id='$id'";
			$rel=mysqli_query($con,$delete);

		}

			


		
	}
?>