// JavaScript Document
var elMsg = document.getElementById('feedback'); // Get feedback element
var elUsername = document.getElementById('username'); // Get username input
function checkUsername(minLength)
{ // Declare function
	if (elUsername.value.length < minLength)
	{ // If username too short
		elMsg.innerHTML = 'Username must be ' + minLength + ' characters or more'; // Set msg
	}
	else
	{ // Otherwise
		elMsg.innerHTML = ''; // Clear message
	}
}
elUsername.addEventListener('blur', function(){
	checkUsername(5);
	}, false);
