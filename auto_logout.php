<?php
date_default_timezone_set('Asia/Kolkata');

$conn = new mysqli("localhost","root","","lab_attendance");
if ($conn->connect_error) die("DB Error");

// 5 minutes inactivity
$threshold = date("Y-m-d H:i:s", strtotime("-5 minutes"));

$result = $conn->query("
SELECT id, user_id, last_active 
FROM attendance 
WHERE out_time IS NULL 
AND last_active < '$threshold'
");

while($row = $result->fetch_assoc()){

    $out_time = $row['last_active'];

    $conn->query("
    UPDATE attendance 
    SET out_time='$out_time'
    WHERE id={$row['id']}
    ");

    /* GOOGLE SHEET (OUT TIME) */
    $script_url = "https://script.google.com/macros/s/AKfycbwGAaSXW1bEb9YvJLvHLDMPPUqTmH4mV52bh--Aki70NPP7Paq_qYMQm31tW32KgfD9/exec";

    file_get_contents($script_url, false, stream_context_create([
        'http'=>[
            'method'=>'POST',
            'header'=>"Content-Type: application/json\r\n",
            'content'=>json_encode([
                'user_id'=>$row['user_id'],
                'out_time'=>$out_time
            ])
        ]
    ]));
}

$conn->close();
?>
