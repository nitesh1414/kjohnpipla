<?php 
include "include/config.php";

$sql = "select * from  school_info" ;
                    $result=mysqli_query($conn, $sql);
                    $row=mysqli_fetch_assoc($result);
                    

?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <title>K JOHN PUBLIC SCHOOL</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Work+Sans:100,200,300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Fredericka+the+Great" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">
    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
	  <div class="py-2 bg-quarternary">
    	<div class="container">
    		<div class="row no-gutters d-flex align-items-start align-items-center px-3 px-md-0">
	    		<div class="col-lg-12 d-block">
		    		<div class="row d-flex">
			    		<div class="col-md-6 pr-6 d-flex topper align-items-center">
			    			<div class="icon bg-fifth mr-2 d-flex justify-content-center align-items-center"><span class="icon-map"></span></div>
						    <span class="text"><?php echo $row['address']; ?></span>
					    </div>
					    <div class="col-md pr-2 d-flex topper align-items-center">
					    	<div class="icon bg-secondary mr-2 d-flex justify-content-center align-items-center"><span class="icon-paper-plane"></span></div>
						    <span class="text"><?php echo $row['email']; ?></span>
					    </div>
					    <div class="col-md pr-2 d-flex topper align-items-center">
					    	<div class="icon bg-tertiary mr-2 d-flex justify-content-center align-items-center"><span class="icon-phone2"></span></div>
						    <span class="text"><?php echo $row['mobile1']; ?></span>
					    </div>
              <div class="col-md pr-2 d-flex topper align-items-center social-media">
              <a href="https://www.facebook.com/kjpspipla/" target="_new"><span class="icon-facebook"  style="color: #FFF;  margin-right: 15px;"></span></a>
                <a href="#" target="_new"><span class="icon-instagram"  style="color: #FFF;  margin-right: 15px;"></span></a>    
              <a href="#" target="_new"><span class="icon-youtube" style="color: #FFF; margin-right: 15px;"></span></a>
                
              </div>
				    </div>
			    </div>
		    </div>
		  </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark ftco_navbar ftco-navbar-light" id="ftco-navbar">
	    <div class="container d-flex align-items-center">
	    	<a class="navbar-brand" href="index.php"><img src="<?php echo 'site_logo/'.$row['site_logo']; ?>" alt="Site Logo"> 
<?php echo $row['school_name']; ?></a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>
	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a href="index.php" class="nav-link pl-0" style="background-color: rgba(255,0,0,0.3);">Home</a></li>
                <li class="dropdown nav-item">
                    <a href="about.php" data-toggle="dropdown" class="dropdown-toggle nav-link pl-0" style="background-color: rgba(255,127,0,0.3);">About</a>
                    <ul class="dropdown-menu">
                        <li class="nav-item"><a href="our-founder.php">Our Founder</a></li>
                        <li class="nav-item"><a href="kjohn-aims.php">KJohn Aims</a></li>
                        <li class="nav-item"><a href="mes.php">Montfort Education Society</a></li>
                        <li class="nav-item"><a href="principal.php">Principal</a></li>
                        <li class="nav-item"><a href="vice-principal.php">Vice Principal</a></li>
                        <li class="nav-item"><a href="school-incharge.php">School Incharge</a></li>                 
                    </ul>
                </li>
	        	<li class="nav-item"><a href="infrastructure.php" class="nav-link" style="background-color: rgba(255,255,0,0.3);">Infrastructure</a></li>
                <li class="nav-item"><a href="admission.php" class="nav-link" style="background-color: rgba(0,255,0,0.3);">Admission</a></li>
                <li class="dropdown nav-item">
                    <a href="#" data-toggle="dropdown" class="dropdown-toggle nav-link pl-0" style="background-color: rgba(0,0,255,0.3);">General Info</a>
                    <ul class="dropdown-menu">
                        <li class="nav-item"><a href="school-particulars.php">School Particulars</a></li>
                        <li class="nav-item"><a href="school-managing-committee.php">School Managing Committee</a></li>
                        <li class="nav-item"><a href="cash.php">Committee For Anti Sexual Harrasment</a></li>
                        <li class="nav-item"><a href="transport.php">Transport Commettee</a></li>
                        <li class="nav-item"><a href="pta.php">Parents Teacher Association</a></li>
                        <li class="nav-item"><a href="staff-list.php">Staff List</a></li>
                        <li class="nav-item"><a href="tc-leave-record.php">Tc Leave Record</a></li>
                        <li class="nav-item"><a href="mandatory-disclosures.php">Mandatory Disclosures</a></li>
                        <li class="nav-item"><a href="fees-structure.php">School Fees Structure</a></li>                 
                    </ul>
                </li>
	        	<li class="nav-item"><a href="gallery.php" class="nav-link" style="background-color: rgba(39,0,51,0.3);">Gallery</a></li>	        	
	            <li class="nav-item"><a href="contact.php" class="nav-link" style="background-color: rgba(139,0,255,0.3);">Contact</a></li>
	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->