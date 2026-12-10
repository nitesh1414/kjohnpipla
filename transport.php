<?php 

include("header.php");    
   
$query1="SELECT * FROM `transport_committee`";
$transport_committee=mysqli_query($conn, $query1);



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
            
            <h1 class="mb-3 bread">Transport Commettee</h1>
          </div>
        </div>
      </div>
    </div>


    <section class="ftco-section">
      <div class="container">
        <div class="row d-flex">
        
          <div class="col-md-12 pl-md-5 ftco-animate">
            <h2 class="mb-12">Transport Commettee</h2>
            <!-- <h2>Black/Dark Table</h2> -->
          <!-- <p>The .table-dark class adds a black background to the table:</p>             -->
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Address</th>
                    <th>Contact</th>
                    
                  </tr>
                </thead>
                <tbody>
<?php
    if(mysqli_num_rows($transport_committee) > 0){
 
      while($row1 = mysqli_fetch_assoc($transport_committee)){
        
?>        
                  <tr>
                    <td><?php echo ($row1['name']); ?></td>
                    <td><?php echo ($row1['description']); ?></td>
                    <td><?php echo ($row1['address']); ?></td>
                    <td><?php echo ($row1['contact']); ?></td>
                    
                  </tr>
<?php
     }
     
    }
?>                    
                 
                  
                </tbody>
              </table>
            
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
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>