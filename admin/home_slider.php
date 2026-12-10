<?php
include("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    //echo "<script>window.location = 'index1.php';</script>";
    //exit;
}

$query = "select * from home_slider";
$rs_hs = mysqli_query($conn, $query);



if (isset($_POST['submit'])) {

    $targetFolder = "../home_slider";
    $errorMsg = array();
    $successMsg = array();
    $showId = 0;
    $file_name = array();
    $file_error = array();
    $file_tmp_name = array();
    $file_type = array();
    $file_size = array();

    foreach ($_FILES as $file => $fileArray) {
        $file_name = $fileArray['name'];
        $file_error = $fileArray['error'];
        $file_tmp_name = $fileArray['tmp_name'];
        $file_type = $fileArray['type'];
        $file_size = $fileArray['size'];
    }

    for ($i = 0; $i < 6; $i++) {
        if (!empty($file_name[$i]) && $file_error[$i] == 0) {
            $id = $_POST['hs_id'][$i];
            $desc = $_POST['desc'][$i];

            if (move_uploaded_file($file_tmp_name[$i], '../home_slider/' . $file_name[$i])) {
                $query = "UPDATE `home_slider` SET `description` = '$desc', `img_path` = '$file_name[$i]'WHERE `home_slider`.`id` = $id ";

                if ($rs  = mysqli_query($conn, $query)) {

                    echo "<script>window.location = 'home_slider.php?success=1';</script>";
                } else {
                }
               
            }
        }
    }
}



?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Panel | Slider | K John Public School </title>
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
                            <h1 class="m-0 text-dark">Home Slider Images</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Slider Images</li>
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
                        <form action="#" method="POST" enctype="multipart/form-data" id="upload-form">
                        <div id="b">
                            <table class="table table-condensed">
                                <tr>
                                    <th>Select Slider Image</th>
                                    <th>Enter Description</th>
                                    <th>Current Slider Image</th>
                                </tr>

                                <?php
                                while ($row_hs = mysqli_fetch_assoc($rs_hs)) {
                                ?>
                                    <tr>
                                        <td><input type="hidden" name="hs_id[]" value="<?php echo $row_hs['id']; ?>"><input type="file" name="image[]"></td>
                                        <td><textarea name="desc[]" rows="3"><?php echo $row_hs['description']; ?></textarea></td>
                                        <td><img src="..\home_slider\<?php echo $row_hs['img_path']; ?>" height="70"></td>
                                    </tr>
                                <?php
                                }

                                ?>
                                <tr>
                                    <td colspan="3"><button class="btn btn-info btn-md" style="margin-top: 20px" name="submit" type="submit">Submit</button></td>
                                </tr>

                            </table>
                        </div>
                           
                        </form>

                    </div><!-- form start -->

                </div>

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