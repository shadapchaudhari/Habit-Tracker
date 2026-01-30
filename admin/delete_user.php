<?php
session_start();
include "../db.php"; // Make sure path is correct to your db.php

// Check if admin is logged in
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit();
// }

// Get user ID from URL
if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']); // Prevent SQL injection

    // 1️⃣ Delete all habits of the user first to avoid foreign key constraint
    $deleteHabits = mysqli_query($conn, "DELETE FROM habits WHERE user_id='$user_id'");
    
    if (!$deleteHabits) {
        die("Error deleting user's habits: " . mysqli_error($conn));
    }

    // 2️⃣ Delete the user
    $deleteUser = mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");

    if ($deleteUser) {
        $_SESSION['success'] = "User deleted successfully!";
        header("Location: dashboard.php"); // Redirect back to users list
        exit();
    } else {
        die("Error deleting user: " . mysqli_error($conn));
    }
} else {
    header("Location: users.php");
    exit();
}
?>
