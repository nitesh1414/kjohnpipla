<?php
require_once("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}
/*$id=$_GET['id'];
*/
$query = "SELECT * FROM `admission`";

$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);


if (isset($_POST['submit'])) {



    $des2 = $_POST['campus'];

    $image = $_FILES['image']['name'];
    // echo $image;exit;


    $qry = "UPDATE `admission` SET `description` = '$des2', `pdf` = '$image' WHERE `admission`.`id` = 1";
    //exit;
    if ($rs  = mysqli_query($conn, $qry)) {

        $moved = move_uploaded_file($_FILES['image']['tmp_name'], '../admission_pdf/' . $image);

        echo "<script>window.location = 'admission.php?success=1';</script>";
    } else {

        echo "<script>window.location = 'admission.php?error=1';</script>";
    }

    /*print_r($rs)*/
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
                            <h1 class="m-0 text-dark">Admission</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Admission</li>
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
                        <p>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-default">
                                <i class="nav-icon fas fa-edit"></i> Update Admission
                            </button>
                        </p>

                        <div class="modal fade" id="modal-default" style="padding: 20px;">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                    <h4 class="modal-title">Update Admission </h4>  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                      
                                    </div>
                                    <div class="modal-body">
                                        <form id="admission-form" class="form" action="" enctype="multipart/form-data" method="post">

                                            <div class="form-group">
                                                <label>Description</label><br>

                                                <textarea name="campus" id="campus" rows="10" cols="80">

                                <?php echo $data['description']; ?>
                            </textarea><br>
                                            </div>

                                            <div class="form-group">
                                                <p><label>Upload Brochure (.pdf) </label><br><small>file size will be less than < 2MB</small></p>
                                                <input type="file" name="image" class="form-control">
                                            </div>
                                            <input type="submit" name="submit" class="btn btn-info btn-md" value="Submit">

                                        </form>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                                <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                        </div>



                    </div>
                </div>

                <div class="col-md-12">

                    <div class="card">
                        <div class="card-header">



                            <table class="table table-head-fixed">
                                <thead>
                                    <tr>
                                        <th class="text-center">Text</th>
                                        <th class="text-center">PDF</th>
                                    </tr>
                                </thead>
                                <?php

                                $query = "SELECT * FROM `admission`";

                                $result = mysqli_query($conn, $query);


                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $id = $row['id'];
                                        echo "<tr>
       
        <td>" . $row['description'] . "</td>
        
           <td>" . $row['pdf'] . "</td>
        
         
         </tr>";
                                    }
                                }
                                mysqli_close($conn);

                                ?>
                            </table>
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


    <script>
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('campus', {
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