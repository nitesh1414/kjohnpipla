<?php 
require_once("../include/config.php");

// if(!isset($_SESSION['start']['id']))
// {
// 	echo "<script>window.location = 'index1.php';</script>";
	
// }
// else
// {
// 	unset($_SESSION['start']);
// 	session_destroy();
// 	echo "<script>window.location = 'index1.php';</script>";
// 	exit;
	
// }

	session_destroy();
	unset($_SESSION['start']);
	$_SESSION['start'] = NULL;
	$_SESSION['start'] = '';
	$_SESSION['start']['id'] = NULL;

	 // echo "<pre>";
  //    print_r($_SESSION['start']);

  //    exit;
	
	echo "<script>window.location = 'index.php';</script>";
	exit;

?>