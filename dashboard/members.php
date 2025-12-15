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
<div class="container">
	<div class="row">
		<div class="col-md-12 col-12">
			<div class="table-responsive">
				<h2 class="text-center mt-1 mb-2 bg-success display-4" style="border-radius: 50px 0px 50px;">Members</h2>
				<table id="tbl" class="table table-hover bg-light table-striped">
		    		<thead class="bg-success">
			    		<tr>
			    			
			    			<th>Member Name</th>
			    			<th>Email</th>
			    			<th>Password</th>
			    			<th>Contact</th>
			    			<th>Package</th>
			    			<th>Status</th>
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

<div class="modal fade" id="mymodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Update Status</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <form id="passwordForm">
         
         <div class="row">
           <label>Status</label>
           <input type="hidden" name="uid" id="uid">
             <input type="hidden" name="action" id="action" value="updateStatus">

           <select class="form-control" name="status" id="status">

             <option value="unactive">Unactive</option>
             <option value="active">Active</option>
           </select>
         </div><br>
         <div class="row">
           <div class="col-md-12">
             <input type="submit" name="submit" id="submit" class="btn btn-warning form-control" value="Update">
           </div>
         </div>
       </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary close" id="close" data-dismiss="modal">Close</button>
       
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
              url:'processing/members_processing.php',
              method:'POST',
              type:'ajax',
              data:{action:'showUser'}
            },

            "columns":[
	           
	            {data:"customer_name"},
	            {data:"email"},
	            {data:"password"},
	            {data:"contact"},
	            {data:"cpack_name"},
	           
	            {data:null,
	                render: function(data){
	            	    var st=data.status;
	            	    if(st=='unactive'){
	                	return " <p class='badge badge-warning'>"+st+"</p>";
	                    }else{
	                	return " <p class='badge badge-success'>"+st+"</p>";

	                    }
	                }
	            },
	            {data:null,
	                render: function(data){
	            	    var id=data.cpack_id;
	                	return " <button class='btn btn-warning edit' id='"+id+"'><i class='bi bi-pencil-square'></i></button> <button class='btn btn-danger delete' id='"+id+"'><i class='bi bi-trash3'></i></button>";
	                }
	            },
			],
     	});

     	 $(document).on("click",".edit",function(){
        var id =$(this).attr('id');
        $("#uid").val(id);
         $("#mymodal").modal('show');

      });
     	  $(document).on("click",".close",function(){
    
         $("#mymodal").modal('hide');

      });

     	   $(document).on("submit", "#passwordForm", function(event){
                  event.preventDefault();
                  var depData=$(this).serialize();
                  
                      $.ajax({

                        url:'processing/members_processing.php',
                        type:'ajax',
                        method:'post',
                        data:depData,
                        success:function(ses){

                       
                   tbl.ajax.reload();
                 	 $("#mymodal").modal('hide');
                        
                     
                          }
                        });
      
            
              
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