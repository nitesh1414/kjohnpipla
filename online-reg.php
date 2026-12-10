<?php
include "include/config.php";

$sql = "select * from  school_info";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
// print_r($row);
//exit;

if(isset($_POST['Submit']))
{
  
  $intname = htmlspecialchars($_POST['int-name']);
  $moe = htmlspecialchars($_POST['moe']);
  $studentname = htmlspecialchars($_POST['studentname']);
  $gender = htmlspecialchars($_POST['gender']);
  $fathername = htmlspecialchars($_POST['fathername']);
  $fatherq = htmlspecialchars($_POST['fatherq']);
  $fathero = htmlspecialchars($_POST['fathero']);
  $mothername = htmlspecialchars($_POST['Mothername']);
  $motherq = htmlspecialchars($_POST['Motherq']);
  $mothero = htmlspecialchars($_POST['Mothero']);
  $dob = htmlspecialchars($_POST['dob']);//=1984-06-14
  $aclass = htmlspecialchars($_POST['aclass']);
  $psname = htmlspecialchars($_POST['psname']);
  $psaddr = htmlspecialchars($_POST['psaddr']);
  $reason = htmlspecialchars($_POST['reason']);
  $ctno = htmlspecialchars($_POST['ctno']);
  $wctno = htmlspecialchars($_POST['whatsappno']);
  $emailid = htmlspecialchars($_POST['emailid']);
  $addr1 = htmlspecialchars($_POST['addr1']);
  $addr2 = htmlspecialchars($_POST['addr2']);
  $bstop = htmlspecialchars($_POST['bstop']);
  $quries = htmlspecialchars($_POST['queries']);

  $status = "open";
  $remark = "no remark";
  $regyear = "26-27";

  //$dor = date();

//echo $_POST['dob']);

//exit;


$insertquery = "INSERT INTO tbl_onlinereg VALUES (NULL, '$intname', '$moe', '$studentname', '$gender', '$fathername', '$fatherq', '$fathero', '$mothername', '$motherq', '$mothero', '$dob', '$aclass', '$psname', '$psaddr', '$reason', '$ctno', '$wctno', '$emailid', '$addr1', '$addr2', '$bstop', '$quries', '$status', '$remark', '$regyear', NOW())";

//exit;

if(mysqli_query($conn, $insertquery))
{
      echo "<script>alert('Application Submitted Succesfully! We will Contact You Shortly.')</script>";
}
else
{
  echo "<script>alert('Server Error!!! Please Try Again.')</script>";
}

  
}
?>
<?php include('header.php'); ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <h1 class="mb-2 bread">Online Registration</h1>

      </div>
    </div>
  </div>
</section>



<section class="ftco-section ftco-no-pt ftco-no-pb contact-section">
  <div class="container">
    <div class="row d-flex align-items-stretch no-gutters">
      <div class="col-md-8 p-4 p-md-5 bg-light">
        <form method="POST">
          <h5>Registration Form for New Admission 2026-27 (For STD Nur-XII)
(Submission of Registration form does not guarantee the admission)</h5>
        <fieldset style="color: #000;">
          <legend>Institute Information</legend>
          <div class="form-group">
            <label>
              <h5>Select Institute</h5>
            </label>

            <select name="int-name" class="form-control" required>
              <option value="K John Public School Sr. Secondary Asoli Nagpur">K John Public School Sr. Secondary Asoli Nagpur</option>
              <option value="K John Public School Sr. Secondary Saoner">K John Public School Sr. Secondary Saoner</option>
              <option value="K John Public School Pipla-Besa">K John Public School Pipla-Besa</option>
              <option value="Little Johnny's Kindergarten Pardi(Nur-UKG)">Little Johnny's Kindergarten Pardi(Nur-UKG)</option>
              <option value="Little Johnny's Kindergarten Shanti Nagar (Nur-UKG)">Little Johnny's Kindergarten Shanti Nagar (Nur-UKG)</option>
              <option value="Little Johnny's Kindergarten Omkar Nagar (Nur-UKG)">Little Johnny's Kindergarten Omkar Nagar (Nur-UKG)</option>
            </select>
          </div>  
          
          <div class="form-group">
            <label>
              <h5>Mode Of Education</h5F>
            </label>
            <select name="moe" class="form-control" required>
              <option value="DAY SCHOLAR">DAY SCHOLAR</option>
              <option value="RESIDANTIAL Only for Boys (BOARDING -STD 4 to 12)">RESIDANTIAL Only for Boys (BOARDING -STD 4 to 12)</option>
            </select>
          </div>
          
        </fieldset>

        <fieldset style="color: #000;">
          <legend>Student Information</legend>
          
          <div class="form-group">
            <label>
              <h5>Name of Student</h5>
            </label>
            <input type="text" name="studentname"  class="form-control" placeholder="Name of Student" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Gender</h5>
            </label>
            <select name="gender" class="form-control" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>

          <div class="form-group">
            <label>
              <h5>Father's Name</h5>
            </label>
            <input type="text" name="fathername"  class="form-control" placeholder="Fathers Name" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Father's Qualification</h5>
            </label>
            <input type="text" name="fatherq"  class="form-control" placeholder="Fathers Qualification" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Father's Occupation</h5>
            </label>
            <input type="text" name="fathero"  class="form-control" placeholder="Fathers Occupation" required>
          </div>

          <div class="form-group">
            <label>
              <h5>Mother's Name</h5>
            </label>
            <input type="text" name="Mothername"  class="form-control" placeholder="Mothers Name" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Mother's Qualification</h5>
            </label>
            <input type="text" name="Motherq"  class="form-control" placeholder="Mothers Qualification" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Mother's Occupation</h5>
            </label>
            <input type="text" name="Mothero"  class="form-control" placeholder="Mothers Occupation" required>
          </div>
          
          <div class="form-group">
            <label>
              <h5>Date Of Birth</h5>
            </label>
            <input type="date" name="dob"  class="form-control" placeholder="Date Of Birth" required>
          </div>

          <fieldset>
            <legend>Class Information</legend>
          <div class="form-group">
            <label>
              <h5>Class of Admission</h5>
            </label>
            <select name="aclass" class="form-control" required>
              <option value="NURSERY">NURSERY</option>
              <option value="KG-I">KG-I</option>
              <option value="KG-II">KG-II</option>
              <option value="STD-1">STD 1</option>
              <option value="STD-2">STD 2</option>
              <option value="STD-3">STD 3</option>
              <option value="STD-4">STD 4</option>
              <option value="STD-5">STD 5</option>
              <option value="STD-6">STD 6</option>
              <option value="STD-7">STD 7</option>
              <option value="STD-8">STD 8</option>
              <option value="STD-9">STD 9</option>
              <option value="STD-10">STD 10</option>
              <option value="STD-11">STD 11</option>
              <option value="STD-12">STD 12</option>
            </select>
          </div>
          <div class="form-group">
            <label>
              <h5>Previouse School Name</h5>
            </label>
            <input type="text" name="psname"  class="form-control" placeholder="Previouse School Name" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Previouse School Address</h5>
            </label>
            <input type="text" name="psaddr"  class="form-control" placeholder="Previouse School Address" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Reason For Leaving School</h5>
            </label>
            <input type="text" name="reason"  class="form-control" placeholder="Reason For Leaving School" required>
          </div>

          </fieldset>

          <fieldset>
            <legend>Contact Information</legend>

            <div class="form-group">
            <label>
              <h5>Contact No</h5>
            </label>
            <input type="number" name="ctno"  class="form-control" placeholder="Contact Number" maxlength="11" required>
          </div>
          <div class="form-group">
            <label>
              <h5>WhatsApp No</h5>
            </label>
            <input type="number" name="whatsappno"  class="form-control" placeholder="Whatspp No" maxlength="11" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Email Id</h5>
            </label>
            <input type="email" name="emailid"  class="form-control" placeholder="Email Id" required>
          </div>
          <div class="form-group">
            <label>
              <h5>House No./Apartment Name</h5>
            </label>
            <input type="text" name="addr1"  class="form-control" placeholder="Address 1" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Area / Landmark</h5>
            </label>
            <input type="text" name="addr2"  class="form-control" placeholder="Address2" required>
          </div>
          <div class="form-group">
            <label>
              <h5>Bus Stop</h5>
            </label>
            <input type="text" name="bstop"  class="form-control" placeholder="Bus Stop" required>
          </div>

          </fieldset>

          <fieldset>
            <legend>Other Information</legend>
            <div class="form-group">
            <label>
              <h5>Queries</h5>
            </label>
            <textarea name="queries" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
          </div>
          <div class="form-group">
            <label>
              <h5>Parents Declaration</h5>
            </label>
            <p> I/We certify that my/our child satisfies the eligibility requirements for admission as stated in the application document of K John Public School, Nagpur. I/We certify that I/we have furnished correct information and also undertake to inform the School immediately, in writing, of any subsequent changes. I/We agree that my/our child and I/we will abide by the rules and regulations of the School. I/We understand that the standard terms and conditions of the School will undergo revisions from time to time and will apply in all our dealings with the School. I/We agree to meet all financial responsibilities with respect to admission and education of my/our child to the School. I/We understand that any false / incorrect / incomplete information given by me/us may render this application invalid and, consequently, the admission granted based on it may be cancelled / withdrawn by the School. I/We also understand that submission of registration form does not guarantee admission. I/we understand that the data asked for vide this Google Form covers only the basic details to enable the School to process the admission request digitally and I/we undertake to fill out and submit the complete/standard 'Application for Admission' to the School Physically.</p>
            <p><input type="checkbox" name="declaration"> I Agree</p>
          </div>


          </fieldset>
          
          <div class="form-group">
            <input type="submit" name="Submit" value="Submit" class="btn btn-primary py-3 px-5">
            <input type="reset" value="Reset" class="btn btn-primary py-3 px-5">
          </div>
        </form>
      </div>
      <div class="col-md-4">
        <!-- <div class="col-md-6 d-flex align-items-stretch"> -->
        <div class="col-md-12 d-flex">
          <div class="bg-light box p-4 text-center">
            <h3 class="mb-4">K. John Public School Sr. Secondary Asoli, Nagpur. </h3>
            <div>
              <img class="card-img" src="images/asoli.png" />
            </div>
          </div>
        </div>
        <div class="col-md-12 d-flex">
          <div class="bg-light align-self-stretch box p-4 text-center">
            <h3 class="mb-4">K. John Public School Sr. Secondary Saoner. </h3>
            <div>
              <img class="card-img" src="images/saoner.jpg" />
            </div>
          </div>
        </div>
        <div class="col-md-12 d-flex">
          <div class="bg-light align-self-stretch box p-4 text-center">
            <h3 class="mb-4">K. John Public School Pipla</h3>
            <div>
              <img class="card-img" src="images/pipla.png" />
            </div>
          </div>
        </div>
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
<script src="js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="js/google-map.js"></script>
<script src="js/main.js"></script>

</body>

</html>