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

// search validation
function searchValidation()
{
    const searchType = document.getElementById("searchType").value;
    const searchText = document.getElementById("searchText").value.trim();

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

    if(searchType == "" && searchBySubject == "")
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
    const searchByClass = document.getElementById("searchByClass").value;

    if(searchType == "" && searchByClass == "")
    {
        alert("Please Choose Search Type!!");
        return false;
    }
    if(searchType != "" && searchByClass != "")
    {
        alert("Please search with only one type!!");
        return false;
    }
    if(searchType != "" && searchText == "")
    {
        alert("Please Enter Data!!");
        return false;
    }
    return true;
}

// search validation
function searchValidation4()
{
    const searchType = document.getElementById("searchType").value;
    const searchText = document.getElementById("searchText").value.trim();
    const searchDate = document.getElementById("searchDate").value;
    const searchBySemester = document.getElementById("searchBySemester").value;
    const searchBySubject = document.getElementById("searchBySubject").value;

    if(searchType == "" && searchBySubject == "")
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

document.addEventListener("DOMContentLoaded", function () {
    // Toggle search input field
    const generateUploadToken = document.getElementById("generateUploadToken");
    const downloadQR = document.getElementById("downloadQR");

    generateUploadToken.addEventListener("click", ()=>{
        if(generateUploadToken.classList.contains("visible")){
            generateUploadToken.classList.remove("visible");
            generateUploadToken.classList.add("invisible");
            downloadQR.classList.remove("invisible");
            downloadQR.classList.add("visible");
        }
    })

    downloadQR.addEventListener("click", ()=>{
        if(downloadQR.classList.contains("visible")){
            downloadQR.classList.remove("visible");
            downloadQR.classList.add("invisible");
            generateUploadToken.classList.remove("invisible");
            generateUploadToken.classList.add("visible");
        }
    })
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
