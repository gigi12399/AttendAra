const sideMenu = document.querySelector('aside');
const menuBtn = document.querySelector('#menu_bar');
const closeBtn = document.querySelector('#close_btn');

const themeToggle = document.querySelector('.theme-toggler');
const logoLetter = document.querySelector('.top .logo h2');
const lightIcon = document.querySelector('.theme-toggler #lightIcon');
const date = document.querySelector('.contentContainer .title .date input');

menuBtn.addEventListener('click', ()=>{
    sideMenu.style.display = "block"
})

closeBtn.addEventListener('click', ()=>{
    sideMenu.style.display = "none"
})

themeToggle.addEventListener('click', ()=>{
    document.body.classList.toggle('dark-theme-variables')
    date.classList.toggle('darkModeBackground')
    logoLetter.classList.toggle('darkMode');
    lightIcon.classList.toggle('darkMode');
    themeToggle.querySelector('span:nth-child(1)').classList.toggle('active')
    themeToggle.querySelector('span:nth-child(2)').classList.toggle('active')
})

const dashboard = document.querySelector("#dashboard");
const content = document.querySelector(".content");

if(!dashboard.classList.contains("active"))
{
    content.style.gridTemplateColumns = "repeat(1,1fr)"
}

document.addEventListener("DOMContentLoaded", function () {

    // Toggle password visible
    var pwd = document.getElementById("password");
    var eyeicon = document.getElementById("eyeicon");

    eyeicon.addEventListener('click', ()=>{
        if(pwd.type == "password")
        {
            pwd.type = "text";
            eyeicon.innerText = "visibility_off";
        }else{
            pwd.type = "password";
            eyeicon.innerText = "visibility";
        }
    })
})

document.addEventListener("DOMContentLoaded", function () {
    // Toggle confirm password visible
    var con_pwd = document.getElementById("confirm-password");
    var con_eyeicon = document.getElementById("confirm-eyeicon");

    con_eyeicon.addEventListener('click', ()=>{
        if(con_pwd.type == "password")
        {
            con_pwd.type = "text";
            con_eyeicon.innerText = "visibility_off";
        }else{
            con_pwd.type = "password";
            con_eyeicon.innerText = "visibility";
        }
    })
})

//insert validation

function insertValidate() {
    var email = document.getElementById("email").value;
    var pwd = document.getElementById("password").value;
    var con_pwd = document.getElementById("confirm-password").value;

    if(email == "")
    {
        alert("Please fill email");
        return false;
    }
    var emailPattern = /^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,3}$/;
    if(!emailPattern.test(email))
    {
        alert("Email format is example@gmail.com");
        return false;
    }
    if(pwd == "") {
        alert("Please fill Password!!");
        return false;
    }
    var pwdPattern = /.{8,}/;
    if(!pwdPattern.test(pwd))
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--clr-danger);'>Password length must be at least 8.</p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--clr-danger);'></p>";
        return false;
    }
    else
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--clr-danger);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--clr-danger);'></p>";
    }
    if(con_pwd == "") {
        alert("Please fill Confirm Password");
        return false;
    }
    if(pwd != con_pwd) {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--clr-danger);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--clr-danger);'>Passwords do not match.</p>";
        return false;
    }
    else
    {
        document.getElementById("pwd-length").innerHTML = "<p style='color: var(--clr-danger);'></p>";
        document.getElementById("pwd-error").innerHTML = "<p style='color: var(--clr-danger);'></p>";
    }
    return true;
}

// update validation
function editValidate() {
    var email = document.getElementById("email").value;

    if(email == "")
    {
        alert("Please fill email");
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

// insert validation for class
function classValidate()
{
    var subject = document.getElementById("subject").value;
    var session = document.getElementById("session").value;
    var teacher = document.getElementById("teacher").value;
    var duration = document.getElementById("duration").value;

    if(subject == "")
    {
        alert("Please Choose Subject!!");
        return false;
    }
    if(session == "")
    {
        alert("Please Enter Session!!");
        return false;
    }
    if(teacher == "")
    {
        alert("Please Choose Teacher!!");
        return false;
    }
    if(duration == "")
    {
        alert("Please Enter duration!!");
        return false;
    }
    return true;
}

// insert validation for enrollment
function enrollmentValidate()
{
    var classID = document.getElementById("class").value;
    var student = document.getElementById("student").value;
    var enrollDate = document.getElementById("enrollDate").value;

    if(classID == "")
    {
        alert("Please Choose Class!!");
        return false;
    }
    if(student == "")
    {
        alert("Please Choose Student!!");
        return false;
    }
    if(enrollDate == "")
    {
        alert("Please Choose Enrollment Date!!");
        return false;
    }
    return true;
}

// search validation
function searchValidation()
{
    const searchType = document.getElementById("searchType").value;
    const searchText = document.getElementById("searchText").value.trim();
    const searchDate = document.getElementById("searchDate").value;

    if(searchType == "")
    {
        alert("Please Choose Search Type!!");
        return false;
    }
    if(searchText == "")
    {
        alert("Please Enter Data!!");
        return false;
    }
    return true;
}

// search validation
function searchValidation2()
{
    const searchType = document.getElementById("searchType").value;
    const searchText = document.getElementById("searchText").value.trim();
    const searchDate = document.getElementById("searchDate").value;
    const searchBySubject = document.getElementById("searchBySubject").value;
    const searchByTeacher = document.getElementById("searchByTeacher").value;

    if(searchType == "" && searchBySubject == "" && searchByTeacher == "")
    {
        alert("Please Choose Search Type!!");
        return false;
    }
    if(searchType != "" && searchText == "" && searchDate == "")
    {
        alert("Please Enter Data!!");
        return false;
    }
    return true;
}

// search validation
function searchValidation3()
{
    const searchType = document.getElementById("searchType").value;
    const searchText = document.getElementById("searchText").value.trim();
    const searchDate = document.getElementById("searchDate").value;
    const searchBySemester = document.getElementById("searchBySemester").value;
    const searchBySubject = document.getElementById("searchBySubject").value;
    const searchByTeacher = document.getElementById("searchByTeacher").value;

    if(searchType == "" && searchBySubject == "" && searchByTeacher == "")
    {
        alert("Please Choose Search Type!!");
        return false;
    }
    if(searchType != "" && searchText == "" && searchDate == "" && searchBySemester == "")
    {
        alert("Please Enter Data!!");
        return false;
    }
    return true;
}

// subject validation
function subjectValidate()
{
    const subjectCode = document.getElementById("subjectCode").value;
    const subjectName = document.getElementById("subjectName").value;

    if(subjectCode == "")
    {
        alert("Please Enter Subject Code!!");
        return false;
    }
    if(subjectName == "")
    {
        alert("Please Enter Subject!!");
        return false;
    }
    return true;
}

// semester validation
function semesterValidate()
{
    const semester = document.getElementById("semester").value;

    if(semester == "")
    {
        alert("Please Enter Semester Name!!");
        return false;
    }
    return true;
}

document.addEventListener("DOMContentLoaded", function () {
    // Toggle search input field
    const type = document.getElementById("searchType");
    const text = document.getElementById("searchText");
    const searchDate = document.getElementById("searchDate");
    const searchBySemester = document.getElementById("searchBySemester");

    type.addEventListener("change", ()=>{
        if(type.value === "startDate" || type.value === "endDate"){
            if(!searchDate.classList.contains("visible"))
            {
                searchDate.classList.remove("invisible");
                searchDate.classList.add("visible");
                if(text.classList.contains("visible"))
                {
                    text.classList.remove("visible");
                    text.classList.add("invisible");
                }
                if(searchBySemester.classList.contains("visible"))
                {
                    searchBySemester.classList.remove("visible");
                    searchBySemester.classList.add("invisible");
                }
            }
        }else if(type.value === "semesterID"){
            if(!searchBySemester.classList.contains("visible"))
            {
                searchBySemester.classList.remove("invisible");
                searchBySemester.classList.add("visible");
                if(text.classList.contains("visible"))
                {
                    text.classList.remove("visible");
                    text.classList.add("invisible");
                }
                if(searchDate.classList.contains("visible"))
                {
                    searchDate.classList.remove("visible");
                    searchDate.classList.add("invisible");
                }
            }
        }
        else{
            if(!text.classList.contains("visible"))
            {
                text.classList.remove("invisible");
                text.classList.add("visible");
                if(searchDate.classList.contains("visible"))
                {
                    searchDate.classList.remove("visible");
                    searchDate.classList.add("invisible");
                }
                if(searchBySemester.classList.contains("visible"))
                {
                    searchBySemester.classList.remove("visible");
                    searchBySemester.classList.add("invisible");
                }
            }
        }
    });
})

// attendance noti
document.addEventListener("DOMContentLoaded", function () {
    const noti_count = document.getElementById("noti_count");
    const noti_role = noti_count.dataset.notificationrole;
    const noti_role_id = noti_count.dataset.notificationroleid;

    function notify_me(){
        fetch("ajaxManage.php", {
            method: "POST",
                headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "noti_role=" + noti_role + "&noti_role_id=" + noti_role_id
        })
        .then(response => response.json())
        .then(notiCountData =>{
            //alert(JSON.stringify(notiCountData))
            noti_count.innerHTML = notiCountData[0].totalNoti;
            
        })
        .catch(error => {
            alert("OOPS!");
            console.error("Fetch error:", error);
        });
    }

    window.onload = ()=> {
        notify_me();

        setInterval(() => {
            notify_me();

        }, 8000);
    }
})








