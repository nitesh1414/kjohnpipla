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
    $query = "SELECT * FROM `founders` WHERE id=$id";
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

    $query1 = "delete from `founders` where id= $delid";

    if (mysqli_query($conn, $query1)) {

        echo "<script>window.location = 'our-founders.php?success=3';</script>";
    } else {


        echo "<script>window.location = 'our-founders.php?error=1';</script>";
    }
}
//END- Delete content

//START- Add / Update content

if (isset($_POST['submit']) && isset($_POST['fdet']) && $_POST['fdet'] == 'fdet') {



    if (isset($_POST['uid']) && $_POST['uid'] != '' && $_POST['uid'] != '') {

        //echo "update";
        //exit;

        $name = $_POST['name'];
        $des = $_POST['description'];
        $image = $_FILES['image']['name'];
        $uid = $_POST['uid'];

        $qry1 = "UPDATE `founders` SET `name` = '$name', `description` = '$des', `image` = '$image' WHERE `founders`.`id` = $uid; ";

        if (mysqli_query($conn, $qry1)) {

            move_uploaded_file($_FILES['image']['tmp_name'], '../member_gallery/' . $image);

            echo "<script>window.location = 'our-founders.php?success=1';</script>";
        } else {


            echo "<script>window.location = 'our-founders.php?error=1';</script>";
        }
    } else {


        //echo "add";
        //exit;

        $name = $_POST['name'];
        $des = $_POST['description'];
        $image = $_FILES['image']['name'];

        $qry2 = "INSERT INTO `founders` (`id`, `name`, `description`, `image`) VALUES (NULL, '$name', '$des', '$image');";


        if (mysqli_query($conn, $qry2)) {

            move_uploaded_file($_FILES['image']['tmp_name'], '../member_gallery/' . $image);

            echo "<script>window.location = 'our-founders.php?success=2';</script>";
        } else {


            echo "<script>window.location = 'our-founders.php?error=1';</script>";
        }
    }
    //END- Add / Update content

}



if (isset($_POST['submit']) && isset($_POST['ftext']) && $_POST['ftext'] == 'ftext') {


    //echo "hello";

    //exit;

    $des = $_POST['founder_text_desc'];
    $sql = "UPDATE `founder_text` SET `description` = '$des' WHERE `founder_text`.`id` = 1; ";

    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location = 'our-founders.php?success=1';</script>";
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
                            <h1 class="m-0 text-dark">Founders</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Founders</li>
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
                            <i class="nav-icon fas fa-plus"></i> Add Founder
                            </a>

                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-default">
                                Update Founder Text
                            </button>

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
                                <form action="" enctype="multipart/form-data" method="POST" name="founder_det">

                                    <div class="form-group">
                                        <label>Name</label><br>
                                        <input type="text" name="name" class="form-control" value="<?php echo $row[0]['name'] ?>">
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label><br>
                                        <textarea name="description" id="description" rows="2" cols="80"><?php echo $row[0]['description'] ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="logo">Image</label>
                                        <img src="<?php echo "../member_gallery/" . $row[0]['image']; ?>" alt="Image" height="50">
                                    </div>

                                    <div class="form-group">

                                        <input type="file" name="image" id="image" value="./member_gallery<?php echo $row[0]['image'] ?>">
                                    </div>

                                    <?php

                                    if (isset($id) && $id != '' && $id != NULL) {
                                    ?>

                                        <input type="hidden" name="uid" id="uid" value="<?php echo $id; ?>">
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Update Founder</button>
                                        </div>

                                    <?php

                                    } else {

                                    ?>
                                        <div class="form-group" style="width: 50%;">
                                            <button class="btn btn-info btn-md" name="submit" type="submit">Add Founder</button>
                                        </div>

                                    <?php

                                    }
                                    ?>
                                    <input type="hidden" name="fdet" id="fdet" value="fdet">

                                </form>

                                </div>

                                <?php
                                $foundertext_query = "SELECT * FROM `founder_text` where id=1";
                                $foundertext_res = mysqli_query($conn, $foundertext_query);
                                $foundertext_row = mysqli_fetch_array($foundertext_res);

                                //print_r($foundertext_row);
                                ?>


                                <div class="modal fade" id="modal-default">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Founder Text</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form action="" enctype="multipart/form-data" method="POST" name="founder_text">
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>Founder Page Text</label><br>
                                                        <textarea name="founder_text_desc" id="founder_text_desc" rows="10" cols="60"><?php echo $foundertext_row['description']; ?></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="hidden" name="ftext" id="ftext" value="ftext">

                                                    </div>

                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    <button class="btn btn-info btn-md" name="submit" type="submit">Submit</button>

                                                </div>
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

                                            <th class="text-center">Name</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Image</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php

                                        $query1 = "SELECT * FROM `founders`";
                                        $result1 = mysqli_query($conn, $query1);

                                        if (mysqli_num_rows($result1) > 0) {

                                            while ($row1 = mysqli_fetch_assoc($result1)) {
                                                $del_id = $row1['id'];
                                                echo "<tr>
       
        <td>" . $row1['name'] . "</td>
         <td>" . $row1['description'] . "</td>
        <td>" . $row1['image'] . "</td>
         
         <td><a id='edit' class='btn btn-info btn-xs' href='our-founders.php?id=$del_id'><span class='glyphicon glyphicon-edit'></span>Edit</a>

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
    

    function confirm_delete(id){
           //alert(id);
           if(confirm("Are you sure, you want to delete this record?")){

                   window.location = 'our-founders.php?delid=' + id; 

           }

   }
</script>
 <script>
        CKEDITOR.replace( 'description', {
          height: 250,
         extraPlugins: 'colorbutton,colordialog'
           }  );
</script>

<script>
        CKEDITOR.replace( 'founder_text_desc', {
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