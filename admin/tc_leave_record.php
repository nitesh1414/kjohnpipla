<?php
require_once("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}

if (isset($_POST['submit']) && isset($_POST['tcleavedata']) && $_POST['tcleavedata'] == 'tcleavedata') {

    $tc_no = $_POST['tc_no'];
    $adm_no = $_POST['adm_no'];
    $name = $_POST['name'];
    $class_last = $_POST['class_last'];
    $last_date_of_attendance = $_POST['last_date_of_attendance'];
    $issue_date = $_POST['issue_date'];

    $year = $_POST['year'];


    //echo
    $sql = "INSERT INTO `tcleave_record_data` (`id`, `tc_no`, `adm_no`, `pupil_name`, `class_last_studied`, `last_date_of_attendance`, `date_of_issue`, `year`) VALUES (NULL, '$tc_no', '$adm_no', '$name', '$class_last', '$last_date_of_attendance', '$issue_date', '$year');";

    //exit;

    //print_r($sql);exit();
    if (mysqli_query($conn, $sql)) {

        echo "<script>window.location = 'tc_leave_record.php?success=1';</script>";
    } else {

        echo "<script>window.location = 'tc_leave_record.php?error=1';</script>";
    }
}
if (isset($_POST['submit']) && isset($_POST['tcleavepdf']) && $_POST['tcleavepdf'] == 'tcleavepdf') {

    $name = $_POST['name'];

    //$file_name=$_POST['file_name'];

    $image = $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], '../tcleave_record_pdf/' . $image);


    //echo
    $sql = "INSERT INTO `tcleave_record_pdf` (`id`, `name`,`file_name`) VALUES (NULL,'$name','$image')";

    //exit;
    //print_r($sql);exit();
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location = 'tc_leave_record.php?success=1';</script>";
    } else {

        echo "<script>window.location = 'tc_leave_record.php?error=1';</script>";
    }
}

if (isset($_GET['delid']) && $_GET['delid'] != '' && $_GET['delid'] != 'NULL') {

    $delid = $_GET['delid'];

    $delete_query = "delete from `tcleave_record_pdf` where id= $delid";
    if (mysqli_query($conn, $delete_query)) {

        echo "<script>window.location = 'tc_leave_record.php?success=2';</script>";
    } else {
        echo "<script>window.location = 'tc_leave_record.php?error=1';</script>";
    }
}

if (isset($_GET['dataid']) && $_GET['dataid'] != '' && $_GET['dataid'] != 'NULL') {


    //echo "hello";
    $deldata = $_GET['dataid'];

    //echo 

    $delete_query = "delete from `tcleave_record_data` where id= $deldata";
    //exit;
    if (mysqli_query($conn, $delete_query)) {

        echo "<script>window.location = 'tc_leave_record.php?success=2';</script>";
    } else {
        echo "<script>window.location = 'tc_leave_record.php?error=1';</script>";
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
                            <h1 class="m-0 text-dark">TC Record</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">TC Record</li>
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
                        if (isset($_GET['success']) && $_GET['success'] == 2 && $_GET['success'] != '') {
                        ?>
                            <div class="alert alert-success">
                                <strong>Success!</strong> Content has been deleted.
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
                                <i class="nav-icon fas fa-plus"></i> Add TC Record PDF
                            </button>


                        </p>


                        <div class="modal fade" id="modal-default" style="padding: 20px;">
                            <div class="modal-dialog">
                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add TC Leave Record PDF</h4> <button type="button" class="close" data-dismiss="modal">&times;</button>

                                    </div>
                                    <div class="modal-body">
                                        <form action="" enctype="multipart/form-data" method="POST" name="tc_data">

                                            <div class="form-group" style="width: 50%;">
                                                <label>Name</label><br>
                                                <input type="text" name="name" class="form-control">
                                            </div>


                                            <div class="form-group" style="width: 50%;">
                                                <label>Select File</label>
                                                <input type="file" name="image" id="image">
                                            </div>



                                            <input type="hidden" name="tcleavepdf" id="tcleavepdf" value="tcleavepdf">


                                            <div class="form-group" style="width: 50%;">
                                                <button class="btn btn-info btn-md" name="submit" type="submit">Add</button>
                                            </div>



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






                        <div id="myModal2" class="modal fade" style="padding: 20px;">
                            <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Add TC Leave Record Data</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>

                                    <div class="modal-body">


                                        <form action="" enctype="multipart/form-data" method="POST">



                                            <div class="form-group" style="width: 50%;">
                                                <label>TC No</label><br>
                                                <input type="text" name="tc_no" class="form-control">
                                            </div>

                                            <div class="form-group" style="width: 50%;">
                                                <label>Adm No</label><br>
                                                <input type="text" name="adm_no" class="form-control">
                                            </div>

                                            <div class="form-group" style="width: 50%;">
                                                <label>Name of the Pupil</label><br>
                                                <input type="text" name="name" class="form-control">
                                            </div>

                                            <div class="form-group" style="width: 50%;">
                                                <label>Class Last Studied</label><br>
                                                <input type="text" name="class_last" class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label>Last date of attendance</label><br>
                                                <input type="date" name="last_date_of_attendance" class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label>Date Of Issue</label><br>
                                                <input type="date" name="issue_date" class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label>Year</label><br>
                                                <input type="text" name="year" class="form-control">
                                            </div>
                                            <div class="modal-footer">
                                                <input type="hidden" name="tcleavedata" id="tcleavedata" value="tcleavedata">
                                                <button class="btn btn-info btn-md" name="submit" type="submit">Submit</button>
                                            </div>

                                    </div>

                                    </form>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>

                        </div>



                    </div>

                </div>
                <div class="col-md-12">

                    <div class="card">
                        <div class="card-header">

                            <table class="table table-head-fixed">
                                <thead>
                                    <tr>

                                        <th class="text-center">Name</th>

                                        <th class="text-center">File Name</th>

                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    $query = "SELECT * FROM `tcleave_record_pdf`";
                                    $result = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($result) > 0) {

                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $del_id = $row['id'];
                                            echo "<tr>
			
			   <td><br>" . $row['name'] . "</td>
			   
			   <td><br>" . $row['file_name'] . "</td>
			 
			 <td><br>
			 
			 <a id='delete' class='btn btn-danger btn-xs' onclick = 'confirm_delete_file($del_id);'><span class='glyphicon glyphicon-edit'></span>Delete</a>
			 </tr>";
                                        }
                                    }


                                    ?>

                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <p> <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#myModal2">
                            <i class="nav-icon fas fa-plus"></i> Add TC Data
                        </button></p>
                    <div class="card">
                        <div class="card-header">



                            <table class="table table-head-fixed">
                                <thead>
                                    <tr>


                                        <th class="text-center">TC No</th>
                                        <th class="text-center">ADM No</th>
                                        <th class="text-center">Name of the Pupil</th>
                                        <th class="text-center">Class Last Studied</th>
                                        <th class="text-center">last date of attendance</th>
                                        <th class="text-center">Date of Issue</th>
                                        <th class="text-center">Year</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $query1 = "SELECT * FROM `tcleave_record_data`";
                                    $result1 = mysqli_query($conn, $query1);

                                    if (mysqli_num_rows($result1) > 0) {



                                        while ($row1 = mysqli_fetch_assoc($result1)) {
                                            $deletedataid = $row1['id'];
                                            echo "<tr>



<td><br>" . $row1['tc_no'] . "</td>

<td><br>" . $row1['adm_no'] . "</td>
<td><br>" . $row1['pupil_name'] . "</td>
<td><br>" . $row1['class_last_studied'] . "</td>
<td><br>" . $row1['last_date_of_attendance'] . "</td>
<td><br>" . $row1['date_of_issue'] . "</td>
<td><br>" . $row1['year'] . "</td>



<td><br>
<a  id='edit' class='btn btn-danger btn-xs' onclick='confirm_delete_data($deletedataid);'><span class='glyphicon glyphicon-remove'></span> Del</a><td>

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

    <script type="text/javascript">
        function confirm_delete_file(id) {
            //alert(id);
            if (confirm("Are you sure, you want to delete this file?")) {

                window.location = 'tc_leave_record.php?delid=' + id;

            }

        }


        function confirm_delete_data(dataid) {

            if (confirm("Are you sure, you want to delete this data?")) {

                window.location = 'tc_leave_record.php?dataid=' + dataid;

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