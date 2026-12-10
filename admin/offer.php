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

    $query = "SELECT * FROM `offer`";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_array($result);
    //print_r($row);
    //echo "--->". $row[0]['name'];exit;
} else {


    $id = base64_decode($param);

    $query = "SELECT * FROM `offer`";
    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_array($result);
    $readonly = "readonly='readonly'";
}
//END- GET Content data by ID


if (isset($_POST['submit'])) {

    $main_title = $_POST['main_title'];
    $main_desc = $_POST['main_desc'];

    $title1 = $_POST['title1'];
    $title1_desc = $_POST['title1_desc'];

    $title2 = $_POST['title2'];
    $title2_desc = $_POST['title2_desc'];

    $title3 = $_POST['title3'];
    $title3_desc = $_POST['title3_desc'];

    $title4 = $_POST['title4'];
    $title4_desc = $_POST['title4_desc'];

    $title5 = $_POST['title5'];
    $title5_desc = $_POST['title5_desc'];

    $title6 = $_POST['title6'];
    $title6_desc = $_POST['title6_desc'];

    $sql = "select * from offer";
    $sql_res = mysqli_query($conn, $sql);
    $query = "";
    $num = mysqli_num_rows($sql_res);

    if ($num > 0) {
        $query = "UPDATE `offer` SET `main_title` = '$main_title', `main_desc` = '$main_desc', `title1` = '$title1', `title1_desc` = '$title1_desc', `title2` = '$title2', `title2_desc` = '$title2_desc', `title3` = '$title3', `title3_desc` = '$title3_desc', `title4` = '$title4', `title4_desc` = '$title4_desc', `title5` = '$title5', `title5_desc` = '$title5_desc', `title6` = '$title6', `title6_desc` = '$title6_desc';";
    } else {
        $query = "INSERT INTO `offer` VALUES (null, '$main_title', '$main_desc', '$title1',  '$title1_desc', '$title2', '$title2_desc', '$title3',  '$title3_desc',  '$title4',  '$title4_desc', '$title5', '$title5_desc', '$title6',  '$title6_desc')";
    }



    //exit;

    if ($rs  = mysqli_query($conn, $query)) {

        echo "<script>window.location = 'offer.php?success=1';</script>";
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
                            <h1 class="m-0 text-dark">School Content</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">School Offers</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">



                <section class="content-header">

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

                    if (!isset($_GET['id'])) {
                    ?>
                        <p>
                            <a class="btn btn-primary" href="offer.php?id=<?php echo $param ?>&action=edit">
                                Update Offer Page
                            </a>
                        </p>

                    <?php
                    }
                    ?>
                    <!-- form start -->
                    <form action="#" method="POST" enctype="multipart/form-data" id="offer_form">


                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Main Title</label>
                                        </div>
                                        <div class="col-sm-8">
                                            <label>Main Description</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="main_title" id="main_title" <?php echo $readonly ?> value="<?php echo $row['main_title']; ?>" maxlength="15">
                                            <p><small id="emailHelp" class="form-text text-muted">Max Length will be 15 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">
                                            <textarea name="main_desc" id="main_desc" rows="4" cols="60" <?php echo $readonly ?> maxlength="230"><?php echo $row['main_desc']; ?></textarea>
                                            <p><small id="main_desc" class="form-text text-muted">Max Length will be 230 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr>


                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Enter Title</label>
                                        </div>
                                        <div class="col-sm-8">
                                            <label>Description</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title1" id="title1" <?php echo $readonly ?> value="<?php echo $row['title1']; ?>" maxlength="21">
                                            <p><small id="title1" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">
                                            <textarea name="title1_desc" id="title1_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title1_desc']; ?></textarea>
                                            <p><small id="title1_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title2" id="title2" <?php echo $readonly ?> value="<?php echo $row['title2']; ?>" maxlength="21">
                                            <p> <small id="title2" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">
                                            <textarea name="title2_desc" id="title2_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title2_desc']; ?></textarea>
                                            <p><small id="title2_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title3" id="title3" <?php echo $readonly ?> value="<?php echo $row['title3']; ?>" maxlength="21">
                                            <p><small id="title3" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">
                                            <textarea name="title3_desc" id="title3_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title3_desc']; ?></textarea>
                                            <p><small id="title3_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title4" id="title4" <?php echo $readonly ?> value="<?php echo $row['title4']; ?>" maxlength="21">
                                            <p><small id="title4" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">

                                            <textarea name="title4_desc" id="title4_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title4_desc']; ?></textarea>
                                            <p> <small id="title4_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title5" id="title5" <?php echo $readonly ?> value="<?php echo $row['title5']; ?>" maxlength="21">
                                            <p> <small id="title5" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">

                                            <textarea name="title5_desc" id="title5_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title5_desc']; ?></textarea>
                                            <p><small id="title5_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input type="text" name="title6" id="title6" <?php echo $readonly ?> value="<?php echo $row['title6']; ?>" maxlength="21">
                                            <p><small id="title6" class="form-text text-muted">Max Length will be 21 Chars</small></p>
                                        </div>
                                        <div class="col-sm-8">


                                            <textarea name="title6_desc" id="title6_desc" rows="2" cols="60" <?php echo $readonly ?> maxlength="72"><?php echo $row['title6_desc']; ?></textarea>
                                            <p> <small id="title6_desc" class="form-text text-muted">Max Length will be 72 Chars</small></p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr>



                        <?php

                        if (isset($_GET['id'])) {
                        ?>
                            <input type="submit" name="submit" class="btn btn-info btn-md" value="Update">

                        <?php
                        }
                        ?>

                    </form>
                    </aside>
                </section>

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