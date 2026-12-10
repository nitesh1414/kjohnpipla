<?php

require_once("../include/config.php");


if(!isset($_SESSION['start']['id']))
{
	echo "<script>window.location = 'index.php';</script>";
	exit;
}

if(!$conn)
{
    die('connection not done!');
}

$sql1 = "SELECT * FROM `school_info` where id=1";

$result = mysqli_query($conn, $sql1);
$row=mysqli_fetch_array($result);


    if(isset($_POST['submit']))
    {

        

        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $desc = $_POST['desc'];
        $mobile1= $_POST['mobile1'];
        $mobile2 = $_POST['mobile2'];
        $landline1 = $_POST['landline1'];
        $landline2 = $_POST['landline2'];
        $fax = $_POST['fax'];
        $googlemaplocation = "123456";

        $certified_teachers = $_POST['certified_teachers'];
        $successfull_kids = $_POST['successfull_kids'];
        $happy_parents = $_POST['happy_parents'];
        $awards_won = $_POST['awards_won'];
        //$site_logo= $_FILE['file_name'];

       //echo  
       $image=$_FILES['image']['name'];

      $size = $_FILES['image']['size'];
      $error = $_FILES['image']['error'];
      
       // echo $site_logo=$_FILES['school_logo']['name'];exit;


       if($size == 0 && $error == 4)
       {
        $query = "UPDATE `school_info` SET `school_name` = '$name', `email` = '$email', `address` = '$address', `year` = '2019', `description` = '$desc', `profile` = 'K john public1', `mobile1` = '$mobile1', `mobile2` = '$mobile2', `landline1` = '$landline1', `landline2` = '$landline2', `fax` = '$fax', `googlemaplocation` = '$googlemaplocation' , `certified_teachers` = '$certified_teachers' , `successfull_kids` = '$successfull_kids' , `happy_parents` = '$happy_parents' , `awards_won` = '$awards_won'
            WHERE `school_info`.`id` = 1 ";
       }
       else
        {
          $query = "UPDATE `school_info` SET `school_name` = '$name', `email` = '$email', `address` = '$address', `year` = '2019', `description` = '$desc', `profile` = 'K john public1', `mobile1` = '$mobile1', `mobile2` = '$mobile2', `landline1` = '$landline1', `landline2` = '$landline2', `fax` = '$fax', `googlemaplocation` = '$googlemaplocation', `site_logo` = '$image' ,
          `certified_teachers` = '$certified_teachers' , `successfull_kids` = '$successfull_kids' , `happy_parents` = '$happy_parents' , `awards_won` = '$awards_won'
           WHERE `school_info`.`id` = 1 ";
        }

        if($rs = mysqli_query($conn, $query)){

            move_uploaded_file($_FILES['image']['tmp_name'],'../site_logo/'.$image);
            echo "<script>window.location = 'dashboard.php';</script>";
              //  echo "hello";

        }else{

            echo "There is some problem while saving data !";
            exit;
        }
    }			  
		
	
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin Panel | Dashboard | K John Public School </title>
  <!-- Tell the browser to be responsive to screen width -->
  <?php include("include/head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <?php include("include/header.php"); ?>
    <?php include("include/aside.php"); ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0 text-dark">Edit School Information</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Edit School</li>
              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      
      <!-- Main content -->
      <section class="content">
      <form name="school_info" action="" method="post" enctype="multipart/form-data">
       

        <div class="row">
          <div class="col-md-6">


            <!-- <div class="pull-left">
      <a href="dashboard.php" class="btn btn-primary btn-edit">Go Back</a>
   </div> -->
            <div class="form-group">
              <label for="name">School Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter School Name" value="<?php echo $row['school_name'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="logo">School Logo</label>
              <img src="<?php echo "../site_logo/" . $row['site_logo']; ?>" alt="Site Logo" height="50">
              <?php //echo $absolute_url."/site_logo/".$row['site_logo'] ;
              ?>
              <input type="file" class="form-control-file" id="image" name="image">

            </div>

            <div class="form-group">
              <label for="address">Address</label>
              <textarea class="form-control" rows="5" id="address" name="address" ><?php echo $row['address'] ?></textarea>
            </div>

            <div class="form-group">
              <label for="mobile1">Mobile 1</label>
              <input type="text" class="form-control" id="mobile1" name="mobile1" placeholder="Enter Mobile Number 1" value="<?php echo $row['mobile1'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="mobile2">Mobile 2</label>
              <input type="text" class="form-control" id="mobile2" name="mobile2" placeholder="Enter Mobile Number 2" value="<?php echo $row['mobile2'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="landline1">Landline 1</label>
              <input type="text" class="form-control" id="landline1" name="landline1" placeholder="Enter Landline Number 1" value="<?php echo $row['landline1'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="landline1">Landline 2</label>
              <input type="text" class="form-control" id="landline2" name="landline2" placeholder="Enter Landline Number 2" value="<?php echo $row['landline2'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="fax">Fax</label>
              <input type="text" class="form-control" id="fax" name="fax" placeholder="Enter Fax Number" value="<?php echo $row['fax'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>




            <div class="form-group">
              <label for="email">Email address</label>
              <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Enter email" value="<?php echo $row['email'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>
          </div>

          <div class="col-md-6">

            <div class="form-group">
              <label for="fax">Certified Teachers</label>
              <input type="number" class="form-control" id="certified_teachers" name="certified_teachers" placeholder="Enter Certified Teachers Count" value="<?php echo $row['certified_teachers'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="fax">Successfull Kids</label>
              <input type="text" class="form-control" id="successfull_kids" name="successfull_kids" placeholder="Enter Successfull Kids Count" value="<?php echo $row['successfull_kids'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="fax">Happy Parents</label>
              <input type="text" class="form-control" id="happy_parents" name="happy_parents" placeholder="Enter Happy Parents Count" value="<?php echo $row['happy_parents'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

            <div class="form-group">
              <label for="fax">Awards Won</label>
              <input type="text" class="form-control" id="awards_won" name="awards_won" placeholder="Enter Awards Won Count" value="<?php echo $row['awards_won'] ?>" >
              <!-- <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small> -->
            </div>

          </div>
          <div class="col-md-6">
          <button type="submit" class="btn btn-primary" id="submit" name="submit">Save Data</button>
          </div>
        </div>
        </form>
      </section>
     


      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include("include/footer.php"); ?>

  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- ChartJS -->
  <script src="plugins/chart.js/Chart.min.js"></script>
  <!-- Sparkline -->
  <script src="plugins/sparklines/sparkline.js"></script>
  <!-- JQVMap -->
  <script src="plugins/jqvmap/jquery.vmap.min.js"></script>
  <script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <!-- jQuery Knob Chart -->
  <script src="plugins/jquery-knob/jquery.knob.min.js"></script>
  <!-- daterangepicker -->
  <script src="plugins/moment/moment.min.js"></script>
  <script src="plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Summernote -->
  <script src="plugins/summernote/summernote-bs4.min.js"></script>
  <!-- overlayScrollbars -->
  <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <!-- AdminLTE App -->
  <script src="dist/js/adminlte.js"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <script src="dist/js/pages/dashboard.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="dist/js/demo.js"></script>
</body>

</html>