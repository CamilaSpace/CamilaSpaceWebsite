//JavaScript Document
var addBtn = document.getElementById('addToList');
var elList = document.getElementById('list');
var counter = document.getElementById('counter');
var newItem = document.getElementById('itemName');
var listItem = document.getElementById('listItem');

//var remove = document.getElementById('list');


function addItem(){
	if(newItem.value.length === 0){ //checking if text is null, button does nothing if so
		return 0;
	}else{
	var newEl, newElText;
		
	newEl = document.createElement('div');
	//newElText = document.createTextNode(newItem.value.length);
	newElText = document.createTextNode(newItem.value);
	
	newEl.appendChild(newElText);
	newEl.classList.add('alert'); //attributes for new element
	newEl.classList.add('alert-info'); //more attributes
	elList.appendChild(newEl); //add new element to parent (list)
	
	newItem.value = '';
	counter.innerHTML++; //update counter
	}
}

function removeItem(){ 
//	newEl = document.getElementById(listItemName.value)
//	newEl.classList.remove('alert'); //attributes for new element
//	newEl.classList.remove('alert-info'); 
//	
	
	//newItem.value = '';
	if(counter.innerHTML === '0'){
		return 0;
	}else{
		counter.innerHTML--; //update counter
	}
	
}

addBtn.addEventListener('click', addItem, false);	
listItem.addEventListener('click', removeItem, false) //, listItem, false);
