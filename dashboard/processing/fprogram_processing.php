<?php 
	include_once "dbcon.php";

	// add data with ajax
	if(isset($_POST['action']) AND $_POST['action']=='add'){

		$prog=$_POST['prog'];
		$detail=$_POST['detail'];
		
		$img=$_FILES['image'];
		$imgname=$img["name"];
	    $dir="../images/fprogram/";
	    $img_target=$dir. basename($img["name"]);

		
		$select="SELECT * FROM fprogram where fprogram='$prog'";
		$query=mysqli_query($con,$select);
		$row=mysqli_fetch_assoc($query);
		if($row){
			$message=array(
			   	"msg" => "Program Is Already Taken!",
			   	"status" => "danger"
			);
				echo json_encode($message);
		}else{
		
			 if (move_uploaded_file($img["tmp_name"], $img_target)){
			$insertquery="INSERT INTO fprogram(fprogram,details,image) VALUES('$prog','$detail','$imgname')";
				$result=mysqli_query($con,$insertquery);
				$message=array(
			   	"msg" => "Program Is Added ",
			   	"status" => "success"
			);
				echo json_encode($message);
			}
			
		}
	}

	// show data with ajax table

	if(isset($_POST['action']) AND $_POST['action']=='showTrainer'){
        $selectQuery="SELECT * FROM fprogram";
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
		 $queryString="SELECT image FROM fprogram WHERE fp_id='$id';";
        $result=mysqli_query($con,$queryString);
        $row=mysqli_fetch_assoc($result);
        $dimg=$row["image"];
        $path="../images/fprogram/".$dimg;
        if(unlink($path)){
		
		
			$delete="DELETE FROM fprogram WHERE fp_id='$id'";
			$rel=mysqli_query($con,$delete);

		}

			


		
	}
?>