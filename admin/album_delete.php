<?php
require_once("../include/config.php");
if(!isset($_SESSION['start']['id']))
{
	echo "<script>window.location = 'index.php';</script>";
	exit;
}

$id=$_GET['id'];


$query="SELECT * FROM `tblalbum` where albumID = $id";
$result1=mysqli_query($conn, $query);
$row  = mysqli_fetch_assoc($result1);

$foldername = $row['albumName'];
//==================== delete files and folder ======================

if(!empty($foldername))
{
    $path = "../".$foldername;    
    $files = glob($path.'/*'); //get all file names
    foreach($files as $file){
        if(is_file($file))
        unlink($file); //delete file    
    }
    //echo "done";
    rmdir($path);
}
else{
    //echo "not done";
}
//==============================================        



$query1="delete from `tblalbum` where albumID= $id" or die("error in query.mysqli_error()");

$query2="delete from `tblimages` where albumID= $id" or die("error in query.mysqli_error()");
if (mysqli_query($conn, $query1)) {
	
          echo "<script>window.location = 'gallery_display.php?success=3';</script>";
} 


else {
       echo "Error: " . $query1 . "<br>" . mysqli_error($conn);

}
 
?>