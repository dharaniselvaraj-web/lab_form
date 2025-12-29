<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$today = date("Y-m-d");
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance Form</title>
<!-- Google Font: Urbanist -->
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap" rel="stylesheet">


<style>/* Full page background */
body {
    margin: 0;
    padding: 0;
    font-family: 'Arial', sans-serif;
    background-image: url(img2.jpg);
    background-size: cover;
}

/* Form container styling */
form {
    max-width: 450px;
    margin: 50px auto;
    padding: 30px;
    background: rgba(255, 255, 255, 0.85); /* semi-transparent */
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    border-radius: 15px;
}

/* Form heading */
form h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
    font-weight: 600;
}

/* Input and select fields */
form input[type="text"],
form select {
    width: 100%;
    padding: 12px 15px;
    margin: 8px 0 15px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
}

/* Submit button */
form button {
    width: 100%;
    padding: 12px;
    background-color: #055991ff; /* blue shade */
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
}

form button:hover {
    background-color: #2980b9; /* darker blue on hover */
}

/* Optional: smaller text for labels */
form label {
    font-size: 14px;
    color: #020202ff;
}

</style>


</head>
<body>

<form id="attendanceForm">

<h2>UG Lab Attendance</h2>

<label>Role</label>
<select name="role" required>
<option></option>
<option>Student</option>
<option>Staff</option>
</select>

<label>System Number</label>
<input type="text" name="system_no" required>

<label>User ID</label>
<input type="text" name="user_id" required>

<label>Name</label>
<input type="text" name="name" required>

<label>Class</label>
<input type="text" name="class" required>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Day Order</label>
<select name="day_order">
<option></option>
<option>I</option><option>II</option><option>III</option>
<option>IV</option><option>V</option><option>VI</option>
</select>

<label>Hour</label>
<select name="hour">
<option></option>
<option>1st</option><option>2nd</option><option>3rd</option>
<option>4th</option><option>5th</option><option>6th</option>
</select>

<input type="hidden" name="date" value="<?php echo $today; ?>">

 <button type="submit">Submit Attendance</button>

    <div id="msg" style="
        margin-top:15px;
        text-align:center;
        font-weight:bold;
        color:green;
        display:none;
    ">
        Attendance submitted successfully.
        Closing...
    </div>

</form>

</body>
<script>
document.getElementById("attendanceForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("save_attendance.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(() => {

        document.getElementById("msg").style.display = "block";
        document.querySelector("button").disabled = true;

        setTimeout(() => {
            window.open('', '_self');
            window.close();
        }, 3000);
    })
    .catch(() => {
        alert("Error saving attendance");
    });
});
</script>

<script>
setInterval(() => {
    fetch("heartbeat.php", {
        method: "POST",
        credentials: "include"
    });
}, 60000);
</script>

</html>
