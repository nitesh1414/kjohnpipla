<?php
require_once("../include/config.php");
if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}
$success = 0;
$query = "SELECT * FROM `kjohn_aim` where id=1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

if (isset($_POST['submit'])) {


    $des = $_POST['description'];
    // echo
    $sql = "UPDATE `kjohn_aim` SET `description` = '$des' WHERE `kjohn_aim`.`id` = 1; ";
    //print_r($sql);exit();
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location = 'update-aims.php?success=1';</script>";
    } else {


        echo "<script>window.location = 'update-aims.php?error=1';</script>";
    }
}

mysqli_close($conn);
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
                            <h1 class="m-0 text-dark">AIM | K John School</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">AIM</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-md-12">

                        <p>
                            <?php

                            if (isset($_GET['success']) && $_GET['success'] == 1 && $_GET['success'] != '') {
                            ?>
                        <div class="alert alert-success">
                            <strong>Success!</strong> Content has been updated.
                        </div>
                    <?php
                            }
                    ?>


                    <?php

                    if (isset($_GET['error']) && $_GET['error'] == 1 && $_GET['error'] != '') {
                    ?>
                        <div class="alert alert-danger">
                            <strong>Error!</strong> There is some problem.
                        </div>
                    <?php
                    }
                    ?>
                    </p>


                    <form action="" enctype="multipart/form-data" method="POST">

                        <div class="form-group">
                            <textarea name="description" id="des3" rows="10" cols="80"><?php echo $row['description']; ?></textarea><br>

                        </div>


                        <div class="form-group">
                            <button class="btn btn-info btn-md" style="margin-top: 20px" name="submit" type="submit">Submit</button>
                        </div>



                    </form>

                    </div>
                </div>
        </div>
    </div>

    </section>

    <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php include("include/footer.php"); ?>

    </div>
    <!-- ./wrapper -->

    <script type="text/javascript">
        function confirm_delete(id) {
            //alert(id);
            if (confirm("Are you sure, you want to delete this record?")) {

                window.location = 'our-founders.php?delid=' + id;

            }

        }
    </script>
    <script>
        CKEDITOR.replace('description', {
            height: 250,
            extraPlugins: 'colorbutton,colordialog'
        });
    </script>

    <script>
        CKEDITOR.replace('founder_text_desc', {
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

</body>

</html>