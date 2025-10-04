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
        x = x + `<div class="sessionCard" data-classobject='${data[i].classID}' data-studentid='${data[i].studentID}'>${data[i].subjectCode}</div>`;
    }

    x = x + `</div>`;

    return x;
}

function getStudentAttendanceHeaderHTML(data){
    let currentAttendance = (parseFloat(data[0].currentPresent) / parseFloat(data[0].totalRunningClass)) * 100;
    let projectedAttendance = ((parseFloat(data[0].totalProjectedClass) - parseFloat(data[0].totalAbsence)) / data[0].totalProjectedClass) * 100;
    let maxAllowedAbsence = parseInt(data[0].totalProjectedClass) - Math.ceil(parseInt(data[0].totalProjectedClass) * targetPercentage);
    let remainingAllowedAbsence = maxAllowedAbsence - parseInt(data[0].totalAbsence);

    let x = `<section class="view-table-container">
                <div class="view-table-attendance-header">
                    <div class="current-attendance-area"><h3>Current Attendance: ${currentAttendance}%</h3></div>
                    <div class="projected-attendance-area"><h3>Projected Attendance: ${projectedAttendance.toFixed(2)}%</h3></div>
                    <div class="allowed-absence"><h3>Allowed Absence: ${maxAllowedAbsence} Days</h3></div>
                    <div class="remaining-absence"><h3>Remaining Absence: ${remainingAllowedAbsence} Days</h3></div>
                    <div class="class-duration"><h3>Class Duration: ${data[0].totalProjectedClass} Days</h3></div>
                    <div class="running-class"><h3>Running Class: ${data[0].totalRunningClass} Days</h3></div>
                </div>
                `;
    return x;
}

function getAttendanceTableHTML(data, y)
{
    let x = y+ `<div class="view-table-body">
                    <table class="view-table">
                        <thead>
                            <tr>
                                <th>Class ID</th>
                                <th>Subject Code</th>
                                <th>Subject</th>
                                <th>Session</th>
                                <th>Created Date</th>
                                <th>Registered Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="studentAttendance">`;

    let i = 0;
    for(i = 0; i < data.length; i++){
        let status = data[i].status.toUpperCase();
        x = x + `<tr>
                    <td data-label='Class ID'>${data[i].classID}</td>
                    <td data-label='Subject Code'>${data[i].subjectCode}</td>
                    <td data-label='Subject'>${data[i].subjectName}</td>
                    <td data-label='Session'>${data[i].session}</td>
                    <td data-label='Created Date'>${data[i].createdDate}</td>
                    <td data-label='Registered Date'>${data[i].registered_at}</td>
                    <td class="attendanceColorToggle" data-label='Status'>${status}</td>
                </tr>`;
    }
    x = x + `</tbody>
                </table>
            </div>
    </section>`;
    return x;
}



/***************************************************************************
 *               for select or update data to the database                 *
 ***************************************************************************/
function changeSemester(semesterID, studentID){
    //alert("semesterID: " + semesterID + ", studentID: " + studentID);
    fetch("ajaxManage.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "semesterID=" + semesterID + "&studentID=" + studentID
    })
    .then(response => response.json())
    .then(data => {
        //alert(JSON.stringify(data));
        let x = getSessionHTML(data);
        const getSession = document.getElementById("getSession");
        getSession.innerHTML = x;

        clickClass();
    })
    .catch(error => {
        console.error("Error:", error);
    });
};


function clickClass(){
    const sessionCards = document.querySelectorAll(".sessionCard");

    sessionCards.forEach(function(card) {
        card.addEventListener("click", function () {
            let classData = this.dataset.classobject;
            let studentID = this.dataset.studentid;

            fetch("ajaxManage.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "classIDForCalculationData="+ classData + "&studentIDForCalculationData=" + studentID
            })
            .then(response => response.json())
            .then(attendanceCalulationData =>{
                //alert(JSON.stringify(attendanceCalulationData))
                let x = getStudentAttendanceHeaderHTML(attendanceCalulationData);
            
                getAttendanceClassData(classData, studentID, x);
            })
            .catch(error => {
                alert("OOPS!");
                console.error("Fetch error:", error);
            });
            
        });

        });
}

function getAttendanceClassData(classID, studentID, y)
{
    fetch("ajaxManage.php", {
        method: "POST",
        headers: {
            "Content-Type" : "application/x-www-form-urlencoded"
        },
        body: "classIDForAttendanceData="+ classID + "&studentIDForAttendanceData=" + studentID
    })
    .then(response => response.json())
    .then(attendanceData =>{
        //alert(JSON.stringify(attendanceData))
        let x = getAttendanceTableHTML(attendanceData, y);
        const attendance_table_header = document.getElementById("attendance_table_header");
        attendance_table_header.innerHTML = x; 

        statusColor();
    })
}



/***************************************************************************
 *                    for style and event listener part                    *
 ***************************************************************************/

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
    const semester = document.getElementById("semester");
    semester.addEventListener("change", function(){
        let semesterID = semester.value;
        let studentID = semester.dataset.studentid;
        changeSemester(semesterID, studentID);
    })
})


