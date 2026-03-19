const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");

password.addEventListener("input", validatePassword);
confirmPassword.addEventListener("input", checkMatch);

function validatePassword(){

	let value = password.value;
	let score = 0;

	let hasUpper = /[A-Z]/.test(value);
	let hasLower = /[a-z]/.test(value);
	let hasNumber = /[0-9]/.test(value);
	let hasSpecial = /[^A-Za-z0-9]/.test(value);

	updateRule("length", value.length >= 8);
	updateRule("upper", hasUpper);
	updateRule("lower", hasLower);
	updateRule("number", hasNumber);
	updateRule("special", hasSpecial);

	if(value.length >= 8) score += 2;
	if(hasUpper) score++;
	if(hasLower) score++;
	if(hasNumber) score++;
	if(hasSpecial) score += 2;

	updateStrength(score);
}

function updateRule(id, valid){

	let element = document.getElementById(id);

	if(valid){
		element.innerHTML = "✔ " + element.innerText.substring(2);
		element.style.color = "green";
	}else{
		element.innerHTML = "❌ " + element.innerText.substring(2);
		element.style.color = "red";
	}

}

function updateStrength(score){

	let bar = document.getElementById("strengthBar");
	let text = document.getElementById("strengthText");

	if(score <= 2){
		bar.style.width="20%";
		bar.style.background="red";
		text.innerHTML="Very Weak Password";
	}
	else if(score <= 4){
		bar.style.width="40%";
		bar.style.background="orange";
		text.innerHTML="Weak Password";
	}
	else if(score <= 6){
		bar.style.width="70%";
		bar.style.background="gold";
		text.innerHTML="Medium Password";
	}
	else{
		bar.style.width="100%";
		bar.style.background="green";
		text.innerHTML="Strong Password";
	}
}

function checkMatch(){

	let message = document.getElementById("matchMessage");

	if(confirmPassword.value === ""){
		message.innerHTML="";
		return;
	}

	if(password.value === confirmPassword.value){
		message.innerHTML="✔ Passwords match";
		message.style.color="green";
	}else{
		message.innerHTML="❌ Passwords do not match";
		message.style.color="red";
	}

}