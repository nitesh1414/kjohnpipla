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
    $query = "SELECT * FROM `transport_committee` WHERE id=$id";
    $result = mysqli_query($conn, $query);

    while ($row[] = mysqli_fetch_assoc($result)) {
    }

    // print_r($row);
    // echo "--->". $row[0]['name'];exit;

}
//END- GET Content data by ID

//START- Delete content

if (isset($_GET['delid']) && $_GET['delid'] != NULL && $_GET['delid'] != '') {

    $delid =  $_GET['delid'];

    $query1 = "delete from `transport_committee` where id= $delid";

    if (mysqli_query($conn, $query1)) {

        echo "<script>window.location = 'transport-committee.php?success=3';</script>";
    } else {


        echo "<script>window.location = 'transport-committee.php?error=1';</script>";
    }
}

if (isset($_POST['submit'])) {



    if (isset($_POST['uid']) && $_POST['uid'] != '' && $_POST['uid'] != '') {

        //echo "update";
        //exit;

        $name = $_POST['name'];
        $description = $_POST['description'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $uid = $_POST['uid'];

        // echo 
        $qry1 = "UPDATE `transport_committee` SET `name` = '$name', `description` = '$description',`contact` = '$contact',`address` = '$address' WHERE `transport_committee`.`id` = $uid; ";
        //	   exit;

        if (mysqli_query($conn, $qry1)) {

            echo "<script>window.location = 'transport-committee.php?success=1';</script>";
        } else {


            echo "<script>window.location = 'transport-committee.php?error=1';</script>";
        }
    } else {


        //echo "add";
        //exit;
        $name = $_POST['name'];
        $description = $_POST['description'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];

        $qry2 = "INSERT INTO `transport_committee` (`id`, `name`, `description`, `contact`, `address`) VALUES (NULL, '$name', '$description','$contact', '$address');";
        //exit;


        if (mysqli_query($conn, $qry2)) {

            // move_uploaded_file($_FILES['image']['tmp_name'],'../infrastructure_gallery/'.$image);

            echo "<script>window.location = 'transport-committee.php?success=2';</script>";
        } else {


            echo "<script>window.location = 'transport-committee.php?error=1';</script>";
        }
    }
    //END- Add / Update content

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
                            <h1 class="m-0 text-dark">Transport Committee</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Transport Committee</li>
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
                            <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                                <i class="nav-icon fas fa-plus"></i> Add Member
                            </a>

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


                                <form action="" enctype="multipart/form-data" method="POST">

                                    <div class="form-group" style="width: 50%;">
                                        <label>Member Name</label><br>
                                        <input type="text" name="name" class="form-control" value="<?php echo $row[0]['name'] ?>">
                                    </div>

                                    <div class="form-group" style="width: 50%;">
                                        <label>Description</label><br>
                                        <textarea name="description" id="value" rows="2" cols="80"><?php echo $row[0]['description'] ?></textarea>
                                    </div>

                                    <div class="form-group" style="width: 50%;">
                                        <label>Contact</label><br>
                                        <input type="text" name="contact" class="form-control" value="<?php echo $row[0]['contact'] ?>">
                                    </div>

                                    <div class="form-group" style="width: 50%;">
                                        <label>Address</label><br>
                                        <textarea name="address" id="value1" rows="2" cols="80"><?php echo $row[0]['address'] ?></textarea>
                                    </div>

                                    <?php

                                    if (isset($id) && $id != '' && $id != NULL) {
                                    ?>

                                        <input type="hidden" name="uid" id="uid" value="<?php echo $id; ?>">
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Update Member </button>
                                        </div>

                                    <?php

                                    } else {

                                    ?>
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Add Member</button>
                                        </div>

                                    <?php

                                    }
                                    ?>

                                </form>

                                </div>
                            </div>

                            <div class="col-md-12">

                                <div class="card">
                                    <div class="card-header">

                                        <table class="table table-head-fixed">
                                            <thead>
                                                <tr>

                                                    <th class="text-center">Member Name</th>
                                                    <th class="text-center">Description</th>
                                                    <th class="text-center">Contact</th>
                                                    <th class="text-center">Address</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php

                                                $query1 = "SELECT * FROM `transport_committee`";
                                                $result1 = mysqli_query($conn, $query1);

                                                if (mysqli_num_rows($result1) > 0) {

                                                    while ($row1 = mysqli_fetch_assoc($result1)) {
                                                        $del_id = $row1['id'];
                                                        echo "<tr>
      
        <td>" . $row1['name'] . "</td>
        <td>" . $row1['description'] . "</td>
        <td>" . $row1['contact'] . "</td>
        <td>" . $row1['address'] . "</td>
      
        
        <td><a id='edit' class='btn btn-info btn-xs' href='transport-committee.php?id=$del_id'> <i class='nav-icon fas fa-edit'></i> Edit</a>

        <a id='delete' class='btn btn-danger btn-xs' onclick = 'confirm_delete($del_id);'><i class='nav-icon fas fa-trash'></i></span> Delete</a>

        </td>
       
        
        </tr>";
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
    

     function confirm_delete(id){
            //alert(id);
            if(confirm("Are you sure, you want to delete this record?")){

                    window.location = 'transport-committee.php?delid=' + id; 

            }

    }
</script>
 <script>
        CKEDITOR.replace( 'value', {
          height: 250,
         extraPlugins: 'colorbutton,colordialog'
           }  );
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