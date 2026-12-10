<?php 

include("header.php");    
   
$query1="SELECT * FROM `tcleave_record_data`";
$tcleave_record_data=mysqli_query($conn, $query1);
$query2="SELECT * FROM `tcleave_record_pdf`";
$tcleave_record_pdf=mysqli_query($conn, $query2);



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
            
            <h1 class="mb-3 bread">Tc Leave Record</h1>
          </div>
        </div>
      </div>
    </div>

	<section class="ftco-section">
      <div class="container">
        <div class="row d-flex">
        
          <div class="col-md-12 pl-md-5 ftco-animate">
            <h2 class="mb-12">Tc Leave Record PDF</h2>
            <!-- <h2>Black/Dark Table</h2> -->
          <!-- <p>The .table-dark class adds a black background to the table:</p>             -->
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>File_name</th>
                    
                    
                  </tr>
                </thead>
                <tbody>
<?php
    if(mysqli_num_rows($tcleave_record_pdf) > 0){
 
      while($row3 = mysqli_fetch_assoc($tcleave_record_pdf)){
        
?>        
                  <tr>
                    <td><?php echo ($row3['name']); ?></td>
                    <td><a href="tcleave_record_pdf/<?php echo strip_tags($row3['file_name']); ?>" target="_blank"><?php echo ($row3['file_name']); ?></a></td>
                    
                    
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


    <section class="ftco-section">
      <div class="container">
        <div class="row d-flex">
        
          <div class="col-md-12 pl-md-5 ftco-animate">
            <h2 class="mb-12">Tc Leave Record</h2>
            <!-- <h2>Black/Dark Table</h2> -->
          <!-- <p>The .table-dark class adds a black background to the table:</p>             -->
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Tc_no</th>
                    <th>Adm_no</th>
                    <th>Pupil_name</th>
                    <th>Class_last_studied</th>
                    <th>Last_date_of_attendance</th>
                    <th>Date_of_issue</th>
                    <th>Year</th>
                    
                  </tr>
                </thead>
                <tbody>
<?php
    if(mysqli_num_rows($tcleave_record_data) > 0){
 
      while($row1 = mysqli_fetch_assoc($tcleave_record_data)){
        
?>        
                  <tr>
                    <td><?php echo ($row1['tc_no']); ?></td>
                    <td><?php echo ($row1['adm_no']); ?></td>
                    <td><?php echo ($row1['pupil_name']); ?></td>
                    <td><?php echo ($row1['class_last_studied']); ?></td>
                    <td><?php echo ($row1['last_date_of_attendance']); ?></td>
                    <td><?php echo ($row1['date_of_issue']); ?></td>
                    <td><?php echo ($row1['year']); ?></td>
                    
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