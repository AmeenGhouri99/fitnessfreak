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
		<div class="col-md-12 col-12">
			<div class="table-responsive">
				<h2 class="text-center bg-light mt-1 mb-2">Contact Us</h2>
				<table id="tbl" class="table table-hover bg-light table-striped">
		    		<thead class="bg-success">
			    		<tr>
			    			<th>Id</th>
			    			<th>Name</th>
			    			<th>Contact</th>
			    			<th>Message</th>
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
		// show data with ajax table
 		var tbl= $("#tbl").DataTable({
            "paging":true,
            "lengthChange":true,
            "ordering":true,
            "info":true,
            "searching":true,

             "ajax":{
              url:'processing/contact_processing.php',
              method:'POST',
              type:'ajax',
              data:{action:'showContact'}
            },

            "columns":[
	            {data:"con_id"},
	            {data:"user_name"},
	            {data:"user_contact"},
	            {data:"user_message"},
	            
	            {data:null,
	                render: function(data){
	            	    var id=data.con_id;
	                	return " <button class='btn btn-outline-danger delete' id='"+id+"'>Delete</button>"
	                }
	            },
			],
     	});

     	// Delete The data with confirm
		$(document).on("click",".delete",function(){
			var id=$(this).attr("id");

			$.confirm({
			    title: 'Delete!',
			    content: 'Press Delete! If you want.',
			    buttons: {
			    	Delete: {
			    		btnClass:'btn-danger',
			    		action:function(){
			    			$.ajax({
								url:'processing/user_processing.php',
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