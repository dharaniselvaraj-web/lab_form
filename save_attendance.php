
<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

$conn = new mysqli("localhost","root","","lab_attendance");
if ($conn->connect_error) die("DB Error");

$in_time = date("Y-m-d H:i:s");

$sql = "INSERT INTO attendance
(role, system_no, user_id, name, class, subject, date, day_order, hour, in_time, last_active)
VALUES
('{$_POST['role']}','{$_POST['system_no']}','{$_POST['user_id']}',
'{$_POST['name']}','{$_POST['class']}','{$_POST['subject']}',
'{$_POST['date']}','{$_POST['day_order']}','{$_POST['hour']}',
'$in_time','$in_time')";

if ($conn->query($sql)) {

    $_SESSION['attendance_id'] = $conn->insert_id;
    $_SESSION['session_user_id'] = $_POST['user_id'];

    /* GOOGLE SHEET (IN TIME) */
    $script_url = "https://script.google.com/macros/s/AKfycbwGAaSXW1bEb9YvJLvHLDMPPUqTmH4mV52bh--Aki70NPP7Paq_qYMQm31tW32KgfD9/exec";

    $data = $_POST;
    $data['in_time'] = $in_time;
    $data['out_time'] = "";

    file_get_contents($script_url, false, stream_context_create([
        'http'=>[
            'method'=>'POST',
            'header'=>"Content-Type: application/json\r\n",
            'content'=>json_encode($data)
        ]
    ]));

    echo "OK";
}

$conn->close();
?>