<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/* First delete related logs */
mysqli_query($conn, "DELETE FROM habit_logs WHERE habit_id='$id'");

/* Then delete habit */
mysqli_query($conn, "DELETE FROM habits WHERE id='$id'");

header("Location: dashboard.php");
?>
