<?php include("header.php"); 
	 
	$sql = "SELECT * FROM `tblalbum` ORDER BY `tblalbum`.`albumID` DESC ";
	$query = mysqli_query($conn, $sql);
	$num_row = mysqli_num_rows($query);
	

$albumid = "0";
if(isset($_GET['q']))
{
	$albumid = $_GET['q'];
}

	 ?>   
<link href="css/owl.carousel.css" rel="stylesheet">
<link href="css/owl.theme.css" rel="stylesheet">
    
    <div class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg'); background-attachment:fixed;">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center">
           
            <h1 class="mb-3 bread">Gallery</h1>
          </div>
        </div>
      </div>
    </div>
	<section class="ftco-section">
    	<div class="container">
    		<div class="row d-flex">
    			<div class="col-md-2 d-flex ftco-animate">
					<div class="img img-about align-self-stretch">	
					<?php 											
						if($num_row == 0) {?>
							<a href="#" class="list-group-item text-center" data-toggle="tab">no album listing..</a>
							
					<?php }
					else {
						?>
						<h4>Albumn Name</h4>
						<ul style="list-style: none; margin-left:-10px; padding:0px; overflow:auto; height: 550px;"> 
						<?php
						while($row = mysqli_fetch_assoc($query)) {	 
						if($row['albumID']==$albumid){ ?>
						<li style="line-height:12px; padding-bottom:5px; border-bottom:1px solid #ccc"><?php echo $row['albumName'];?></li> 
					  <?php }
					  else {  ?>
					  	<li> <a href="gallery.php?q=<?php echo $row['albumID'];?>"><?php echo $row['albumName'];?></a></li>
					  <?php }
					  }
					  ?>
					</ul>
					<?php
					} ?>
					</div>
    			</div>
    			<div class="col-md-10 pl-md-5 ftco-animate">					
				<div class="home-slider owl-carousel">
					<?php
					$sql1 = "SELECT `albumName` FROM `tblalbum` WHERE `albumID` = '$albumid'"; 
					$query1 = mysqli_query($conn, $sql1); 
					$row1 = mysqli_fetch_assoc($query1); 
					$albumname = $row1['albumName'];
					$sql2 = "SELECT * FROM `tblimages` WHERE `albumID` = '$albumid'";
					$query2 = mysqli_query($conn,$sql2);
					
					while( $row2=mysqli_fetch_assoc($query2)) { ?> 
					<div class="slider-item" style="background-image:url('<?php echo $row2['imgPath']; ?>');"> 
					<div class="overlay"></div> 
					<div class="container"> 
						<div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true"> 
							<div class="col-md-8 text-center ftco-animate"> 
								<h1 class="mb-4"><?php echo $row2['desc']; ?></span></h1>             
							</div>
						</div> 
					</div> 
				</div> 
				<?php } ?> 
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
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
    
  </body>
</html>