<?php
include("../include/config.php");
if(!isset($_SESSION['start']['id']))
{
	//echo "<script>window.location = 'index1.php';</script>";
	//exit;
}
echo "1";

echo $foldername = $_POST['foldername'];

echo $uploadsNeeded = $_POST['uploadsNeeded'];

$albumID = 0;
echo "2";
if(is_dir($foldername))

{
   
}

else

{
    echo "4";
   $fn = $foldername;

   $fn = str_replace(' ', '-', strtolower($fn));

    if(mkdir("../".$fn,0777,true))
    {
        $sql = "INSERT INTO `tblalbum` (`albumID`, `albumName`) VALUES (NULL, '$foldername')";	

	    $query = mysqli_query($conn,$sql);
    }
	echo "5";
    //echo $foldername = $fn;
}




$sql = "SELECT `albumID` FROM `tblalbum` WHERE `albumName` = '$foldername'";

//echo $sql;
echo "6";
$query = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($query);
$albumID = $row['albumID'];

$foldername = $fn;

$flag = 0;

//=================================================

$flag = true;

	$uploadOk = 1;
	$soc_img = $_FILES["uploadFile0"]["tmp_name"];
    echo $check = getimagesize($_FILES["uploadFile0"]["tmp_name"]);

	$target_dir = "../" . $foldername;


	$target_file = basename($_FILES["uploadFile0"]["name"]);

	$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

	$target_file = $target_dir . $foldername."0" . "." . $imageFileType;

	//exit;

	$check = getimagesize($_FILES["uploadFile0"]["tmp_name"]);
	if ($check !== false) {
		echo "File is an image - " . $check["mime"] . ".";
		$uploadOk = 1;
	} else {
		echo "File is not an image.";
		$uploadOk = 0;
	}


	// Check if file already exists
	if (file_exists($target_file)) {
		echo "Sorry, file already exists.";
		$uploadOk = 0;
	}

	// Check file size
	if ($_FILES["uploadFile0"]["size"] > 500000) {
		echo "Sorry, your file is too large.";
		$uploadOk = 0;
	}


	if (
		$imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
		&& $imageFileType != "gif"
	) {
		echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
		$uploadOk = 0;
	}


	// Check if $uploadOk is set to 0 by an error
	if ($uploadOk == 0) {
		echo "Sorry, your file was not uploaded.";
		// if everything is ok, try to upload file
	} else {
		if (move_uploaded_file($_FILES["uploadFile0"]["tmp_name"], $target_file)) {
			echo "The file " . htmlspecialchars(basename($_FILES["uploadFile0"]["name"])) . " has been uploaded.";
		} else {
			echo "Sorry, there was an error uploading your file.";
		}
	}

//=================================================




echo "7";
for($i = 0; $i < $uploadsNeeded; $i++){

$file_name = $_FILES['uploadFile'. $i]['name'];

$title = $_POST['title'.$i];

$desc = $_POST['desc'.$i];

// strip file_name of slashes

$file_name = stripslashes($file_name);

$file_name = str_replace("'","",$file_name);

$full_file_name = "../".$foldername."/".$file_name;


echo "8";
$copy = copy($_FILES['uploadFile'. $i]['tmp_name'], $full_file_name);

 // prompt if successfully copied



$full_file_name = $foldername."/".$file_name;


echo "9";
 if($copy){ 

 	$sql = "INSERT INTO `tblimages` (`imgID`, `albumID`, `imgPath`, `title`, `desc`) VALUES (NULL, '$albumID', '$full_file_name', '$title', '$desc');";

	$query = mysqli_query($conn,$sql);

 $flag = $flag + 0;

 echo "$file_name | uploaded sucessfully!<br>";

 }else{

    $flag = $flag + 1;
 echo "$file_name | could not be uploaded!<br>";

 }
echo $flag;
exit;
 if($flag > 0)
 {
    echo "<script>window.location = 'gallery_display.php?error=1';</script>";
 }
 else
 {
    echo "<script>window.location = 'gallery_display.php?success=2';</script>";
 }

}

?>