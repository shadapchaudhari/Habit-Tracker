<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$habit_id = $_GET['id'];
$status = $_GET['status'];
$date = date('Y-m-d');

mysqli_query($conn, 
"INSERT INTO habit_logs (habit_id, log_date, status) 
 VALUES ('$habit_id', '$date', '$status')");

header("Location: dashboard.php");
?>
