<?php
    include("DBconnect.php");
    session_start();
    $_SESSION["activePage"] = "studentQRScan";
    $_SESSION["activeTitle"] = "QR";
    include("res/student/nav.php");
?>
        
    <!-- 
		- #QR Scan VIEW
	-->
	<section class="view-form-container">
        <div class="view-form-header" style="margin-bottom: 1rem;">
            <h2>QR Scanning For Attendance</h2>
        </div>
        <div class="scroll-form">
            
            <div class="view-qr-body">
                <!-- Webcam QR Scanner -->
                <div id="reader" class="qrCode"></div>

                <!-- Upload Button -->
                <div id="upload-btn">
                    <input type="file" id="qr-image" accept="image/*" />
                    <button class='scan_btn' onclick="scanImage()"> <span class='material-symbols-sharp'> qr_code_scanner </span> Upload Image</button>
                </div>
            </div>
            
        </div>
    </section>

    <script>
        const resultDiv = document.getElementById("result");

        //Webcam Scanner
        function onScanSuccess(decodedText, decodedResult){
            window.location.href = decodedText + (decodedText.includes("?") ? "&" : "?") + "uploadFromButton=false";
            html5QrcodeScanner.clear();
        }

        var html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {fp: 10, qrbox:250}
        );
        html5QrcodeScanner.render(onScanSuccess);

        // Upload Image QR Scanner
        function scanImage(){
            const fileInput = document.getElementById("qr-image");
            if(!fileInput.files.length){
                alert("Please select an image file first.");
                return;
            }
            const file = fileInput.files[0];
            const html5QrCode = new Html5Qrcode("reader");
            html5QrCode.scanFile(file, true)
            .then(decodedText => {
                window.location.href = decodedText;
            })
            .catch(err => {
                resultDiv.innerHTML = `<p style="color:red;">Could not scan QR from image.</p>`;
            })
        }

    </script>

<?php
    include('res/student/footer.php')
?>