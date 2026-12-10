
<?php 
include "include/config.php";

$sql = "select * from  school_info" ;
                    $result=mysqli_query($conn, $sql);
                    $row=mysqli_fetch_assoc($result);
                    // print_r($row);
                //exit;
?>
<?php include('header.php'); ?>
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-2 bread">Contact Us</h1>
            
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section contact-section">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-4 d-flex">
          	<div class="bg-light align-self-stretch box p-4 text-center">
          		<h3 class="mb-4">Address</h3>
	            <p><span class="icon icon-map-marker"></span><span style="visibility: hidden;">d</span>  <?php echo $row['address']; ?></p>
	          </div>
          </div>
          <div class="col-md-4 d-flex">
          	<div class="bg-light align-self-stretch box p-4 text-center">
          		<h3 class="mb-4">Contact Number</h3>
	            <p><a href="tel://1234567920"><span class="icon icon-mobile"></span><span style="visibility: hidden;">d</span>  <?php echo $row['mobile1']."<br><span class='icon icon-mobile'></span><span style='visibility: hidden;''>de</span>".$row['mobile2']."<br> <span class='icon icon-phone'></span><span style='visibility: hidden;'>d</span>".$row['landline1']."<br><span class='icon icon-phone'></span><span style='visibility: hidden;'>d</span>".$row['landline2']."<br> <span class='icon icon-fax'></span><span style='visibility: hidden;'>d</span>".$row['fax']; ?></a></p>
	          </div>
          </div>
          <div class="col-md-4 d-flex">
          	<div class="bg-light align-self-stretch box p-4 text-center">
          		<h3 class="mb-4">Email Address</h3>
	            <p><a href="mailto:info@yoursite.com"><span class='icon icon-envelope'></span><span style='visibility: hidden;'>d</span><?php echo $row['email']; ?></a></p>
	          </div>
          </div>
          
        </div>
      </div>
    </section>
		
		<section class="ftco-section ftco-no-pt ftco-no-pb contact-section">
			<div class="container">
				<div class="row d-flex align-items-stretch no-gutters">
					<div class="col-md-6 p-4 p-md-5 order-md-last bg-light">
						<form action="#">
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Your Name">
              </div>
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Your Email">
              </div>
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Subject">
              </div>
              <div class="form-group">
                <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
              </div>
              <div class="form-group">
                <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
              </div>
            </form>
					</div>
          <div class="col-md-6">
					<!-- <div class="col-md-6 d-flex align-items-stretch"> -->
						<div>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14885.700713232947!2d79.19013741611134!3d21.135471291666214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c8061bffffff%3A0xc67be44fb065263d!2sK.%20John%20Public%20School%20Nagpur!5e0!3m2!1sen!2sin!4v1568719403381!5m2!1sen!2sin" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>      
            </div>
					</div>
				</div>
			</div>
		</section>

		
    <?php include('footer.php'); ?>
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>