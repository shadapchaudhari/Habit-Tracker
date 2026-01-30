<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['habit_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO habits (user_id, habit_name, description) 
                         VALUES ('$user_id', '$name', '$desc')");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Habit</title>
    <link rel="stylesheet" href="assets/css/habit.css">
</head>
<body>

<div class="form-container">
    <h2>Add New Habit</h2>

    <form method="POST">
        <input type="text" name="habit_name" placeholder="Habit Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit" name="add">Add Habit</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
