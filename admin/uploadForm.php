<?php
include("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    //echo "<script>window.location = 'index1.php';</script>";
    //exit;
}

$query = "select * from home_slider";
$rs_hs = mysqli_query($conn, $query);

$foldername = $_POST['foldername'];

$uploadsNeeded = $_POST['uploadsNeeded'];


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

                $rs = mysqli_query($conn, $query);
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
    <title>Admin Panel | Dashboard | K John Public School </title>
    <!-- Tell the browser to be responsive to screen width -->
    <?php include("include/head.php"); ?>

    <script src="https://cdn.ckeditor.com/4.11.4/standard-all/ckeditor.js"></script>

    <script language="javascript" type="text/javascript">
        function checkControl()

        {

            var name = document.getElementById('foldername').value;

            var no = document.getElementById('uploadsNeeded').value;



            if (name.length <= 0 || no.length <= 0)

            {

                document.getElementById('errno').innerHTML = "* field cannot be blank";

                document.getElementById('errname').innerHTML = "* field cannot be blank";

                document.getElementById('errno').style.display = 'block';

                document.getElementById('errname').style.display = 'block';



                return false;

            } else

            {

                return true;

            }

        }



        function checkText(value)

        {

            var ValidChars = "0123456789.";

            var IsNumber = true;

            var Char;





            for (i = 0; i < value.length && IsNumber == true; i++)

            {

                Char = value.charAt(i);

                if (ValidChars.indexOf(Char) == -1)

                {

                    IsNumber = false;

                }

            }

            if (IsNumber)

            {

                return true;

            } else

            {

                document.getElementById('uploadsNeeded').value = "";

                document.getElementById('uploadsNeeded').focus();

                document.getElementById('errno').innerHTML = "* only Numbers allowed";

            }

        }
    </script>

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
                            <h1 class="m-0 text-dark">Upload Images</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item">Photo Gallery</li>
                                <li class="breadcrumb-item active">Upload Images</li>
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
                        <blockquote>
                            <form name="form1" enctype="multipart/form-data" method="POST" action="uploadFiles.php">
                                <input name="foldername" type="hidden" value="<?php echo $foldername; ?>" />

                                <input name="uploadsNeeded" type="hidden" value="<?php echo $uploadsNeeded; ?>" />

                                <h2>Album Name</h2>
                                <caption>
                                    <h3> <?php echo $foldername; ?></h3>
                                </caption>
                                <div style="text-align:center">

                                    <table cellpadding="5" cellspacing="5" class="table table-head-fixed">

                                        <thead>
                                            <tr>

                                                <th>Select Image File</th>

                                                <th>Title of Image</th>

                                                <th>Description</th>

                                            </tr>
                                        </thead>

                                        <?php


                                        for ($i = 0; $i < $uploadsNeeded; $i++) {

                                        ?>

                                            <tr>

                                                <td>

                                                    <input name="uploadFile<?php echo $i; ?>" type="file" id="uploadFile<?php echo $i; ?>" />

                                                </td>

                                                <td>

                                                    <input name="title<?php echo $i; ?>" type="text" id="title<?php echo $i; ?>" />

                                                </td>

                                                <td>

                                                    <textarea name="desc<?php echo $i; ?>" rows="3" cols="25" id="desc<?php echo $i; ?>"></textarea>

                                                </td>

                                            </tr>

                                        <?php }


                                        $foldername = $_POST['foldername'];

                                        $uploadsNeeded = $_POST['uploadsNeeded'];
                                        ?>

                                        <tr>
                                            <td>


                                                <input type="submit" name="Submit" value="Submit" class="btn btn-primary" />

                                            </td>

                                            <td>

                                                <input type="reset" name="Reset" value="Reset" class="btn btn-secondary" />

                                            </td>


                                            <td>
                                            </td>


                                        </tr>

                                    </table>

                                </div>

                            </form>

                        </blockquote>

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

                window.location = 'school_fees_structure.php?delid=' + id;

            }

        }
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