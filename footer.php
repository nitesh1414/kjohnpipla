<?php 
include "include/config.php";

$sql = "select * from  school_info" ;
                    $result=mysqli_query($conn, $sql);
                    $row=mysqli_fetch_assoc($result);
                    // print_r($row);
                //exit;
?>
<footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-6 col-lg-4">
            <div class="ftco-footer-widget mb-5">
            	<h2 class="ftco-heading-2">Have a Questions?</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text"><?php echo $row['address']; ?></span></li>
	                <li><a href="#"><span class="icon icon-phone"></span><span class="text"><?php echo $row['mobile1']; ?></span></a></li>
	                <li><a href="#"><span class="icon icon-envelope"></span><span class="text"><?php echo $row['email']; ?></span></a></li>
                 </ul>
                  <h2 class="ftco-heading-2 mb-0">Connect With Us</h2>
                <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-3" >
                  <li class="ftco-animate" style="display: inline-block;"><a href="https://www.facebook.com/kjpspipla/" target="_new"><span class="icon-facebook"  style="color: #FFF;  margin-right: 15px;"></span></a></li>
                  <li class="ftco-animate" style="display: inline-block;"><a href="#" target="_new"><span class="icon-instagram"  style="color: #FFF;  margin-right: 15px;"></span></a>    </li>
                  <li class="ftco-animate" style="display: inline-block;"><a href="#" target="_new"><span class="icon-youtube" style="color: #FFF; margin-right: 15px;"></span></a></li>
                 </ul>
	            </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="ftco-footer-widget mb-5">
              <h2 class="ftco-heading-2">Recent News</h2>
			  <?php
             
				$query="SELECT * FROM `recent_news`  ORDER BY `date` DESC LIMIT 0, 2";
                $result=mysqli_query($conn, $query);
				
					if(mysqli_num_rows($result) > 0){
					 $i=0;
					 while($row = mysqli_fetch_assoc($result))
					  {
             
						  
						  $newsid = $row['id'];
					  
				
   ?>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(<?php echo './news_image/'.$row['image'];?>);"></a>
                <div class="text">
                  <h3 class="heading"><a href="recent_news.php?newsid=<?php echo $newsid ?>"><?php echo $row['headline'] ?></a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span> <?php echo $row['date'] ?></a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    
                  </div>
                </div>
              </div>
			  <?php
  
             
				  }
				}
	?>		
              
            </div>
          </div>
          
          <div class="col-md-6 col-lg-4">
            <div class="ftco-footer-widget mb-5">
              <h2 class="ftco-heading-2">Recent Events</h2>
			  
			  <?php
             
				$query1="SELECT * FROM `recent_events` ORDER BY `date` DESC LIMIT 0, 2";
                $result1=mysqli_query($conn, $query1);
				
					if(mysqli_num_rows($result1) > 0){
					 $i = 0;
					 while($row = mysqli_fetch_assoc($result1))

					  {
					  
				 $eventid = $row['id'];
   ?>
              <div class="block-21 mb-4 d-flex">
                <a class="blog-img mr-4" style="background-image: url(<?php echo './recent_events_gallary/'.$row['image'];?>);">);"></a>
                <div class="text">
                  <h3 class="heading"><a href="recent_events.php?eventid=<?php echo $eventid?>"><?php echo $row['headline'] ?></a></h3>
                  <div class="meta">
                    <div><a href="#"><span class="icon-calendar"></span><?php echo $row['date'] ?></a></div>
                    <div><a href="#"><span class="icon-person"></span> Admin</a></div>
                    
                  </div>
                </div>
              </div>
             <?php
            
				  }
				}
	?>		
            </div>
          </div>
           
        </div>
        <div class="row">
          <div class="col-md-12 text-center">
                <p style="display:none"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart" aria-hidden="true"></i> by <a href="http://liveprosolutions.com" target="_blank">LIVEpro</a>
                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
          </div>
        </div>
      </div>
    </footer>