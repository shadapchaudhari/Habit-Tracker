<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$check = mysqli_query($conn, "SELECT * FROM users WHERE id='$uid' AND role='admin'");
if (mysqli_num_rows($check) == 0) {
    die("Access Denied");
}

// Stats
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$totalHabits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM habits"))['total'];
$totalAdmins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='admin'"))['total'];

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="container">

    <div class="topbar">
        <h2>Admin Panel</h2>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Stats Cards -->
    <div class="stats-cards">
        <div class="card stat-card total-users">
            <h3>Total Users</h3>
            <span><?= $totalUsers ?></span>
        </div>
        <div class="card stat-card total-habits">
            <h3>Total Habits</h3>
            <span><?= $totalHabits ?></span>
        </div>
        <div class="card stat-card total-admins">
            <h3>Total Admins</h3>
            <span><?= $totalAdmins ?></span>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <h3>All Registered Users</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($users)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <?php if($row['role'] != 'admin') { ?>
                        <a class="delete-btn" 
                           onclick="return confirm('Delete this user?')" 
                           href="delete_user.php?id=<?= $row['id'] ?>">
                           Delete
                        </a>
                    <?php } else { ?>
                        <span class="admin-badge">Admin</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>
