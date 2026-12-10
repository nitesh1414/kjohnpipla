<?php


		//$conn=mysqli_connect('localhost','root','','kjohnschool'); 'localhost','kjohnpub_school','uKlwj!7o-EFG','kjohnpub_school'
    error_reporting(0);
session_name("start");
session_start();

		$servername = "localhost";
		$username = "root";
		$password = "";
		$database = "u784555160_kjohnpipla";

		// Create connection
		$conn = new mysqli($servername, $username, $password, $database);

		// Check connection
		if ($conn->connect_error) {
		    die("Connection failed: " . $conn->connect_error);
		}
		//echo "Connected successfully";


		// session_start();
		// session_name("start");


?>