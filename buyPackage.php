<?php
include_once"layout/header.php";
	include_once"layout/navbar.php";
?>
<section class="page-title bg-2">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
          <ul class="list-inline mb-0">
            <li class="list-inline-item"><a href="index.php" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
            <li class="list-inline-item"><span class="text-white">|</span></li>
            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">Buy Package</a></li>
          </ul>
           <h1 class="text-lg text-white mt-2"><?php echo $_GET['pname']; ?> </h1>
      </div>
    </div>
  </div>
</section>

<!-- contact form start -->
  <section class="contact-form section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <div class="section-title">
            <div class="divider mb-3"></div>
            <h2>Package Name: <?php echo $_GET['pname']; ?></h2>
            <h4>Package Price: <?php echo $_GET['price']; ?> PKR</h4>

            
          </div>
        </div>
      </div>

      <div class="row justify-content-center pb-5">
        <div class="col-lg-12 text-center">
          <form id="contact-form" action="processing/cpack_processing.php" method="POST">
            <div class="form-row">
              <div class="col-lg-2 col-md-2 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="name" pattern="[a-zA-Z\s]*" title="Come on, you have a name dont you? use alphabets" required=""  class="form-control" minlength="3" placeholder="Your Name">
                </div>
              </div>
              <div class="col-lg-3 col-md-2 col-sm-12">
                <div class="form-group">
                  <input  type="email" name="email" required="" class="form-control" placeholder="Email">
                </div>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="pass"  required=""  class="form-control" minlength="3" placeholder="Password">
                </div>
              </div>
              <div class="col-lg-2 col-md-2 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="contact" pattern="[0-9]{11}" title="Enter contact in this format 03001100110" required="" class="form-control" placeholder="Contact No">
                </div>
              </div>
              
              <div class="col-lg-3 col-md-2 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="pack" required="" value="<?php echo $_GET['pname']; ?>" class="form-control" readonly>
                </div>
              </div>

              <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="text-center">
                  <button class="btn btn-solid-border text-dark mt-3" name="sendMess" type="submit">Buy</button>
                </div>
              </div>
            </div>
           
            
          </form>
        </div>
      </div>
    </div>

  </section>


<?php 
	include_once"layout/footer.php";
?>