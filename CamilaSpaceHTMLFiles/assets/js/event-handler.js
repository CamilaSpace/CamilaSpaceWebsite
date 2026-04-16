// JavaScript Document
var elunFeedback = document.getElementById('unfeedback'); // Get feedback element
var elpwFeedback =  document.getElementById('pwfeedback');
var elageFeedback = document.getElementById('agefeedback');
var elemailFeedback = document.getElementById('emailfeedback');

var elEmail = document.getElementById('Email');
var elEmailGroup = document.getElementById('emailGroup');

var elAge = document.getElementById('Valid Age');
var elAgeGroup = document.getElementById('ageGroup');

var elUsername = document.getElementById('Username'); // Get username input
var elunGroup = document.getElementById('unGroup');

var elPwd = document.getElementById('Password');
var elpwGroup =  document.getElementById('pwGroup');
//var input = document.getElementById('input');

function checkInput(minLength, input, group, feedback)
{ // Declare function
	if (input.value.length < minLength)
	{ // If username too short
		group.classList.add('has-error');
		feedback.innerHTML = input.id + ' must be ' + minLength + ' characters or more'; // Set msg
	}
	else
	{ // Otherwise
		feedback.innerHTML = ''; // Clear message
		group.classList.remove('has-error');
		group.classList.add('has-success');
	}
}

elUsername.addEventListener('blur', function(){
	checkInput(5, elUsername, elunGroup, elunFeedback); 
	}, false);

elPwd.addEventListener('blur', function(){
	checkInput(8, elPwd, elpwGroup, elpwFeedback); 
	},false);

elAge.addEventListener('blur', function(){
	checkInput(1, elAge, elAgeGroup, elageFeedback); 
	},false);

elEmail.addEventListener('blur', function(){
	checkInput(11, elEmail, elEmailGroup, elemailFeedback); 
	},false);

