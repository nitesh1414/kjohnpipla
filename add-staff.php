<?php
require_once("../include/config.php");
if(!isset($_SESSION['start']['id']))
{
	echo "<script>window.location = 'index.php';</script>";
	exit;
}
 if(isset($_POST['submit']))
    {

		
    $name=$_POST['name'];

    $qualification = $_POST['qualification'];

    $desc = $_POST['desc'];       
    
			
		//$sql="INSERT INTO `founders` (`id`, `name`,  `description`, `image`) VALUES (NULL,'$name','$des','$image')";

    //echo
    $sql="INSERT INTO `staff_list` (`id`, `teacher_name`, `qualification`, `trained_untrained`) VALUES (NULL,'$name', '$qualification', '$desc');";

    //exit;

				//print_r($sql);exit();
				if (mysqli_query($conn, $sql)) 
				{
				echo "<script>window.location = 'staff_list.php';</script>";
				} 
	}

				mysqli_close($conn);
?>



<!DOCTYPE html>
<html>
    <head>
         <meta charset="UTF-8">
        <title>K John Public School</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
        <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- font Awesome -->
        <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <!-- Ionicons -->
        <link href="css/ionicons.min.css" rel="stylesheet" type="text/css" />
        <!-- Morris chart -->
        <link href="css/morris/morris.css" rel="stylesheet" type="text/css" />
        <!-- jvectormap -->
        <link href="css/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
        <!-- fullCalendar -->
        <link href="css/fullcalendar/fullcalendar.css" rel="stylesheet" type="text/css" />
        <!-- Daterange picker -->
        <link href="css/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
        <!-- bootstrap wysihtml5 - text editor -->
        <link href="css/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
        <!-- Theme style -->
        <link href="css/AdminLTE.css" rel="stylesheet" type="text/css" />

        <script src="https://cdn.ckeditor.com/4.11.4/standard-all/ckeditor.js"></script>
        
        
        <!-- bootstrap wysihtml5 - text editor -->
        <link href="../css/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
        
        <!-- Theme style -->
        <link href="../css/AdminLTE.css" rel="stylesheet" type="text/css" />
         <body class="skin-black">
        <!-- header logo: style can be found in header.less -->
        <?php include "include/header.php"; ?>
        <div class="wrapper row-offcanvas row-offcanvas-left">
            <!-- Left side column. contains the logo and sidebar -->
            <?php include "include/aside.php"; ?>
            <aside class="right-side">
                    <section class="content-header">
                    <h1 style="font-size: 30px;">
                    Add Staff
                    </h1> 
                    <hr>


          <form  action="" enctype="multipart/form-data" method="POST">

                  

                     <div class="form-group"  style="width: 50%;">
                                <label>Teacher Name</label><br>
                                <input type="text" name="name"  class="form-control" >
                      </div>

                       <div class="form-group"  style="width: 50%;">
                                <label> Qualification</label><br>
                                <input type="text" name="qualification"  class="form-control" >
                      </div>

                      <div class="form-group"  style="width: 50%;">
                                <label>Trained / Untrained</label><br>
                                <input type="text" name="desc"  class="form-control" >
                      </div>

                    <button class="btn btn-info btn-md" style="margin-top: 20px" name="submit" type="submit">Submit</button>
                  </div>
          </form>
                    
            
      </div>
      </div>
      </div>
    
                               
            
      </div>
     
                     
                  </section></aside>
        </div>
         <script>
                
                CKEDITOR.replace( 'des1', {
                  height: 250,
                 extraPlugins: 'colorbutton,colordialog'
                   }  );
            </script>
            
            
     <script src="js/jquery.min.js"></script>
        <!-- jQuery UI 1.10.3 -->
        <script src="js/jquery-ui-1.10.3.min.js" type="text/javascript"></script>
        <!-- Bootstrap -->
        <script src="js/bootstrap.min.js" type="text/javascript"></script>
        <!-- Morris.js charts -->
        <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
        <script src="js/plugins/morris/morris.min.js" type="text/javascript"></script>
        <!-- Sparkline -->
        <script src="js/plugins/sparkline/jquery.sparkline.min.js" type="text/javascript"></script>
        <!-- jvectormap -->
        <script src="js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js" type="text/javascript"></script>
        <script src="js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js" type="text/javascript"></script>
        <!-- fullCalendar -->
        <script src="js/plugins/fullcalendar/fullcalendar.min.js" type="text/javascript"></script>
        <!-- jQuery Knob Chart -->
        <script src="js/plugins/jqueryKnob/jquery.knob.js" type="text/javascript"></script>
        <!-- daterangepicker -->
        <script src="js/plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
        <!-- Bootstrap WYSIHTML5 -->
        <script src="js/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js" type="text/javascript"></script>
        <!-- iCheck -->
        <script src="js/plugins/iCheck/icheck.min.js" type="text/javascript"></script>
         
        <!-- AdminLTE App -->
        <script src="js/AdminLTE/app.js" type="text/javascript"></script>
        
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
        <script src="js/AdminLTE/dashboard.js" type="text/javascript"></script> 
        
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->


    </body></html>