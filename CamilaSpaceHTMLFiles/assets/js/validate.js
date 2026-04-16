// JavaScript Document
var elfnFeedback = document.getElementById('fnfeedback');
var ellnFeedback = document.getElementById('lnfeedback')
var elunFeedback = document.getElementById('unfeedback');// Get feedback element
var elpwFeedback =  document.getElementById('pwfeedback');
var elemailFeedback = document.getElementById('emailfeedback');
var elphoneFeedback = document.getElementById('phonefeedback');
var elcommentsFeedback = document.getElementById('commentsfeedback');


var elemail = document.getElementById('Email');
var elEmailGroup = document.getElementById('emailGroup');
var validRegex = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|.(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

var validPhoneRegex = /^[0-9]+$/;
var elPhone = document.getElementById('Phone');
var elPhoneGroup = document.getElementById('phoneGroup');

var elcomments = document.getElementById('Comments');
var elCommentsGroup = document.getElementById('commentsGroup');

var elUsername = document.getElementById('Username'); // Get username input
var elunGroup = document.getElementById('unGroup');

var elPwd = document.getElementById('Password');
var elpwGroup =  document.getElementById('pwGroup');

var validNameRegex = /^[a-zA-Z-']+$/;
var elfirstName = document.getElementById('First name');
var elfnGroup = document.getElementById('fnGroup');

var ellastName = document.getElementById('Last name');
var ellnGroup = document.getElementById('lnGroup');
//var input = document.getElementById('input');

function enableInput(div){
	var nextEl = document.getElementById(div);
	nextEl.classList.remove('hide');
}
function disableInput(div){
	var currentInput = document.getElementById(div);
	currentInput.disabled = true;
}

function checkInput(minLength, input, group, inputString, feedback, nextInput) //done for username and password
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
		disableInput(inputString);
		enableInput(nextInput);
	}
}

function checkNameInput(input, group, inputString, feedback, nextInput) //need to exclude numbers
{ // Declare function
	if ((input.value.length < 2 || (!validNameRegex.test(input.value))))
	{ // If username too short
		group.classList.add('has-error');
		feedback.innerHTML = input.id + ' must be ' + 2 + ' characters or more and not contain numbers'; // Set msg
	}
	else
	{ // Otherwise
		feedback.innerHTML = ''; // Clear message
		group.classList.remove('has-error');
		group.classList.add('has-success');
		disableInput(inputString);
		enableInput(nextInput);
	}
}

function checkEmailInput(input, group, inputString, feedback, nextInput){ //done
	if(!(validRegex.test(input.value))){
		group.classList.add('has-error');
		feedback.innerHTML = 'Must be a valid email'; // Set msg
	}
	else{
		feedback.innerHTML = ''; // Clear message
		group.classList.remove('has-error');
		group.classList.add('has-success');
		disableInput(inputString);
		enableInput(nextInput);
	}
}

function checkCommentsInput(input, group, inputString, feedback) //done
{ // Declare function
	if (input.value.length < 1)
	{ // If username too short
		group.classList.add('has-error');
		feedback.innerHTML = input.id + ' must be at least one character'; // Set msg
	}
	else
	{ // Otherwise
		feedback.innerHTML = ''; // Clear message
		group.classList.remove('has-error');
		group.classList.add('has-success');
		disableInput(inputString);
		//enableInput(nextInput);
	}
}

function checkPhoneInput(input, group, inputString, feedback, nextInput) //need valid phone regex
{ // Declare function
	if ((input.value.length < 10) || (!validPhoneRegex.test(input.value)))
	{ // If username too short
		group.classList.add('has-error');
		feedback.innerHTML = input.id + ' must be at valid phone number, no hyphens or parenthesis'; // Set msg
	}
	else
	{ // Otherwise
		feedback.innerHTML = ''; // Clear message
		group.classList.remove('has-error');
		group.classList.add('has-success');
		disableInput(inputString);
		enableInput(nextInput);
	}
}

elfirstName.addEventListener('blur', function(){
	checkNameInput(elfirstName, elfnGroup, 'First name', elfnFeedback, 'lnGroup');
}, false);

ellastName.addEventListener('blur', function(){
	checkNameInput(ellastName, ellnGroup, 'Last name', ellnFeedback, 'emailGroup');
}, false);

elemail.addEventListener('blur', function(){
	checkEmailInput(elemail, elEmailGroup, 'Email', elemailFeedback, 'unGroup');
}, false);

elUsername.addEventListener('blur', function(){
	checkInput(6, elUsername, elunGroup, 'Username', elunFeedback, 'pwGroup'); 
	}, false);

elPwd.addEventListener('blur', function(){
	checkInput(6, elPwd, elpwGroup, 'Password', elpwFeedback, 'phoneGroup'); 
	},false);

elPhone.addEventListener('blur', function(){
	checkPhoneInput(elPhone, elPhoneGroup, 'Phone', elphoneFeedback, 'commentsGroup');
}, false);

elcomments.addEventListener('blur', function(){
	checkCommentsInput(elcomments, elCommentsGroup, 'Comments', elcommentsFeedback);
}, false);



//elEmail.addEventListener('blur', function(){
//	checkInput(11, elEmail, elEmailGroup, elemailFeedback); 
//	},false);

