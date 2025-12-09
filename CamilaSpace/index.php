<?php
if(isset($_GET['page']))
  {
	 $page = $_GET['page'].".php"; //get current page requested
  }
  else{
	$page="home.php";
	}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Welcome to Camila's homepage</title>
<link href="assets/css/bootstrap.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">

	
<!--This is for the Cloud Management Template-->
<link href="https://fonts.googleapis.com/css?family=Work+Sans:300,400,500,600,700" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="assets/css/animate.css">

<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
<link rel="stylesheet" href="assets/css/magnific-popup.css">

<link rel="stylesheet" href="assets/css/flaticon.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>

	
<body>
	
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="#">Camila's Space!</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">

	          	<?php
					include("navigation.php");
				?>

	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
	
  <!-- Introduction Area-->
	<section class="ftco-section services-section bg-light">
		<div class="container">
  	<?php
		  include($page);
	?>
		  
		</div>
    </section>


  <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-12 text-center">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Camila's Space</h2>
              <p>This is my website. I hope you like it!</p>
            </div>
          </div>
        </div>
		 </div>
        <div class="row">
          <div class="col-md-12 text-center">

            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
          </div>
        </div>
      
    </footer>
</body>
</html>