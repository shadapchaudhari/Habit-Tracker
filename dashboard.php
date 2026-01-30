<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$today = date('Y-m-d');

/* Fetch habits */
$habits = mysqli_query($conn, "SELECT * FROM habits WHERE user_id='$user_id'");
$totalHabits = mysqli_num_rows($habits);

/* Today Done */
$todayDone = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM habit_logs 
 WHERE log_date='$today' 
 AND status='done'
 AND habit_id IN (SELECT id FROM habits WHERE user_id='$user_id')"
))['total'];

$todayPending = $totalHabits - $todayDone;

/* Weekly stats */
$weekDone = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM habit_logs 
 WHERE status='done' 
 AND log_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
 AND habit_id IN (SELECT id FROM habits WHERE user_id='$user_id')"
))['total'];

$weekTotal = $totalHabits * 7;
$consistency = $weekTotal > 0 ? round(($weekDone / $weekTotal) * 100) : 0;

/* Chart data */
$doneCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM habit_logs 
 WHERE status='done' AND habit_id IN 
 (SELECT id FROM habits WHERE user_id='$user_id')"
))['total'];

$missedCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM habit_logs 
 WHERE status='missed' AND habit_id IN 
 (SELECT id FROM habits WHERE user_id='$user_id')"
))['total'];

/* Streak function */
function calculateStreak($conn, $habit_id) {
    $result = mysqli_query($conn, 
    "SELECT * FROM habit_logs 
     WHERE habit_id='$habit_id' 
     ORDER BY log_date DESC");

    $streak = 0;
    $expectedDate = date('Y-m-d');

    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['log_date'] == $expectedDate && $row['status'] == 'done') {
            $streak++;
            $expectedDate = date('Y-m-d', strtotime($expectedDate . ' -1 day'));
        } else {
            break;
        }
    }
    return $streak;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/dash.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="container">

<header class="topbar">
    <h2>Welcome, <?php echo $user_name; ?> 👋</h2>
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<!-- Summary -->
<div class="totalsummary">
    <div class="summary">
    <div class="box">Total Habits<br><b><?php echo $totalHabits; ?></b></div>
    <div class="box done" id="Done">Done Today<br><b><?php echo $todayDone; ?></b></div>
    <div class="box pending">Pending<br><b><?php echo $todayPending; ?></b></div>
</div>

<!-- Weekly Progress -->
<div class="progress-box">
    <h3>Weekly Consistency</h3>
    <div class="progress-bar">
        <div class="progress-fill" style="width: <?php echo $consistency; ?>%;">
            <?php echo $consistency; ?>%
        </div>
    </div>
</div>
</div>

<!-- Chart -->
<div class="chart-box center">
    <h3>Overall Progress</h3>
    <canvas id="progressChart"></canvas>
</div>

<div class="actions">
    <a href="add.php" class="add-btn">+ Add New Habit</a>
</div>

<div class="habit-grid">
<?php mysqli_data_seek($habits, 0); ?>
<?php while($row = mysqli_fetch_assoc($habits)) { 
    $hid = $row['id'];
    $log = mysqli_query($conn, 
    "SELECT * FROM habit_logs 
     WHERE habit_id='$hid' AND log_date='$today'");
    $todayLog = mysqli_fetch_assoc($log);
    $streak = calculateStreak($conn, $hid);
?>
<div class="habit-card">
    <h3><?php echo $row['habit_name']; ?></h3>
    <p><?php echo $row['description']; ?></p>

    <p class="streak">🔥 Streak: <?php echo $streak; ?> days</p>

    <div class="habit-actions">
        <?php if(!$todayLog) { ?>
            <a class="done-btn" href="log_habit.php?id=<?php echo $hid; ?>&status=done">Done</a>
            <a class="missed-btn" href="log_habit.php?id=<?php echo $hid; ?>&status=missed">Missed</a>
        <?php } else { ?>
            <span class="status-text">
                Today: <?php echo strtoupper($todayLog['status']); ?>
            </span>
        <?php } ?>

        <br><br>
        <a href="edit.php?id=<?php echo $hid; ?>">Edit</a>
        <a href="delete.php?id=<?php echo $hid; ?>" onclick="return confirm('Delete?')">Delete</a>
    </div>
</div>
<?php } ?>
</div>

</div>

<script>
new Chart(document.getElementById('progressChart'), {
    type: 'doughnut',
    data: {
        labels: ['Done', 'Missed'],
        datasets: [{
            data: [<?php echo $doneCount; ?>, <?php echo $missedCount; ?>],
            borderWidth: 2
        }]
    }
});
</script>

</body>
</html>
