<?php 
session_start();
	include_once"layout/header.php";
	include_once"layout/navbar.php";
  
?>


	<section class="page-title bg-2">
	  <div class="container">
	    <div class="row">
	      <div class="col-lg-12 text-center">
	          <ul class="list-inline mb-0">
	            <li class="list-inline-item"><a href="index.html" class="text-sm letter-spacing text-white text-uppercase font-weight-bold">Home</a></li>
	            <li class="list-inline-item"><span class="text-white">|</span></li>
	            <li class="list-inline-item"><a href="#" class="text-color text-uppercase text-sm letter-spacing">contact</a></li>
	          </ul>
	           <h1 class="text-lg text-white mt-2">Contact Us</h1>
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
            <h2>Contact Us</h2>
            <p class="mt-3">Thank you for your interest in our gym! We're always here to help with any questions or concerns you may have. Please use the form below to get in touch with us and we'll do our best to respond as quickly as possible.</p>
          </div>
        </div>
      </div>

      <div class="row justify-content-center pb-5">
        <div class="col-lg-9 text-center">
          <form id="contact-form" action="processing/contact_processing.php" method="POST">
            <div class="form-row">
              <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="name" pattern="[a-zA-Z\s]*" title="Come on, you have a name dont you? use alphabets" required=""  class="form-control" minlength="3" placeholder="Your Name">
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="form-group">
                  <input  type="text" name="contact" pattern="[0-9]{11}" title="Enter contact in this format 03001100110" required="" class="form-control" placeholder="Contact No">
                </div>
              </div>

              <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="form-group-2">
                  <textarea class="form-control" name="user_message" required="" rows="8" placeholder="Your Message"></textarea>
                </div>

                <div class="text-center">
                  <button class="btn btn-main mt-3" name="sendMess" type="submit">Send Message</button>
                </div>
              </div>
            </div>
            <div><?php if(isset($_SESSION['success'])){ echo $_SESSION['success'];} unset($_SESSION['success']); ?></div>
            
          </form>
        </div>
      </div>
    </div>

    

    <div class="container mt--170 mt-5">
      <div class="row">
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
          <div class="card rounded-0 border-0 shadow-sm text-center py-5 px-4 contact-info">
            <i class="ti-mobile mb-3 text-lg text-color"></i>
            <span>Call us</span>
            <p class="lead text-black mb-0 mt-3">+92 300 0011000</p>
            <p class="lead">9:00 am - 17:00 pm</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
          <div class="card rounded-0 border-0 shadow-sm text-center py-5 px-4 contact-info">
            <i class="ti-email mb-3 text-lg text-color"></i>
            <span>Email at</span>
            <p class="lead text-black mt-3 mb-0">fitnessfreak@gmail.com</p>
            <p class="lead text-black ">support@gymfit.com</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
          <div class="card rounded-0 border-0 shadow-sm text-center py-5 px-4 contact-info">
            <i class="ti-home mb-3 text-lg text-color"></i>
            <span>Location</span>
            <p class="lead text-black mt-3">Fitness Center Samundri Faisalabad</p>
          </div>
        </div>
      </div>
    </div>
  </section>


<?php include_once "layout/footer.php" ?>