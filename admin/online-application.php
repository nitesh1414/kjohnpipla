<?php
require_once("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}

//START- GET Content data by ID

if (isset($_GET['id']) && $_GET['id'] != NULL && $_GET['id'] != '') {

    $id = $_GET['id'];
    // echo
    $query = "SELECT * FROM tbl_onlinereg WHERE regid=$id";
    $result = mysqli_query($conn, $query);

    while ($row[] = mysqli_fetch_assoc($result)) {
    }

    //print_r($row);
    // echo "--->". $row[0]['name'];exit;

}
//END- GET Content data by ID

//START- Delete content

if (isset($_GET['delid']) && $_GET['delid'] != NULL && $_GET['delid'] != '') {

    $delid =  $_GET['delid'];

    // echo 

    $query1 = "delete from tbl_onlinereg where regid= $delid"; //exit;

    if (mysqli_query($conn, $query1)) {

        echo "<script>window.location = 'online-application.php?success=3';</script>";
    } else {


        echo "<script>window.location = 'online-application.php?error=1';</script>";
    }
}

if (isset($_POST['submit'])) {


    //echo "update";
    if (isset($_POST['uid']) && $_POST['uid'] != '' && $_POST['uid'] != '') {

        $uid = $_POST['uid'];
        // echo "update";

        $status = $_POST['status'];
        $remark = $_POST['remark'];

        // echo 
        $qry1 = "UPDATE tbl_onlinereg SET `status` = '$status', `remark` = '$remark' WHERE tbl_onlinereg.`regid` = $uid; ";
        //exit;

        if (mysqli_query($conn, $qry1)) {

            echo "<script>window.location = 'online-application.php?success=1';</script>";
        } else {


            echo "<script>window.location = 'online-application.php?error=1';</script>";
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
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
                            <h1 class="m-0 text-dark">Online Application</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Online Application</li>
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
                                <strong>Success!</strong> Content has been added.
                            </div>
                        <?php
                        }
                        ?>
                        <?php

                        if (isset($_GET['success']) && $_GET['success'] == 3 && $_GET['success'] != '') {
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



                        </p>


                        <?php
                        if (isset($_GET['id']) && $_GET['id'] != NULL && $_GET['id'] != '') {
                        ?>
                            <div>

                            <?php
                        } else {
                            ?>
                                <div class="collapse" id="collapseExample">
                                <?php

                            }
                                ?>






                                <!-- Main content -->
                                <section class="content">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <!-- left column -->
                                            <div class="col-md-6">
                                                <!-- general form elements -->
                                                <div class="card card-primary">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Institute Information</h3>
                                                    </div>
                                                    <!-- /.card-header -->
                                                    <!-- form start -->
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['intname']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            <p>Education Mode</label>
                                                            <p><?php echo $row[0]['moe']; ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.card -->

                                                <div class="card card-warning">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Previouse School Information</h3>
                                                    </div>
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            School Name
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['psname']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            School Address
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['psaddr']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Reason
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['reason']; ?></label>
                                                        </div>
                                                    </div>
                                                    <!-- form start -->

                                                </div>

                                                <div class="card card-success">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Contact Information</h3>
                                                    </div>
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            Contact Numner
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['ctnno']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            WhatsApp Number
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['wctno']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Email Id
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['emailid']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Address
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['addr1'] . " " . $row[0]['addr2']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Bus Stop
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['bstop']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Quries
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['quries']; ?></label>
                                                        </div>
                                                    </div>
                                                    <!-- form start -->

                                                </div>
                                                <!-- /.card -->
                                            </div>
                                            <!--/.col (left) -->
                                            <!-- right column -->
                                            <div class="col-md-6">
                                                <!-- general form elements disabled -->
                                                <div class="card card-danger">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Student Information</h3>
                                                    </div>
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            Date and Time of Application
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['dor']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Student Name
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['studentname']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Gender
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['gender']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Date of Birth
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['dob']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Father Name
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['fathername']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Father Qualification
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['fatherq']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Father Occupation
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['fathero']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Mother Name
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['mothername']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Mother Qualification
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['motherq']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Mother Occupation
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['mothero']; ?></label>
                                                        </div>
                                                        <div class="form-group">
                                                            Class
                                                            <label for="exampleInputEmail1"><?php echo $row[0]['class']; ?></label>
                                                        </div>
                                                    </div>
                                                    <!-- /.card-body -->
                                                </div>
                                                <!-- /.card -->
                                                <!-- general form elements disabled -->
                                                <div class="card card-secondary">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Status Information</h3>
                                                    </div>
                                                    <!-- /.card-header -->
                                                    <div class="card-body">
                                                        <form role="form" method="post">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <!-- checkbox -->
                                                                    <div class="form-group">
                                                                        <label>Status</label>
                                                                        <select name="status" class="custom-select">
                                                                            <option value="open" <?php if ($row[0]['status'] == 'open') {
                                                                                                        echo "selected";
                                                                                                    }  ?>>Open</option>
                                                                            <option value="admitted" <?php if ($row[0]['status'] == 'admitted') {
                                                                                                            echo "selected";
                                                                                                        }  ?>>Admitted</option>
                                                                            <option value="attended" <?php if ($row[0]['status'] == 'attended') {
                                                                                                            echo "selected";
                                                                                                        }  ?>>Attended</option>
                                                                            <option value="close" <?php if ($row[0]['status'] == 'admitted') {
                                                                                                        echo "close";
                                                                                                    }  ?>>Clode</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Remark</label>
                                                                        <textarea class="form-control" id="remark" name="remark"><?php echo $row[0]['remark']; ?></textarea>


                                                                    </div>


                                                                    <?php

                                                                    if (isset($id) && $id != '' && $id != NULL) {
                                                                    ?>

                                                                        <input type="hidden" name="uid" id="uid" value="<?php echo $id; ?>">
                                                                        <div class="form-group" style="width: 50%;">
                                                                            <button class="btn btn-info btn-md" name="submit" type="submit">Update</button>
                                                                        </div>

                                                                    <?php

                                                                    } else {

                                                                    ?>
                                                                        <div class="form-group" style="width: 50%;">
                                                                            <button class="btn btn-info btn-md" name="submit" type="submit">Add Staff</button>
                                                                        </div>

                                                                    <?php

                                                                    }
                                                                    ?>



                                                                </div>

                                                            </div>

                                                        </form>
                                                    </div>
                                                    <!-- /.card-body -->
                                                </div>
                                                <!-- /.card -->
                                            </div>
                                            <!--/.col (right) -->
                                        </div>
                                        <!-- /.row -->
                                    </div><!-- /.container-fluid -->
                                </section>




                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Online Registration Data</h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">


                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>

                                                    <th class="text-center">Sr. No.</th>
                                                    <th class="text-center">Name of Inst.</th>
                                                    <th class="text-center">Education Mode</th>
                                                    <th class="text-center">Student Name</th>
                                                    <th class="text-center">Date of Birth</th>
                                                    <th class="text-center">Class of Admission</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Remark</th>
                                                    <th class="text-center">Reg Year</th>
                                                    <th class="text-center">Application Date</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php

                                                $query1 = "SELECT * FROM `tbl_onlinereg` ORDER BY regid DESC";
                                                $result1 = mysqli_query($conn, $query1);

                                                if (mysqli_num_rows($result1) > 0) {
                                                    $i = 1;
                                                    while ($row1 = mysqli_fetch_assoc($result1)) {
                                                        $del_id = $row1['regid'];
                                                        echo "<tr>
      
                                                        <td>" . $i . "</td>
                                                        <td>" . $row1['intname'] . "</td>
                                                        <td>" . $row1['moe'] . "</td>
                                                        <td>" . $row1['studentname'] . "</td>
                                                        <td>" . $row1['dob'] . "</td>
                                                        <td>" . $row1['class'] . "</td>
                                                        <td>" . $row1['status'] . "</td>
                                                        <td>" . $row1['remark'] . "</td>                                                        
                                                        <td>" . $row1['regyear'] . "</td>
                                                        <td>" . $row1['dor'] . "</td>
      
      
        
        <td><a id='edit' class='btn btn-info btn-xs' href='online-application.php?id=$del_id'><i class='nav-icon fas fa-edit'></i> Edit</a>

        <a id='delete' class='btn btn-danger btn-xs' onclick = 'confirm_delete($del_id);'><i class='nav-icon fas fa-trash'></i> Delete</a>

        </td>
       
        
        </tr>";
                                                        $i++;
                                                    }
                                                } else {

                                                    echo "<tr>
       <td colspan='4'> There is no data !</td>
</tr>
 ";
                                                }
                                                mysqli_close($conn);

                                                ?>
                                            </tbody>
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

                window.location = 'online-application.php?delid=' + id;

            }

        }
    </script>
    <!-- jQuery -->

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="plugins/datatables/jquery.dataTables.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>
    <!-- page script -->
    <script>
        $(function() {

            $('#example1').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
            });
        });
    </script>

</body>

</html>