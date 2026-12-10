   <?php

    include("header.php");

    $query1 = "SELECT * FROM `principle`";
    $principle = mysqli_query($conn, $query1);
    $row1 = mysqli_fetch_assoc($principle);



    //echo "<pre>";
    //print_r($row2);

    //echo $row2 ['name'];
    //exit;


    ?>

   <div class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg'); background-attachment:fixed;">
     <div class="overlay"></div>
     <div class="container">
       <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
         <div class="col-md-8 ftco-animate text-center">

           <h1 class="mb-3 bread">Principal</h1>
         </div>
       </div>
     </div>
   </div>


   <!-- <section class="ftco-section">
    	<div class="container">
    		<div class="row d-flex">
    		
    			<div class="col-md-12 pl-md-5 ftco-animate">
    				<h2 class="mb-12">Our Aim</h2>
    				<p>The Big Oxmox advised her not to do so, because there were thousands of bad Commas, wild Question Marks and devious Semikoli, but the Little Blind Text didn’t listen. She packed her seven versalia, put her initial into the belt and made herself on the way.</p>
    				<p>On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turn around and return to its own, safe country. But nothing the copy said could convince her and so it didn’t take long until a few insidious Copy Writers ambushed her, made her drunk with Longe and Parole and dragged her into their agency, where they abused her for their.</p>
    			</div>
    		</div>
    	</div>
    </section> -->

   <section class="ftco-section">
     <div class="container">
       <div class="row d-flex">
         <div class="col-md-4 d-flex ftco-animate">
           <div>
             <img class="card-img" src="principle_gallery/<?php echo ($row1['image']); ?>" />
           </div>

         </div>

         <div class="col-md-8 pl-md-5 ftco-animate">
           <h2 class="mb-4"><?php echo ($row1['name']); ?></h2>
           <p><?php echo ($row1['des2']); ?></p>
         </div>
       </div>
     </div>
   </section>




   <?php include('footer.php'); ?>



   <!-- loader -->
   <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
       <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
       <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
     </svg></div>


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
   <script src="js/bootstrap-datepicker.js"></script>
   <script src="js/jquery.timepicker.min.js"></script>
   <script src="js/scrollax.min.js"></script>
   <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
   <script src="js/google-map.js"></script>
   <script src="js/main.js"></script>

   </body>

   </html>