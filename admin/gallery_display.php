<?php

include("../include/config.php");

if (!isset($_SESSION['start']['id'])) {
    //echo "<script>window.location = 'index1.php';</script>";
    //exit;
}




if (isset($_POST['Submit'])) {

    
    $foldername = $_POST['foldername'];
    $fn = $foldername;
    $fn= trim($fn);
    $foldername = $fn;

    $fn = str_replace(' ', '-', strtolower($fn));

    if (is_dir($fn)) {
    } else {

       

        if (mkdir("../" . $fn, 0777, true)) {
            $sql = "INSERT INTO `tblalbum` (`albumID`, `albumName`) VALUES (NULL, '$foldername')";

            $query = mysqli_query($conn, $sql);
        }

        //echo $foldername = $fn;
    }
    $sql = "SELECT `albumID` FROM `tblalbum` WHERE `albumName` = '$foldername'";

    //echo $sql;
    
    $query = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($query);
    $albumID = $row['albumID'];

    $foldername = $fn;

    // File upload configuration 
    $targetDir = "../" . $foldername."/";
    $td = $foldername."/";
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'jpeg');

    $statusMsg = $errorMsg = $insertValuesSQL = $errorUpload = $errorUploadType = '';
    $fileNames = array_filter($_FILES['files']['name']);
    if (!empty($fileNames)) {
        foreach ($_FILES['files']['name'] as $key => $val) {
            // File upload path 
            $td = $foldername."/";
            $fileName = basename($_FILES['files']['name'][$key]);
            $targetFilePath = $targetDir . $fileName;
            $td = $td . $fileName;

            // Check whether file type is valid 
           $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
            if (in_array($fileType, $allowTypes)) {
                // Upload file to server 
                if (move_uploaded_file($_FILES["files"]["tmp_name"][$key], $targetFilePath)) {
                    // Image db insert sql 
                    $insertValuesSQL .= "('" . $albumID . "' , '" . $td . "', ' ', ' '),";
                } else {
                    $errorUpload .= $_FILES['files']['name'][$key] . ' | ';
                }
            } else {
                $errorUploadType .= $_FILES['files']['name'][$key] . ' | ';
            }
        }

        // Error message 
        $errorUpload = !empty($errorUpload) ? 'Upload Error: ' . trim($errorUpload, ' | ') : '';
        $errorUploadType = !empty($errorUploadType) ? 'File Type Error: ' . trim($errorUploadType, ' | ') : '';
        $errorMsg = !empty($errorUpload) ? '<br/>' . $errorUpload . '<br/>' . $errorUploadType : '<br/>' . $errorUploadType;

        if (!empty($insertValuesSQL)) {
            $insertValuesSQL = trim($insertValuesSQL, ',');
            // Insert image file name into database 
            //echo "INSERT INTO `tblimages` (albumID, imgPath, title, `desc`) VALUES $insertValuesSQL";
            $insert = $conn->query("INSERT INTO `tblimages` (albumID, imgPath, title, `desc`) VALUES $insertValuesSQL");
            if ($insert) {
                //exit;
                echo "<script>window.location = 'gallery_display.php?success=2';</script>";
            } else {
                echo "<script>window.location = 'gallery_display.php?error=1';</script>";
            }
        } else {
            echo "<script>window.location = 'gallery_display.php?error=1';</script>";
        }
    } else {
        echo "<script>window.location = 'gallery_display.php?error=1';</script>";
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
                            <h1 class="m-0 text-dark">Photo Gallery</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Photo Gallery</li>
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
                                <i class="nav-icon fas fa-plus"></i> Add New Album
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

                                <blockquote>

                                    <form id="admission-form" class="form" action="" enctype="multipart/form-data" method="post">

                                        <table width="594" align="center" cellpadding="5" cellspacing="5">

                                            <tr>

                                                <th colspan="3">

                                                    How many files would you like to upload?
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2"> <span style="color:#990000">* All Fields are mandetory</span></th>
                                            </tr>

                                            <tr>

                                                <td>
                                                    <p>Album Name ::</p>
                                                </td>

                                                <td><input class="form-control" name="foldername" type="text" id="foldername" />
                                                    <P>Enter Album Name without any special character</P>
                                                </td>


                                            </tr>
                                            <tr>

                                                <td>
                                                    <p>Select Multiple Images</p>
                                                </td>

                                                <td>

                                                    <input type="file" name="files[]" multiple>


                                            </tr>

                                            <tr>

                                                <td align="right"><input type="submit" name="Submit" value="Submit" class="btn btn-primary" /> </td>

                                                <td align="center"><input type="reset" name="Reset" value="Reset" class="btn btn-secondary" /></td>

                                            </tr>

                                        </table>

                                    </form>

                                </blockquote>

                                </div>
                            </div>

                            <div class="col-md-12">

                                <div class="card">
                                    <div class="card-header">

                                        <table class="table table-hover">
                                            <thead>
                                                <tr>

                                                    <th>Sr No</th>

                                                    <th>Album Name</th>

                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <?php

                                            $query = "SELECT * FROM `tblalbum`";
                                            $result = mysqli_query($conn, $query);
                                            if (mysqli_num_rows($result) > 0) {
                                                $i = 1;
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $id = $row['albumID'];
                                                    echo "<tr>       
        
           
           <td>" . $i . "</td>
           
           <td>" . $row['albumName'] . "</td>
           
          
         
         <td>
         
         
         <a id='delete' class='btn btn-danger btn-xs' onclick = 'confirm_delete($id);'><i class='nav-icon fas fa-trash'></i> Delete</a>
         </tr>";
                                                    $i++;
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

                window.location = 'album_delete.php?id=' + id;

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