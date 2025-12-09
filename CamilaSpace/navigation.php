<?php

switch($page)
	{
	case "home.php":
		echo'
		<li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
		<li class="nav-item"><a href="index.php?page=work" class="nav-link">Work</a></li>
		<li class="nav-item"><a href="index.php?page=school" class="nav-link">School</a></li> 
		<li class="nav-item"><a href="index.php?page=hobbies" class="nav-link" >Hobbies</a></li>
		<li class="nav-item"><a href="index.php?page=contacts" class="nav-link">Contacts</a></li>';
	break;
	
	case "work.php":
		echo'
		<li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
		<li class="nav-item active"><a href="index.php?page=work" class="nav-link">Work</a></li>
		<li class="nav-item"><a href="index.php?page=school" class="nav-link">School</a></li> 
		<li class="nav-item"><a href="index.php?page=hobbies" class="nav-link" >Hobbies</a></li>
		<li class="nav-item"><a href="index.php?page=contacts" class="nav-link">Contacts</a></li>';
		break;
		
	case "school.php":
		echo'
		<li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
		<li class="nav-item"><a href="index.php?page=work" class="nav-link">Work</a></li>
		<li class="nav-item active"><a href="index.php?page=school" class="nav-link">School</a></li> 
		<li class="nav-item"><a href="index.php?page=hobbies" class="nav-link" >Hobbies</a></li>
		<li class="nav-item"><a href="index.php?page=contacts" class="nav-link">Contacts</a></li>';
		break;

	case "hobbies.php":
		echo'
		<li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
		<li class="nav-item"><a href="index.php?page=work" class="nav-link">Work</a></li>
		<li class="nav-item"><a href="index.php?page=school" class="nav-link">School</a></li> 
		<li class="nav-item active"><a href="index.php?page=hobbies" class="nav-link" >Hobbies</a></li>
		<li class="nav-item"><a href="index.php?page=contacts" class="nav-link">Contacts</a></li>';
		break;

	case "contacts.php":
		echo'
		<li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
		<li class="nav-item"><a href="index.php?page=work" class="nav-link">Work</a></li>
		<li class="nav-item"><a href="index.php?page=school" class="nav-link">School</a></li> 
		<li class="nav-item"><a href="index.php?page=hobbies" class="nav-link" >Hobbies</a></li>
		<li class="nav-item active"><a href="index.php?page=contacts" class="nav-link">Contacts</a></li>';
		break;
}

?>
	