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
	      <a class="navbar-brand" href="index.php">Camila's Space!</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="work.php" class="nav-link">Work</a></li>
	          <li class="nav-item"><a href="school.php" class="nav-link">School</a></li>
	          <li class="nav-item"><a href="hobbies.php" class="nav-link" >Hobbies</a></li>
	          <li class="nav-item"><a href="contacts.php" class="nav-link">Contacts</a></li>
	         <!-- <li class="nav-item"><a href="contact.html" class="nav-link">Contact</a></li>
	          <li class="nav-item cta"><a href="#" class="nav-link"><span>Get started</span></a></li>-->
	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->

	
  <!-- Introduction Area-->
 <section class="ftco-section services-section bg-light"> 
	 <div class="container"> 
			 <?php 
		 	if(isset($_POST['submit']) && $_POST['submit'] == "submit") 
				{ 
				$firstName = $_POST['firstName']; 
				$lastName = $_POST['lastName']; 
				$email = $_POST['email'];
				$username = $_POST['username'];
				$password = $_POST['password'];
				$phone = $_POST['phone'];
				$comments = $_POST['comments'];
				echo '<h3>Contact Form Data: </h3>'; 
				echo '<div>First Name: ' .$firstName. '</div>'; 
				echo '<div>Last Name: ' .$lastName. '</div>'; 
				echo '<div>Email: ' .$email. '</div>';
				echo '<div>Username: ' .$username. '</div>';
				echo '<div>Password: ' .$password. '</div>'; 
				echo '<div>Comments: ' .$comments. '</div>'; 
				}
		 		else{
					header("Location: contacts.php?msg=Error");
				}
			 	
		 		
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


