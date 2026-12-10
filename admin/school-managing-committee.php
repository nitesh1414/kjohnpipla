<?php
require_once("../include/config.php");
if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}
/*$id=$_GET['id'];
*/
$query = "SELECT * FROM `school_managing_committee`";
$result = mysqli_query($conn, $query);


if (isset($_POST['member_text']) && isset($_POST['member_text']) && $_POST['member_text'] == 'member_text_val') {



    $des = $_POST['description'];


    $sql = "UPDATE `managing_committee_text` SET `description` = '$des' WHERE `managing_committee_text`.`id` = 1; ";
    //print_r($sql);exit();
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location = 'school-managing-committee.php?success=1';</script>";
    } else {


        echo "<script>window.location = 'school-managing-committee.php?error=1';</script>";
    }
}


if (isset($_POST['member_form']) && isset($_POST['member_form']) && $_POST['member_form'] == 'member_add') {



    $name = $_POST['name'];

    $alt_name = $_POST['alt_name'];

    $designation = $_POST['designation'];
    $occupation = $_POST['occupation'];

    $address = $_POST['address'];

    $sql = "INSERT INTO `school_managing_committee` (`id`, `member_name`, `father_spouse_name`, `designation`, `occupation`, `res_address`) VALUES (NULL,'$name', '$alt_name', '$designation', '$occupation', '$address');";

    //exit;

    //print_r($sql);exit();
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location = 'school-managing-committee.php?success=1';</script>";
    } else {


        echo "<script>window.location = 'school-managing-committee.php?error=1';</script>";
    }
}
if (isset($_GET['delid']) && $_GET['delid'] != '' && $_GET['delid'] != 'NULL') {


    //echo "hello";
    $deldata = $_GET['delid'];

    //echo 

    $delete_query = "delete from `school_managing_committee` where id= $deldata";
    //exit;
    if (mysqli_query($conn, $delete_query)) {

        echo "<script>window.location = 'school-managing-committee.php?success=2';</script>";
    } else {
        echo "<script>window.location = 'school-managing-committee.php?error=1';</script>";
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
                            <h1 class="m-0 text-dark">School Managing Committee</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">School Managing Committee</li>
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
                            <button class="btn btn-primary" data-toggle="modal" data-target="#myModal1" role="button">
                                <i class="nav-icon fas fa-plus"></i> Add Member
                            </button>


                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal2">
                                <i class="nav-icon fas fa-edit"></i> Update Committee Text
                            </button>
                        </p>





                        <div class="modal fade" id="myModal1">
                            <div class="modal-dialog">
                                <div class="modal-content" style="padding: 10px;">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Member Details</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="" enctype="multipart/form-data" method="POST">
                                        <div class="form-group">
                                            <label> Member Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <label> Father / Spouse Name</label>
                                            <input type="text" name="alt_name" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <label>Desination</label>
                                            <input type="text" name="designation" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <label>Occupation</label>
                                            <input type="text" name="occupation" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <label>Address</label>
                                            <textarea name="address" id="des4" rows="10" cols="60"></textarea>
                                        </div>
                                        <input type="hidden" name="member_form" id="member_form" value="member_add">
                                        <button class="btn btn-info btn-md" name="submit" type="submit">Submit</button>

                                    </form>
                                </div>
                                <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                        </div>

                        <?php

                        $founder_text_query = "SELECT * FROM `managing_committee_text` where id=1";
                        $founder_text_result = mysqli_query($conn, $founder_text_query);
                        $founder_text_row = mysqli_fetch_array($founder_text_result);
                        ?>

                        <div class="modal fade" id="myModal2">
                            <div class="modal-dialog">
                                <div class="modal-content" style="padding: 10px;">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Committee Text</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="" enctype="multipart/form-data" method="POST" name="frm_text">

                                        <div class="form-group">
                                            <label>Committee Text</label>
                                            <textarea name="description" id="des3" rows="10" cols="60"><?php echo $founder_text_row['description']; ?></textarea>
                                        </div>
                                        <input type="hidden" name="member_text" id="member_text" value="member_text_val">
                                        <button class="btn btn-info btn-md" name="submit" type="submit">Submit</button>

                                    </form>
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


                                        <th class="text-center">Member Name</th>

                                        <th class="text-center">Father / Spouse Name</th>
                                        <th class="text-center">Designation</th>
                                        <th class="text-center">Occupation</th>
                                        <th class="text-center">Address</th>



                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <?php
                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $id = $row['id'];
                                        echo "<tr>
        
        
           
           <td>" . $row['member_name'] . "</td>
           
           <td>" . $row['father_spouse_name'] . "</td>
           <td>" . $row['designation'] . "</td>
            <td>" . $row['occupation'] . "</td>
            <td>" . $row['res_address'] . "</td>
           
          
         
         <td>
         <a  id='edit' class='btn btn-danger btn-xs' onclick='confirm_delete($id)'>
         <i class='nav-icon fas fa-trash'></i> Del</a><td>
         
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
        function confirm_delete(id) {
            //alert(id);
            if (confirm("Are you sure, you want to delete this record?")) {

                window.location = 'school-managing-committee.php?delid=' + id;

            }

        }
    </script>

    <script>
        CKEDITOR.replace('des3', {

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