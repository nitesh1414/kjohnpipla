<?php

require_once("../include/config.php");

//echo "hello";exit;
if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}

//START- GET Content data by ID
// echo


//Fix id and eccode it to display in URL for 1 row
$param = base64_encode('1');

if (isset($_GET['id']) && $_GET['id'] != NULL && $_GET['id'] != '') {


    $id = base64_decode($_GET['id']);

    $query = "SELECT * FROM `home1` WHERE id=$id";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_array($result);
    //print_r($row);
    //echo "--->". $row[0]['name'];exit;
} else {


    $id = base64_decode($param);

    $query = "SELECT * FROM `home1` WHERE id=$id";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_array($result);
    $readonly = "readonly='readonly'";
}
//END- GET Content data by ID


if (isset($_POST['submit'])) {

    $school_title = $_POST['des1'];
    $school_imformation = $_POST['des2'];
    $our_school = $_POST['our_school'];
    $our_impact = $_POST['our_impact'];
    $get_involved = $_POST['get_involved'];
    $vision = $_POST['vision'];
    $ins_teachers = $_POST['ins_teachers'];
    $exp_lead = $_POST['exp_lead'];

    // $qry ="UPDATE `home1` SET `school_title` = '$school_title', `school_imformation` = '$school_imformation', `WHERE `home1`.`id` = $id";

    //echo
    $query = "UPDATE `home1` SET `school_title` = '$school_title', `school_imformation` = '$school_imformation',`our_school` = '$our_school' , `our_impact` = '$our_impact' , `get_involved` = '$get_involved',`vision` = '$vision', `ins_teachers` = '$ins_teachers',`exp_lead` = '$exp_lead'
        WHERE `home1`.`id` = $id";

    //exit;

    if ($rs  = mysqli_query($conn, $query)) {

        echo "<script>window.location = 'home.php?success=1';</script>";
    } else {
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
    
  <script src="https://cdn.ckeditor.com/4.11.4/standard-all/ckeditor.js"></script>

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
                            <h1 class="m-0 text-dark">Home</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Home</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">

                <?php

                if (isset($_GET['success']) && $_GET['success'] == 1 && $_GET['success'] != '') {
                ?>
                    <div class="alert alert-success">
                        <strong>Success!</strong> Content has been updated.
                    </div>
                <?php
                }
                ?>

                <div class="row">

                    <div class="col-md-12">
                        <?php

                        if (!isset($_GET['id'])) {
                        ?>
                            <p>
                                <a class="btn btn-primary" href="home.php?id=<?php echo $param ?>&action=edit">
                                    Update Home Page
                                </a>
                            </p>

                        <?php
                        }
                        ?>

                    </div><!-- form start -->

                    <div class="col-md-12">
                        <form action="" method="POST" enctype="multipart/form-data" id="upload-form">

                            <!--  <div class="form-group" >
    <label>School title</label><br>
    <textarea name="des1" id="des1" rows="10" cols="80" <?php echo $readonly ?>><?php echo $row['school_title']; ?></textarea>
</div> -->

                            <div class="form-group">
                                <label>Our School</label><br>
                                <textarea name="our_school" id="our_school" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['our_school']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Our Impact</label><br>
                                <textarea name="our_impact" id="our_impact" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['our_impact']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Get Involved</label><br>
                                <textarea name="get_involved" id="get_involved" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['get_involved']; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Vision And Mission</label><br>
                                <textarea name="vision" id="vision" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['vision']; ?></textarea>
                            </div>

                            <!-- <div class="form-group" >
   <label>Inspirational Teachers</label><br>            
    <textarea name="ins_teachers" id="ins_teachers" rows="10" cols="80" <?php echo $readonly ?>><?php echo $row['ins_teachers']; ?></textarea>
</div> -->

                            <div class="form-group">
                                <label>Welcome Block</label><br>
                                <textarea name="exp_lead" id="exp_lead" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['exp_lead']; ?></textarea>
                            </div>


                            <div class="form-group">
                                <label>Slide Block</label><br>
                                <textarea name="des2" id="des2" rows="10" cols="80" <?php echo $readonly ?> required><?php echo $row['school_imformation']; ?></textarea>
                            </div>


                            <?php

                            if (isset($_GET['id'])) {
                            ?>
                                <input type="submit" name="submit" class="btn btn-info btn-md" value="Submit">

                            <?php
                            }
                            ?>

                        </form>
                    </div>


                </div>

            </section>


            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include("include/footer.php"); ?>

    </div>
    <!-- ./wrapper -->


    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('des1', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>
    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('des2', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>

    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('get_involved', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>

    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('our_school', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>
    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('our_impact', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>
    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('vision', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>

    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('ins_teachers', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>
    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('exp_lead', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>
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