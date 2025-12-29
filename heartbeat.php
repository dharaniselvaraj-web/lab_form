<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['user_id'])) exit;

$conn = new mysqli("localhost","root","","lab_attendance");
if ($conn->connect_error) exit;

$user_id = $_SESSION['user_id'];
$now = date("Y-m-d H:i:s");

$conn->query("
UPDATE attendance
SET last_active='$now'
WHERE user_id='$user_id'
AND out_time IS NULL
");

$conn->close();