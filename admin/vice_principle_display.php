<?php
require_once("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    echo "<script>window.location = 'index.php';</script>";
    exit;
}

$query="SELECT * FROM `vice_principle`";
$result = mysqli_query($conn, $query);
$row=mysqli_fetch_array($result);
$link = "";
if(!$conn)
    {
        die(mysqli_error($conn));
    }

    if(isset($_POST['submit']))
    {

        
        $errorMsg = array();
        $successMsg = array();
        $showId=0;
       // $school=$_POST['school'];
        /* $album_name =$_POST['album'];*/
          
 
        $des2=$_POST['des2'];
        $image=$_FILES['image']['name'];
        $name=$_POST['name'];


        $image=$_FILES['image']['name'];

        move_uploaded_file($_FILES['image']['tmp_name'],'../vice_principle_gallery/'.$image);
     
            $qry ="UPDATE `vice_principle` SET `des2` = '$des2', `image` = '$image', `name` = '$name'";
            //exit;
            if(mysqli_query($conn, $qry))
            {
                echo "<script>window.location = 'vice_principle_display.php?success=1';</script>";
            }
            else{
                echo "<script>window.location = 'vice_principle_display.php?error=1';</script>";
            }
            
        
    }

/*$id=$_GET['id'];
*/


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
                            <h1 class="m-0 text-dark">Vice Principal Desk</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Vice Principal</li>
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

                        <?php
                        if (isset($_GET['id']) && $_GET['id'] != NULL && $_GET['id'] != '') {
                        ?>
                            <div>

                            <?php
                        } else {
                            ?>

                            <?php

                        }
                            ?>
                            <div class="col-md-12">

                                <div class="card">
                                    <div class="card-header">

                                        <table class="table table-head-fixed">
                                            <thead>
                                                <tr>

                                                    <th class="text-center">Name</th>
                                                    <th class="text-center">Description</th>
                                                    <th class="text-center">Image</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php

                                                $query = "SELECT * FROM `vice_principle`";
                                                $result = mysqli_query($conn, $query);
                                                if (mysqli_num_rows($result) > 0) {

                                                    while ($row1 = mysqli_fetch_assoc($result)) {
                                                        $del_id = $row1['id'];
                                                ?><tr>

                                                            <td><?php echo "$row1[name]" ?></td>
                                                            <td><?php echo "$row1[des2]" ?></td>
                                                            <td><?php echo "$row1[image]" ?></td>

                                                            <td>
                                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-default">
                                                                    EDIT
                                                                </button>
                                                            </td>


                                                        </tr><?php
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



                            <div class="modal fade" id="modal-default" style="padding: 20px;">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="padding: 20px;">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Vice Principal Desk</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="login-form" class="form" action="" enctype="multipart/form-data" method="post">


                                            <div class="form-group">
                                                <label>Name</label><br>

                                                <input type="text" name="name" id="name" value="<?php echo $row['name']; ?>" >
                                 
                                            </div>
                                            <div class="form-group">
                                                <label>Message From Vice Principal To Students</label><br>

                                                <textarea name="des2" id="des2" rows="10" cols="80">
                                 <?php echo $row['des2']; ?>
                                 
                             </textarea><br>
                                            </div>



                                            <div class="form-group">
                                                <img src="<?php echo "../vice_principle_gallery/".$row['image']; ?>" width="100px">
                                                <label>Image</label><br>
                                                <input type="file" name="image" class="form-control">
                                            </div>
                                            <input type="submit" name="submit" class="btn btn-info btn-md" value="Submit">

                                        </form>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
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
                CKEDITOR.replace( 'des2', {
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