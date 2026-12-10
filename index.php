<?php
require_once("include/config.php");

$sql = "select * from  home1 where id = 1";
//$result=$conn->query($sql) or $conn->connect_error;

$result = $conn->query($sql);
//$row=mysqli_fetch_assoc($result);

if ($result->num_rows > 0) {

  while ($data[] = $result->fetch_assoc()) {
    //echo "<tr><td>".$row["id"]."</td><td>".$row["firstname"]." ".$row["lastname"]."</td></tr>";
  }
}

//echo "Hello";
//echo $row[0]['our_school'];exit;
// echo $row [0]['id'];
// echo "<pre>";
// print_r($row);exit;
?>
<?php include('header.php');

$query = "select * from home_slider";
$result = mysqli_query($conn, $query);


?>
<section class="home-slider owl-carousel">

  <?php while ($home_slider = mysqli_fetch_assoc($result)) { ?>

    <div class="slider-item" style="background-image:url(home_slider/<?php echo $home_slider['img_path']; ?>);">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-8 text-center ftco-animate">
            <h1 class="mb-4"><?php echo $home_slider['description']; ?></span></h1>
          </div>
        </div>
      </div>
    </div>

  <?php } ?>




</section>
<section class="ftco-services ftco-no-pb">
  <div class="container-wrap">
    <div class="row no-gutters">
      <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-primary">
        <div class="media block-6 d-block text-center">
          <div class="icon d-flex justify-content-center align-items-center">
            <span class="flaticon-teacher"></span>
          </div>
          <div class="media-body p-2 mt-3">
            <h3 class="heading">Our School</h3>
            <p><?php echo $data[0]['our_school']; ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-tertiary">
        <div class="media block-6 d-block text-center">
          <div class="icon d-flex justify-content-center align-items-center">
            <span class="flaticon-reading"></span>
          </div>
          <div class="media-body p-2 mt-3">
            <h3 class="heading">Our Impact</h3>
            <p> <?php echo ($data[0]['our_impact']); ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-fifth">
        <div class="media block-6 d-block text-center">
          <div class="icon d-flex justify-content-center align-items-center">
            <span class="flaticon-books"></span>
          </div>
          <div class="media-body p-2 mt-3">
            <h3 class="heading">Get Involved</h3>
            <?php echo $data[0]['get_involved']; ?>
          </div>
        </div>
      </div>
      <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-quarternary">
        <div class="media block-6 d-block text-center">
          <div class="icon d-flex justify-content-center align-items-center">
            <span class="flaticon-diploma"></span>
          </div>
          <div class="media-body p-2 mt-3">
            <h3 class="heading">Mission and Vision</h3>
            <?php echo $data[0]['vision']; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php

// Fetch Offer data
$offer_query = "SELECT * FROM `offer`";
$offer_result = mysqli_query($conn, $offer_query);

$offer_row = mysqli_fetch_array($offer_result);
?>
<section class="ftco-section ftco-no-pt ftc-no-pb">
  <div class="container">
    <div class="row">
      <div class="col-md-5 order-md-last wrap-about py-5 wrap-about bg-light">
        <div class="text px-4 ftco-animate">
          <h2 class="mb-4">Welcome to K John Public School</h2>
          <p><?php echo $data[0]['exp_lead']; ?></p>
          <p><a href="contact.php" class="btn btn-secondary px-4 py-3">Contact Us</a></p>
        </div>
      </div>
      <div class="col-md-7 wrap-about py-5 pr-md-4 ftco-animate">
        <h2 class="mb-4"><?php echo $offer_row['main_title'];  ?></h2>
        <p><?php echo $offer_row['main_desc'];  ?></p>
        <div class="row mt-5">
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-security"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title1'];  ?></h3>
                <p><?php echo $offer_row['title1_desc'];  ?></p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-reading"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title2'];  ?></h3>
                <p><?php echo $offer_row['title2_desc'];  ?></p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-diploma"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title3'];  ?></h3>
                <p><?php echo $offer_row['title3_desc'];  ?></p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-education"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title4'];  ?></h3>
                <p><?php echo $offer_row['title4_desc'];  ?></p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-jigsaw"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title5'];  ?></h3>
                <p><?php echo $offer_row['title5_desc'];  ?></p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="services-2 d-flex">
              <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span class="flaticon-kids"></span></div>
              <div class="text">
                <h3><?php echo $offer_row['title6'];  ?></h3>
                <p><?php echo $offer_row['title6_desc'];  ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ftco-intro" style="background-image: url(images/bg_3.jpg);" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-9">
        <h2><?php echo $data[0]['school_imformation']; ?></h2>
        <!-- <p class="mb-0">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p> -->
      </div>
      <div class="col-md-3 d-flex align-items-center">
        <p class="mb-0"><a href="#" class="btn btn-secondary px-4 py-3">Contact Us</a></p>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section ftco-counter img" id="section-counter" data-stellar-background-ratio="0.5">
  <div class="container">
    <div class="row justify-content-center mb-5 pb-2">
      <!--  <div class="col-md-8 text-center heading-section heading-section-black ftco-animate">
            <h2 class="mb-4"><span>10+ Years of</span> Experience</h2>
            <p>Separated they live in. A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country</p>
          </div> -->
    </div>
    <div class="row d-md-flex align-items-center justify-content-center">
      <div class="col-lg-10">
        <div class="row d-md-flex align-items-center">
          <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
            <div class="block-18">
              <div class="icon"><span class="flaticon-doctor"></span></div>
              <div class="text">
                <strong class="number" data-number="<?php echo $row['certified_teachers']; ?>">0</strong>
                <span>Certified Teachers</span>
              </div>
            </div>
          </div>
          <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
            <div class="block-18">
              <div class="icon"><span class="flaticon-doctor"></span></div>
              <div class="text">
                <strong class="number" data-number="<?php echo $row['successfull_kids']; ?>">0</strong>
                <span>Successful Kids</span>
              </div>
            </div>
          </div>
          <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
            <div class="block-18">
              <div class="icon"><span class="flaticon-doctor"></span></div>
              <div class="text">
                <strong class="number" data-number="<?php echo $row['happy_parents']; ?>">0</strong>
                <span>Happy Parents</span>
              </div>
            </div>
          </div>
          <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
            <div class="block-18">
              <div class="icon"><span class="flaticon-doctor"></span></div>
              <div class="text">
                <strong class="number" data-number="<?php echo $row['awards_won']; ?>">0</strong>
                <span>Awards Won</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section testimony-section bg-light">
  <div class="container">
    <div class="row justify-content-center mb-5 pb-2">
      <div class="col-md-8 text-center heading-section ftco-animate">
        <h2 class="mb-4"><span>What Parents</span> Says About Us</h2>
      </div>
    </div>
    <div class="row ftco-animate justify-content-center">
      <div class="col-md-12">
        <div class="carousel-testimony owl-carousel">


          <?php

          $query1 = "SELECT * FROM `testimonial` ";
          $result1 = mysqli_query($conn, $query1);

          if (mysqli_num_rows($result1) > 0) {
            while ($row1 = mysqli_fetch_assoc($result1)) {

          ?>
              <div class="item">
                <div class="testimony-wrap d-flex">
                  <div class="user-img mr-4">
                  </div>
                  <div class="text ml-2 bg-light">
                    <span class="quote d-flex align-items-center justify-content-center">
                      <i class="icon-quote-left"></i>
                    </span>
                    <p><?php echo $row1['text'] ?></p>
                    <p class="name"><?php echo $row1['name'] ?></p>
                    <span class="position"><?php echo $row1['relation'] ?></span>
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
  </div>
</section>

<section class="ftco-gallery">
  <div class="container-wrap">
    <div class="row no-gutters">

      <?php

      $query1 = "SELECT * FROM `footer_image` ";
      $result1 = mysqli_query($conn, $query1);

      if (mysqli_num_rows($result1) > 0) {

        while ($row1 = mysqli_fetch_assoc($result1)) {


      ?>
          <div class="col-md-3 ftco-animate">
            <a href="<?php echo './footer_slider/' . $row1['image']; ?>" class="gallery image-popup img d-flex align-items-center" style="background-image: url(<?php echo './footer_slider/' . $row1['image']; ?>);">
              <div class="icon mb-4 d-flex align-items-center justify-content-center">
                <span class="icon-instagram"></span>
              </div>
            </a>
          </div>

      <?php

        }
      }
      ?>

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
<script src="js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="js/google-map.js"></script>
<script src="js/main.js"></script>

</body>

</html>