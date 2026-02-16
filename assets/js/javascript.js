
function mouseOut(id){
    const el = document.getElementById(id);
    el.style.backgroundColor = "pink";
}

function mouseIn(id){
    const el = document.getElementById(id);
    el.style.backgroundColor = "lightgreen";
}

let nameValid = false;
let emailValid = false;
let passValid = false;
let phoneValid = false;
let usernameValid = false;


function nameValidation(id){
    const val = document.getElementById(id).value.trim();
    const err = document.getElementById(id + "_error");
    const nameReg = /^[A-Za-z\s]{3,20}$/;

    if(val === ""){
        err.innerText = "Required!";
        nameValid = false;
    }else if(!nameReg.test(val)){
        err.innerText = "Only letters (3-20)!";
        nameValid = false;
    }else{
        err.innerText= "";
        nameValid = true;
    }
    checkButtonState();
}

function emailValidation(id){
    const val = document.getElementById(id).value.trim();
    const err = document.getElementById(id + "_error");
    const emailReg = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[A-Za-z]{2,}$/;

    if(val === ""){
        err.innerText = "Required!";
        emailValid = false;
    }else if(!emailReg.test(val)){
        err.innerText = "Invalid email!";
        emailValid = false;
    }else{
        err.innerText = "";
        emailValid = true;
    }
    checkButtonState();
}


function phoneValidation(id){
    const val = document.getElementById(id).value.trim();
    const err = document.getElementById(id + "_error");
    const phoneReg = /^(\+2519\d{8}|09\d{8})$/;

    if(val === ""){
        err.innerText = "Required!";
        phoneValid = false;
    }else if(!phoneReg.test(val)){
        err.innerText = "Invalid number!";
        phoneValid = false;
    }else{
        err.innerText = "";
        phoneValid = true;
    }
    checkButtonState();
}


function usernameValidation(id){
    const val = document.getElementById(id).value.trim();
    const err = document.getElementById(id + "_error");
    const userReg = /^[a-zA-Z][a-zA-Z0-9_]{2,14}$/;

    if(val === ""){
        err.innerHTML = "<img src='unchecked.gif'/> Required!";
        usernameValid = false;
    }else if(!userReg.test(val)){
        err.innerHTML = "<img src='unchecked.gif'/> 3–15 chars!";
        usernameValid = false;
    }else{
        err.innerHTML = "<img src='checked.gif'/>";
        usernameValid = true;
    }
    checkButtonState();
}

function passwordValidation(id){
    const val = document.getElementById(id).value.trim();
    const err = document.getElementById(id + "_error");
    const passReg = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{6,}$/;

    if(val === ""){
        err.innerText = "Required!";
        passValid = false;
    }else if(!passReg.test(val)){
        err.innerText= "Weak password!";
        passValid = false;
    }else{
        err.innerText = "";
        passValid = true;
    }
    checkButtonState();
}

function checkButtonState(){
    const btn= document.getElementById("registerbtn");
    if(firstnameValid && emailValid && usernameValid && passValid && confirmValid && phoneValid){
        btn.disabled=false;

    }else{
        btn.disabled=true;
    }
    checkButtonState();
}

