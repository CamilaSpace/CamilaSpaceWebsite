<?php
session_start();
include("functions.php");

?>


<!-- Contact Forms-->
<!--
<section class="testimony-section">
	<div class="container">
		<div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 text-center heading-section">
            <h2 class="mb-4">Contact Information</h2>
			</div>
		</div>
	</div>
-->

		<?php 
			if(!isset($_POST['submit']))
			{
				echo '<div class="row justify-content-center mb-5 pb-3">
					<h3>Please fill out the contact form:</h3>
				</div>
				<div class="row justify-content-center mb-5 pb-3">';

				echo '<form method="post" action="">';
				
				if(isset($_GET['error']) && strstr($_GET['error'], "fnNull")) 
				{ //error state
					nullError('firstName', 'fnData', 'First Name');
				}
				elseif(isset($_GET['error']) && strstr($_GET['error'], "fnInvalidChar")){ 
					echo '<div class="form-group has-error" id="fnGroup">';
					echo '<label class="control-label">First Name:</label>';
					echo '<input type="text" name="firstName" class="form-control" value="'.$_SESSION['fnData'].'">';
					echo '<span class="help-block" id="fnfeedback"> First name contains invalid characters! </span>';
					echo '</div>';
				}
				else 
				{  //non error state
					if(isset($_SESSION['fnData'])) //previous data success state
					{
					nonErrorState('firstName','fnData', 'First Name', 'fnFeedback'); 
					}
					else
					{ //default state
					defaultState('firstName','fnData', 'First Name', 'fnFeedback');
					}
				}
		
				if(isset($_GET['error']) && strstr($_GET['error'], "lnNull"))
				{ //error state
					nullError('lastName', 'lnData', 'Last Name');
				}
				elseif(isset($_GET['error']) && strstr($_GET['error'], "lnInvalidChar")){
					echo '<div class="form-group has-error">';
					echo '<label class="control-label">Last Name:</label>';
					echo '<input type="text" name="lastName" class="form-control" value="'.$_SESSION['lnData'].'">';
					echo '<span class="help-block" id="lnfeedback"> Last name contains invalid characters! </span>';
					echo '</div>';
				}
				else
				{ //default state
					if(isset($_SESSION['lnData'])) //previous data success state
					{
					nonErrorState('lastName','lnData', 'Last Name', 'lnFeedback');
					}
					else
					{ 
					defaultState('lastName','lnData', 'Last Name', 'lnFeedback');
					
					}
				}
				
				if(isset($_GET['error']) && strstr($_GET['error'], "emailNull"))
				{ //error state
					nullError('email', 'emailData', 'Email');
				}
			elseif(isset($_GET['error']) && strstr($_GET['error'], "emailInvalidFormat")){
					echo '<div class="form-group has-error">';
					echo '<label class="control-label">Email:</label>';
					echo '<input type="text" name="email" class="form-control" value="'.$_SESSION['emailData'].'">';
					echo '<span class="help-block" id="emailfeedback"> Email must be in email format! </span>';
					echo '</div>';
				}else
				{ //default state
					if(isset($_SESSION['lnData'])) //previous data success state
					{
					nonErrorState('email','emailData', 'Email', 'emailFeedback');
					}
					else
					{ 
					defaultState('email','emailData', 'Email', 'emailFeedback');
					
					}
				}
				
				if(isset($_GET['error']) && strstr($_GET['error'], "unNull"))
				{ //error state
					nullError('username', 'unData', 'Username');
				
				}else
				{ //default state
					if(isset($_SESSION['unData'])) //previous data success state
					{
					nonErrorState('username','unData', 'Username', 'unFeedback');
					}
					else
					{ 
					defaultState('username','unData', 'Username', 'unFeedback');
					
					}
				}
				
				if(isset($_GET['error']) && strstr($_GET['error'], "pwNull"))
				{ //error state
					nullError('password', 'pwData', 'Password');
			
				}
				else
				{ //default state
					if(isset($_SESSION['pwData'])) //previous data success state
					{
					nonErrorState('password','pwData', 'Password', 'pwFeedback');
					}
					else
					{ 
					defaultState('password','pwData', 'Password', 'pwFeedback');
					
					}
				}
				
				if(isset($_GET['error']) && strstr($_GET['error'], "phoneNull"))
				{ //error state
					nullError('phone', 'phoneData', 'Phone');
				}
				elseif(isset($_GET['error']) && strstr($_GET['error'], "phoneInvalidFormat")){
					echo '<div class="form-group has-error">';
					echo '<label class="control-label">Phone:</label>';
					echo '<input type="text" name="phone" class="form-control" value="'.$_SESSION['phoneData'].'">';
					echo '<span class="help-block" id="phonefeedback"> Phone # must be only numbers, no parenthesis or dashes () -! </span>';
					echo '</div>';
					}
					else
					{ //default state
					if(isset($_SESSION['phoneData'])) //previous data success state
					{
					nonErrorState('phone','phoneData', 'Phone', 'phoneFeedback');
					}
					else{
					defaultState('phone','phoneData', 'Phone', 'phoneFeedback');
					
					}
				}
				
				if(isset($_GET['error']) && strstr($_GET['error'], "commentsNull"))
				{ //error state
					nullError('comments', 'commentsData', 'Comments');
			
				}else
				{ //default state
					if(isset($_SESSION['commentsData'])) //previous data success state
					{
					nonErrorState('comments','commentsData', 'Comments', 'commentsFeedback');
					}
					else
					{ 
					defaultState('comments','commentsData', 'Comments', 'commentsFeedback');
					
					}
				}

				echo '<hr>';

				echo '<div class="form-group">';
				echo '<button type="submit" name="submit" value="submit" class="btn btn-success">Submit</button>';
				echo '</div>';

				echo '</form>';

				}
			else
			{
				$errors=""; //string to contain errors
				$firstName = $_POST['firstName'];
				$_SESSION['fnData']=$firstName;
				if($firstName == NULL)
					$errors.="fnNull";
					
				elseif (!preg_match("/^[a-zA-Z-' ]*$/",$firstName)) {
				  $errors.= "fnInvalidChar";
				}
				
				$lastName = $_POST['lastName'];
				$_SESSION['lnData']=$lastName;
				if($lastName == NULL)
					$errors.="lnNull";
				elseif (!preg_match("/^[a-zA-Z-' ]*$/",$lastName)) {
				  $errors.= "lnInvalidChar";
				}
				
				$email = $_POST['email'];
				$_SESSION['emailData']=$email;
				if($email == NULL)
					$errors.="emailNull";
				elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				  $errors.= "emailInvalidFormat";
				}
				
				
				$username = $_POST['username']; //can have any characters
				$_SESSION['unData']=$username;
				if($username == NULL)
					$errors.="unNull";
				
				$password = $_POST['password']; //any characters
				$_SESSION['pwData']=$password;
				if($password == NULL)
					$errors.="pwNull";
				
				$phone = $_POST['phone'];
				$_SESSION['phoneData']=$phone;
				if($phone == NULL)
					$errors.="phoneNull"; //needs to be only digits
				//var validPhoneRegex = /^[0-9]+$/;
				elseif (!preg_match("/^[0-9]+$/",$phone)) {
				  $errors.= "phoneInvalidFormat";
				}
				
				$comments = $_POST['comments'];
				$_SESSION['commentsData']=$comments;
				if($comments == NULL)
					$errors.="commentsNull";
				
				if($errors!='')
					redirect("contacts.php?error=$errors");
			}
			
	session_unset();
	
	
		?>

