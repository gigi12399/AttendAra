/***************************************************************************
 *                          for html part                                  *
 ***************************************************************************/
const targetPercentage = 0.8;

function getSessionHTML(data)
{
    let x = `<div class="sessionContainer">`;

    let i = 0;
    for(i = 0; i < data.length; i++)
    {
        x = x + `<div class="sessionCard" data-classobject='${data[i].classID}'>${data[i].session}</div>`;
    }

    x = x + `</div>`;

    return x;
}

function getAttendanceClassInfoHTML(data)
{
    let x =  `<section class="view-table-container">
                <div class="view-table-header">
                <div class="code-title-area">${data.subjectCode}-${data.subjectName}</div>
                <div class="total-course-day">Total Course:${data.duration} days</div>
                <div class="run-class-area">Run Class: ${data.totalClassAttendance} days</div>`;

    return x;
}

function getAttendanceClassCreatedDateHTML(data, y){
    let x = y + `<div class="ondate-area">
    <select name="createdDate" class="createdDate" id="createdDate">`;

    let i = 0;
    for(i = 0; i < data.length; i++)
    {
        x = x + `<option data-classidincreateddate = '${data[i].classID}' value='${data[i].createdDate}'>${data[i].createdDate}</option>`;
        
    }

    x = x + `</select>
        <span class="material-symbols-sharp icon"> calendar_today </span>
    </div>
    </div>`;
    return x;
}

function getStudentAttendanceHTML(data, y)
{
    let x = y + `<div class="view-table-body">
                <table class="view-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Registered Date</th>
                            <th>Current Attendance</th>
                            <th>Projected Final Attendance</th>
                            <th>Allowed Absence</th>
                            <th>Absence Remaining</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="studentAttendance">`;

    let i = 0;
    for(i = 0; i < data.length; i++){
        let status = data[i].status.toUpperCase();
        let currentAttendance = (parseFloat(data[i].currentPresent) / parseFloat(data[i].totalRunningClass)) * 100;
        let projectedAttendance = ((parseFloat(data[i].totalProjectedClass) - parseFloat(data[i].totalAbsence)) / data[i].totalProjectedClass) * 100;
        let maxAllowedAbsence = parseInt(data[i].totalProjectedClass) - Math.ceil(parseInt(data[i].totalProjectedClass) * targetPercentage);
        let remainingAllowedAbsence = maxAllowedAbsence - parseInt(data[i].totalAbsence);

        x = x + `<tr>
                    <td data-label='ID'>${data[i].studentID}</td>
                    <td data-label='Profile'><img class='tableProfile' src='res/images/student/${data[i].studentID}/${data[i].profile}' alt='Profile'></td>
                    <td data-label='Name'>${data[i].username}</td>
                    <td data-label='Registered Date'>${data[i].registered_at}</td>
                    <td data-label='Current Attendance'>${currentAttendance.toFixed(2)}%</td>
                    <td data-label='Projected Final Attendance'>${projectedAttendance.toFixed(2)}%</td>
                    <td data-label='Allowed Absence'>${maxAllowedAbsence} days</td>
                    <td data-label='Absence Remaining'>${remainingAllowedAbsence} days</td>
                    <td class="attendanceColorToggle" data-label='Status'>${status}</td>
                    <td class="Action" data-label='Action'>`;
        if(status == "ABSENCE")
        {
            x = x + `<button onclick="changeAttendance(${data[i].studentID},${data[i].classDateID},'present')" class="search-btn"><span class="material-symbols-sharp icon"> person_check </span></button>`;
        }else{
            x = x + `<button onclick="changeAttendance(${data[i].studentID},${data[i].classDateID},'absence')"  class="refresh-btn"><span class="material-symbols-sharp icon"> person_cancel </span></button>`;
        }
                    
                    
        x = x + `</td>
                </tr>`;
    }
    x = x + `</tbody>
                    
                </table>
        </div>
    </section>`;
    return x;
}

function getAttendanceSearchedByCreatedDateAndAfterUpdatedHTML(data){
    let x = ``;
    let i = 0;
    for(i = 0; i < data.length; i++){
        let status = data[i].status.toUpperCase();
        let currentAttendance = (parseFloat(data[i].currentPresent) / parseFloat(data[i].totalRunningClass)) * 100;
        let projectedAttendance = ((parseFloat(data[i].totalProjectedClass) - parseFloat(data[i].totalAbsence)) / data[i].totalProjectedClass) * 100;
        let maxAllowedAbsence = parseInt(data[i].totalProjectedClass) - Math.ceil(parseInt(data[i].totalProjectedClass) * targetPercentage);
        let remainingAllowedAbsence = maxAllowedAbsence - parseInt(data[i].totalAbsence);

        x = x + `<tr>
                    <td data-label='ID'>${data[i].studentID}</td>
                    <td data-label='Profile'><img class='tableProfile' src='res/images/student/${data[i].studentID}/${data[i].profile}' alt='Profile'></td>
                    <td data-label='Name'>${data[i].username}</td>
                    <td data-label='Registered Date'>${data[i].registered_at}</td>
                    <td data-label='Current Attendance'>${currentAttendance.toFixed(2)}%</td>
                    <td data-label='Projected Final Attendance'>${projectedAttendance.toFixed(2)}%</td>
                    <td data-label='Allowed Absence'>${maxAllowedAbsence} days</td>
                    <td data-label='Absence Remaining'>${remainingAllowedAbsence} days</td>
                    <td class="attendanceColorToggle" data-label='Status'>${status}</td>
                    <td class="Action" data-label='Action'>`;
        if(status == "ABSENCE")
        {
            x = x + `<button onclick="changeAttendance(${data[i].studentID},${data[i].classDateID},'present')" class="search-btn"><span class="material-symbols-sharp icon"> person_check </span></button>`;
        }else{
            x = x + `<button onclick="changeAttendance(${data[i].studentID},${data[i].classDateID},'absence')"  class="refresh-btn"><span class="material-symbols-sharp icon"> person_cancel </span></button>`;
        }
                    
                    
        x = x + `</td>
                </tr>`;
    }
    return x;
}

/***************************************************************************
 *               for select or update data to the database                 *
 ***************************************************************************/
function submitForm()
{
    const form = document.getElementById("myForm");

    form.addEventListener("submit", function(e) {
        e.preventDefault(); // prevent page reload

        const formData = new FormData(form);
        formData.append("submitSemesterSubjectInTeacher", "");

        fetch("ajaxManage.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            let x = getSessionHTML(data);
            const getSession = document.getElementById("getSession");
            getSession.innerHTML = x;

            clickSession();
        })
        .catch(error => {
            console.error("Error:", error);
        });
    });
}

function clickSession(){
    const sessionCards = document.querySelectorAll(".sessionCard");

    sessionCards.forEach(function(card) {
        card.addEventListener("click", function () {
            let classData = this.dataset.classobject;

            fetch("ajaxManage.php", {
                method: "POST",
                 headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "classID="+classData
            })
            .then(response => response.json())
            .then(sessionData =>{
                //alert(JSON.stringify(data))
                let x = getAttendanceClassInfoHTML(sessionData);
                //const attendance_table_header = document.getElementById("attendance_table_header");
                //attendance_table_header.innerHTML = x; 

                clickSessionToGetCreatedDate(classData, x);
            })
            .catch(error => {
                alert("OOPS!");
                console.error("Fetch error:", error);
            });
            
        });

        });
}

function clickSessionToGetCreatedDate(classID, y){
    fetch("ajaxManage.php", {
        method: "POST",
            headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "classIDforCreatedDate="+classID
    })
    .then(response => response.json())
    .then(CreatedDateData =>{
        //alert(JSON.stringify(data))
        let x = getAttendanceClassCreatedDateHTML(CreatedDateData, y);
        
        clickSessionToGetStudentAttendance(classID, x);
    })
    .catch(error => {
        alert("OOPS!");
        console.error("Fetch error:", error);
    });
}

function clickSessionToGetStudentAttendance(classID, y){
    fetch("ajaxManage.php",{
        method: "POST",
        headers: {
            "Content-Type" : "application/x-www-form-urlencoded"
        },
        body: "classIDforStudentAttendance="+ classID
    })
    .then(response => response.json())
    .then(attendanceData => {
        //alert(JSON.stringify(attendanceData));
        //console.log(JSON.stringify(attendanceData));
        let x = getStudentAttendanceHTML(attendanceData, y);
        const attendance_table_header = document.getElementById("attendance_table_header");
        attendance_table_header.innerHTML = x; 

        statusColor();
        selectCreatedDateForAttendance();
    })
    .catch(error => {
        alert("OOPS!");
        console.error("Fetch error:", error);
    });
}

function selectStudentAttendancebyCreatedDate(classID, createdDate){
    fetch("ajaxManage.php",{
        method: "POST",
        headers: {
            "Content-Type" : "application/x-www-form-urlencoded"
        },
        body: "classIDSearchbyCreatedDate=" + classID + "&createdDate=" + createdDate 
    })
    .then(response => response.json())
    .then(selectedAttendanceData => {
        //alert(JSON.stringify(selectedAttendanceData))
        let x = getAttendanceSearchedByCreatedDateAndAfterUpdatedHTML(selectedAttendanceData);
        const studentAttendance = document.getElementById("studentAttendance");
        studentAttendance.innerHTML = x; 
        statusColor();
        selectCreatedDateForAttendance();
    })
    .catch(error => {
        alert("OOPS!");
        console.error("Fetch error:", error);
    });
}

//to toggle attendance status (present, absence) when the user click action buttons
function changeAttendance(studentID,classDateID,status){
    fetch("ajaxManage.php",{
        method: "POST",
        headers: {
            "Content-Type" : "application/x-www-form-urlencoded"
        },
        body: "studentID=" + studentID + "&classDateID=" + classDateID + "&status=" + status
    })
    .then(response => response.json())
    .then(updatedAttendanceData => {
        //alert(JSON.stringify(updatedAttendanceData));
        let x = getAttendanceSearchedByCreatedDateAndAfterUpdatedHTML(updatedAttendanceData);
        const studentAttendance = document.getElementById("studentAttendance");
        studentAttendance.innerHTML = x; 
        statusColor();
        selectCreatedDateForAttendance();
    })
    .catch(error => {
        alert("OOPS!");
        console.error("Fetch error:", error);
    })

}

/***************************************************************************
 *                    for style and event listener part                    *
 ***************************************************************************/

function selectCreatedDateForAttendance()
{
    const selectedDate = document.getElementById("createdDate");
    selectedDate.addEventListener("change", function(){
        const selectedOption = this.options[this.selectedIndex];
        const classID = selectedOption.dataset.classidincreateddate;
        const createdDate = selectedDate.value;
        selectStudentAttendancebyCreatedDate(classID, createdDate);
    })
}

function statusColor(){
    const statusCells = document.querySelectorAll(".attendanceColorToggle");
    statusCells.forEach(function(cell) {
            const value = cell.textContent.trim().toLowerCase();

            if (value === "present") {
                cell.style.color = "var(--clr-primary)";
            }

            if (value === "absence") {
                cell.style.color = "var(--clr-danger)";
            }
        });
}



/***************************************************************************
 *                              main                                       *
 ***************************************************************************/
document.addEventListener("DOMContentLoaded", function () {
    submitForm();
})


