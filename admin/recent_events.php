<?php
require_once("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}

if (isset($_GET['id']) && $_GET['id'] != NULL && $_GET['id'] != '') {

    $id = $_GET['id'];
    // echo
    $query = "SELECT * FROM `recent_events` WHERE id=$id";
    $result = mysqli_query($conn, $query);

    while ($row[] = mysqli_fetch_assoc($result)) {
    }

    //print_r($row);
    //echo "--->". $row[0]['name'];exit;

}
//END- GET Content data by ID

//START- Delete content

if (isset($_GET['delid']) && $_GET['delid'] != NULL && $_GET['delid'] != '') {

    $delid =  $_GET['delid'];

    $query1 = "delete from `recent_events` where id= $delid";

    if (mysqli_query($conn, $query1)) {

        echo "<script>window.location = 'recent_events.php?success=3';</script>";
    } else {


        echo "<script>window.location = 'recent_events.php?error=1';</script>";
    }
}
//END- Delete content

//START- Add / Update content

if (isset($_POST['submit'])) {



    if (isset($_POST['uid']) && $_POST['uid'] != '' && $_POST['uid'] != '') {

        //echo "update";
        //exit;

        $headline = $_POST['headline'];
        $des = $_POST['description'];
        $image = $_FILES['image']['name'];
        $date = $_POST['date'];
        $uid = $_POST['uid'];

        // echo
        $qry1 = "UPDATE `recent_events` SET `headline` ='$headline', `description` = '$des', `image` = '$image',`date` = '$date' WHERE `recent_events`.`id` = $uid; "; //exit;

        if (mysqli_query($conn, $qry1)) {

            move_uploaded_file($_FILES['image']['tmp_name'], '../recent_events_gallary/' . $image);

            echo "<script>window.location = 'recent_events.php?success=1';</script>";
        } else {


            echo "<script>window.location = 'recent_events.php?error=1';</script>";
        }
    } else {
        $headline = $_POST['headline'];
        $des = $_POST['description'];
        $image = $_FILES['image']['name'];
        $date = $_POST['date'];

        // echo
        $qry2 = "INSERT INTO `recent_events` (`id`, `headline`, `description`, `image`, `date`) VALUES (NULL, '$headline', '$des', '$image','$date');"; //exit;


        if (mysqli_query($conn, $qry2)) {

            move_uploaded_file($_FILES['image']['tmp_name'], '../recent_events_gallary/' . $image);

            echo "<script>window.location = 'recent_events.php?success=2';</script>";
        } else {


            echo "<script>window.location = 'recent_events.php?error=1';</script>";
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
                            <h1 class="m-0 text-dark">Events Corner</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Recent Events</li>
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
                                <i class="nav-icon fas fa-plus"></i> Add Events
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
                                    <h2>Add Events</h2>
                                    <div class="form-group" style="width: 50%;">
                                        <label>Headline</label><br>
                                        <input type="text" name="headline" class="form-control" value="<?php echo $row[0]['headline'] ?>">
                                    </div>

                                    <div class="form-group" style="width: 50%;">
                                        <label>Description</label><br>
                                        <textarea name="description" id="description" rows="2" cols="80"><?php echo $row[0]['description'] ?></textarea>
                                    </div>

                                    <div class="form-group" style="width: 50%;">
                                        <label>Date</label><br>
                                        <input type="date" name="date" class="form-control" value="<?php echo $row[0]['date'] ?>">
                                    </div>
                                    <div class="form-group" style="width: 50%;">
                                        <label for="logo">Content Logo</label>
                                        <img src="<?php echo "../recent_events_gallary/" . $row[0]['image']; ?>" alt="Image" height="50">
                                    </div>

                                    <div class="form-group" style="width: 50%;">

                                        <input type="file" name="image" id="image" value="./recent_events_gallary<?php echo $row[0]['image'] ?>">
                                    </div>

                                    <?php

                                    if (isset($id) && $id != '' && $id != NULL) {
                                    ?>

                                        <input type="hidden" name="uid" id="uid" value="<?php echo $id; ?>">
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Update News</button>
                                        </div>

                                    <?php

                                    } else {

                                    ?>
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Add News</button>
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
                                                    <th class="text-center">sr no</th>

                                                    <th class="text-center">headline</th>

                                                    <th class="text-center">description</th>

                                                    <th class="text-center">image</th>

                                                    <th class="text-center">date</th>

                                                    <th class="text-center">Action</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                $query1 = "SELECT * FROM `recent_events`";
                                                $result1 = mysqli_query($conn, $query1);

                                                if (mysqli_num_rows($result1) > 0) {

                                                    while ($row1 = mysqli_fetch_assoc($result1)) {
                                                        $del_id = $row1['id'];
                                                        echo "<tr>
        <td>" . $row1['id'] . "</td>
        <td>" . $row1['headline'] . "</td>
        <td>" . $row1['description'] . "</td>
        <td>" . $row1['image'] . "</td>
        <td>" . $row1['date'] . "</td>
        <td><a id='edit' class='btn btn-info btn-xs' href='recent_events.php?id=$del_id'><span class='glyphicon glyphicon-edit'></span>Edit</a>

         <a id='delete' class='btn btn-danger btn-xs' onclick = 'confirm_delete($del_id);'><span class='glyphicon glyphicon-edit'></span>Delete</a>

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
        function confirm_delete(id) {
            //alert(id);
            if (confirm("Are you sure, you want to delete this record?")) {

                window.location = 'recent_events.php?delid=' + id;

            }

        }
    </script>
    <script>
        CKEDITOR.replace('description', {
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