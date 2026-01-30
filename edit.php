<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM habits WHERE id='$id'");
$habit = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['habit_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);

    mysqli_query($conn, "UPDATE habits 
                         SET habit_name='$name', description='$desc' 
                         WHERE id='$id'");
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Habit</title>
    <link rel="stylesheet" href="assets/css/habit.css">
</head>
<body>

<div class="form-container">
    <h2>Edit Habit</h2>

    <form method="POST">
        <input type="text" name="habit_name" value="<?php echo $habit['habit_name']; ?>" required>
        <textarea name="description"><?php echo $habit['description']; ?></textarea>
        <button type="submit" name="update">Update Habit</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
