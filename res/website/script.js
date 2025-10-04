// For responsive navigation

document.getElementById("check").addEventListener("change", function () {
    const nav = document.querySelector("nav ul");
    if (this.checked) {
        nav.style.left = "0";
    } else {
        nav.style.left = "-100%";
    }
});

// for login validation
function loginValidate(){
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;

    if(email == "")
    {
        alert("Please fill Email!!");
        return false;
    }

    var emailPattern = /^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,3}$/;
    if(!emailPattern.test(email))
    {
        alert("Email format is example@gmail.com");
        return false;
    }
    if(password == "")
    {
        alert("Please fill password");
        return false;
    }
    return true;
}

// for changing password validation
function emailValidate(){
    var email = document.getElementById("email").value;

    if(email == "")
    {
        alert("Please fill Email!!");
        return false;
    }

    var emailPattern = /^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,3}$/;
    if(!emailPattern.test(email))
    {
        alert("Email format is example@gmail.com");
        return false;
    }
    return true;
}

// Toggle password visible
var pwd = document.getElementById("password");
var eyeicon = document.getElementById("eyeicon");

eyeicon.addEventListener('click', ()=>{
    if(pwd.type == "password")
    {
        pwd.type = "text";
        eyeicon.setAttribute("name", "eye-off-outline");
    }else{
        pwd.type = "password";
        eyeicon.setAttribute("name", "eye-outline");
    }
})

// Toggle confirm password visible
var con_pwd = document.getElementById("confirm-password");
var con_eyeicon = document.getElementById("confirm-eyeicon");

con_eyeicon.addEventListener('click', ()=>{
    if(con_pwd.type == "password")
    {
        con_pwd.type = "text";
        con_eyeicon.setAttribute("name", "eye-off-outline");
    }else{
        con_pwd.type = "password";
        con_eyeicon.setAttribute("name", "eye-outline");
    }
})


//password validation

function passwordValidate() {
    var pwd = document.getElementById("password").value;
    var con_pwd = document.getElementById("confirm-password").value;

    if(pwd == "") {
        alert("Please fill Password!!");
        return false;
    }
    var pwdPattern = /.{8,}/;
    if(!pwdPattern.test(pwd))
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--radical-red);'>Password length must be at least 8.</p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--radical-red);'></p>";
        return false;
    }
    else
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--radical-red);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--radical-red);'></p>";
    }
    if(con_pwd == "") {
        alert("Please fill Confirm Password");
        return false;
    }
    if(pwd != con_pwd) {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--radical-red);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--radical-red);'>Passwords do not match.</p>";
        return false;
    }
    else
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--radical-red);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--radical-red);'></p>";
    }
    return true;
}
