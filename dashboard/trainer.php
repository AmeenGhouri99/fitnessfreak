<?php 
	session_start();
  if(isset($_SESSION['AdminLoggedIn']) AND $_SESSION['AdminLoggedIn']==true){
?>
<?php
	include_once "layout/header.php";
    include_once "layout/navbar.php";
    include_once "layout/sidebar.php";
    include_once "processing/dbcon.php";
    
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-3 col-12 mt-2">
			<form id="form" enctype="multipart/form-data">
				<h2 class="bg-success text-center p-1 " style="border-radius: 10px 0px 50px;">Add Trainer</h2>

				<input type="hidden" name="action" id="action" value="add">
				<input type="hidden" name="id" id="id">

				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Name :</label>
						<input type="text" name="name" id="name" class="form-control" placeholder="Enter Trainer Name">
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Email :</label>
						<input type="email" name="email" id="email" class="form-control" placeholder="Enter Trainer Email">
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Password :</label>
						<input type="text" name="password" id="password" class="form-control" placeholder="Enter Trainer Password">
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Image:</label>
						<input type="file" name="image" id="image" class="form-control" placeholder="Enter Trainer Number">
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Speciality</label>
						<input type="text" name="special" id="special" class="form-control" placeholder="Enter Trainer Rate">
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">					
						<input type="submit" id="submit" class="form-control bg-success mt-3" value="Save">
					</div>
				</div>
			</form>
		</div>
		<div class="col-md-9 col-12 mt-2">
			
			<div class="table-responsive">				
				<table id="tbl" class="table bg-light table-hover table-striped">
			    	<thead>
			    		<tr>
			    			<th>Id</th>
			    			<th>Name</th>
			    			<th>Email</th>
			    			<th>Password</th>
			    			<th>Image</th>
			    			<th>Speciality</th>
			    			<th>Action</th>
			    		</tr>
			    	</thead>
			    	<tbody>
			    		
			    	</tbody>
		    	</table>
			</div>
		</div>
	</div>
</div>
<?php 
    include_once "layout/footer.php";
}else{
	header("location: ../login/index.php");
}

?>
<script type="text/javascript">
 	$(document).ready(function(){    		
 		// Add Data with Ajax
		$(document).on("submit","#form",function(event){
			event.preventDefault();
			var fdata=new FormData(this);

			$.ajax({
					url :'processing/trainer_processing.php',
 					method:'POST',
 					type: 'ajax',
 					data: fdata,
 					processData: false,
            		contentType: false,
            		cache:false,

 				success: function(eve){
 					var d=$.parseJSON(eve);
 					var msg=d.msg;
 					var stu=d.status;
 					if(stu=="danger"){
 						$.notify(msg,stu);
 					}else{
 						$.notify(msg,stu);

	 					$("#name").val("");
	 					$("#email").val("");
	 					$("#password").val("");
	 					$("#image").val("");
	 					$("#special").val("");
	 					

	 					$("#submit").removeClass();
						$("#submit").addClass("form-control  btn bg-success ");
						$("#submit").val("Save");
						$("#action").val("update");

	 					tbl.ajax.reload();
 					}
 					
 				}	
			});
		});
		// show data with ajax table
 		var tbl= $("#tbl").DataTable({
            "paging":true,
            "lengthChange":true,
            "ordering":true,
            "info":true,
            "searching":true,

             "ajax":{
              url:'processing/trainer_processing.php',
              method:'POST',
              type:'ajax',
              data:{action:'showTrainer'}
            },

            "columns":[
	            {data:"t_id"},
	            {data:"t_name"},
	            {data:"t_email"},
	            {data:"t_password"},
	            {data:null,
	                render: function(data){
	            	    var img=data.image;
	                	return "<img src='images/trainer/"+img+"' class='img-fluid small'>"
	                }
	            },
	            {data:"speciality"},
	            
	            {data:null,
	                render: function(data){
	            	    var id=data.t_id;
	                	return "<button class='btn btn-outline-danger delete' id='"+id+"'>Delete</button>"
	                }
	            },
			],
     	});

     	

     	// Delete The data with confirm
		$(document).on("click",".delete",function(){
			var id=$(this).attr("id");

			$.confirm({
			    title: 'Do YoU WaNt To DeLeTe!',
			    content: 'Press Delete! If you want.',
			    buttons: {
			    	Delete: {
			    		btnClass:'btn-danger',
			    		action:function(){
			    			$.ajax({
								url:'processing/trainer_processing.php',
								method:'POST',
								type:'ajax',
								data:{id:id,action:"deleteData"},

								success:function(){
									// location.reload();
									tbl.ajax.reload();
									// showdata();
								},
							});
						}
					},
					cancel: function(){

					},
				}
			});
			
		});			
 	});
</script>