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
				<h2 class="bg-success text-center p-1 " style="border-radius: 10px 0px 50px;">Assign Trainer</h2>

				<input type="hidden" name="action" id="action" value="add">
				<input type="hidden" name="id" id="id">

				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Select Trainer :</label>
						<select class="form-control" name="trainer" id="trainer" required="">
							
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-12 col-md-12 mt-2">
						<label>Select Member :</label>
						<select class="form-control" name="member" id="member" required="">
							
						</select>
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
			    			
			    			<th>Trainer</th>
			    			<th>Member</th>
			    			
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
 	showTrainer();   		
 	showMember();   		
 		// Add Data with Ajax
		$(document).on("submit","#form",function(event){
			event.preventDefault();
			var fdata=new FormData(this);

			$.ajax({
					url :'processing/assign_processing.php',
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
 						showTrainer();
 						showMember();

	 					tbl.ajax.reload();
 					}
 					
 				}	
			});
		});

		function showMember(){
                $.ajax({
                        url:'processing/assign_processing.php',
                        type:'ajax',
                        method:'post',
                        data:{action:'showMember'},
                        success:function(all){
                        var var1=$.parseJSON(all);

                                           


                          var seslis='<option>--Select Trainer--</option>';
                          $.each(var1,function(key,val){
                              seslis+='<option value="';
                              seslis+=val.cpack_id;
                              seslis+='">';
                              seslis+=val.customer_name;
                              seslis+='</option>'
                          });

                          $('#member').html(seslis);

                                                          
                                },
                     });
            }

		function showTrainer(){
                $.ajax({
                        url:'processing/assign_processing.php',
                        type:'ajax',
                        method:'post',
                        data:{action:'showTrainer'},
                        success:function(all){
                        var var1=$.parseJSON(all);

                                           


                          var seslist='<option>--Select Trainer--</option>';
                          $.each(var1,function(key,val){
                              seslist+='<option value="';
                              seslist+=val.t_id;
                              seslist+='">';
                              seslist+=val.t_name;
                              seslist+='</option>'
                          });

                          $('#trainer').html(seslist);

                                                          
                                },
                     });
            }
		// show data with ajax table
 		var tbl= $("#tbl").DataTable({
            "paging":true,
            "lengthChange":true,
            "ordering":true,
            "info":true,
            "searching":true,

             "ajax":{
              url:'processing/assign_processing.php',
              method:'POST',
              type:'ajax',
              data:{action:'showdata'}
            },

            "columns":[
	           
	            {data:"t_name"},
	            {data:"customer_name"},
	           
	            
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