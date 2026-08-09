<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require("../includes/auth.php");
include("../includes/db_connect.php");

$user_id = $_SESSION["user_id"];

/* Count Family Members */
$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM family_members
    WHERE user_id = $user_id
");

$familyCount = $result->fetch_assoc()["total"];
$medicineCount = $conn->query("
    SELECT COUNT(*) AS total
    FROM medicines
    WHERE user_id = $user_id
")->fetch_assoc()["total"];
/* Load medicines for this user */
$todayReminderResult = $conn->query("
SELECT
    reminders.id,
    reminders.reminder_time,
    reminders.repeat_interval,
    reminders.repeat_unit,
    medicines.medicine_name,
    medicines.start_date,
    medicines.end_date,
    family_members.member_name
FROM reminders
JOIN medicines
ON reminders.medicine_id = medicines.id
JOIN family_members
ON medicines.member_id = family_members.id
WHERE medicines.user_id = $user_id
ORDER BY reminders.reminder_time
");
$today = new DateTime(date("Y-m-d"));
$reminderCount = $conn->query("
    SELECT COUNT(*) AS total
    FROM reminders
    JOIN medicines
    ON reminders.medicine_id = medicines.id
    WHERE medicines.user_id = $user_id
")->fetch_assoc()["total"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FamilyCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<div class="dashboard">
<?php include("sidebar.php"); ?>  
    <main class="content">
        <div class="topbar">
            <h2>
                Welcome back,
                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
            </h2>
        </div>
        <div class="cards">
            <div class="card-box">
    <i class="fa-solid fa-users"></i>
    <h3>Registered Family Members</h3>
    <h1><?php echo $familyCount; ?></h1>
</div>
            <div class="card-box">
                <i class="fa-solid fa-pills"></i>
                <h3>Medicines</h3>
                <h1><?php echo $medicineCount; ?></h1>
            </div>
            <div class="card-box">
                <i class="fa-solid fa-bell"></i>
                <h3>Reminders</h3>
                <h1><?php echo $reminderCount; ?></h1>
            </div>
        </div>
        <div class="dashboard-grid">
    <div class="dashboard-panel">
    <h3>
        <i class="fa-solid fa-pills"></i>
        Today's Reminders
    </h3>
<ul class="medicine-list">
    <?php
$today = new DateTime();
$hasReminder = false;
?>
<?php
while($row = $todayReminderResult->fetch_assoc()){
    $start = new DateTime($row["start_date"]);
    $end = new DateTime($row["end_date"]);
    $start->setTime(0, 0, 0);
    $end->setTime(23, 59, 59);
    $today->setTime(0, 0, 0);
/* Ignore medicines outside treatment period */
    if ($today < $start || $today > $end) {
        continue;
    }
    $days = $start->diff($today)->days;
    $show = false;
    switch($row["repeat_unit"]){
        case "Day":
            if($days % $row["repeat_interval"] == 0){
                $show = true;
            }
            break;
        case "Week":
            if(
                floor($days/7) % $row["repeat_interval"] == 0
                &&
                $today->format("N") == $start->format("N")
            ){
                $show = true;
            }
            break;
        case "Month":
            if(
                $today->format("d") == $start->format("d")
            ){
                $months =
                ($today->format("Y")-$start->format("Y"))*12
                +
                ($today->format("m")-$start->format("m"));
                if($months % $row["repeat_interval"] == 0){
                    $show = true;
                }
            }
            break;
    }
    if(!$show){
        continue;
    }
    $hasReminder = true;
?>
<li>
<div>
<strong>
<?php echo htmlspecialchars($row["member_name"]); ?>
</strong>
<br>
<?php echo htmlspecialchars($row["medicine_name"]); ?>
<br>
<small>
<?php echo date("g:i A", strtotime($row["reminder_time"])); ?>
</small>
</div>
<?php
$todayDate = date("Y-m-d");
$log = $conn->query("
SELECT status
FROM reminder_logs
WHERE reminder_id = {$row["id"]}
AND log_date = '$todayDate'
")->fetch_assoc();
if($log && $log["status"] == "Taken"){
?>
<span class="badge bg-success">
<i class="fa-solid fa-check"></i>
Taken
</span>
<?php
}else{
?>
<a
href="take_reminder.php?id=<?php echo $row["id"]; ?>"
class="btn btn-warning btn-sm">
<i class="fa-solid fa-check"></i>
Mark as Taken
</a>
<?php } ?>
</li>
<?php } ?>
<?php if(!$hasReminder){ ?>
<li>
No reminders for today 
</li>
<?php } ?>
</ul>
</div>
<div class="dashboard-panel">
    <h3>
        <i class="fa-solid fa-bolt"></i>
        Quick Actions
    </h3>
<div class="quick-actions">
    <a href="medicines.php" class="action-btn">
        <i class="fa-solid fa-plus"></i>
        Add Medicine
    </a>
    <a href="family.php" class="action-btn">
        <i class="fa-solid fa-user-plus"></i>
        Add Family
    </a>
    <a href="reminders.php" class="action-btn">
        <i class="fa-solid fa-bell"></i>
        Add Reminder
    </a>
    <a href="medical_records.php" class="action-btn">
        <i class="fa-solid fa-file-medical"></i>
        Medical Records
    </a>
</div>
</div>
        </div>
    </div>
</div>
    </main>
</div>
<!-- Reminder Popup -->
<div id="reminderPopup" class="reminder-popup">
    <div class="reminder-popup-box">

        <div class="reminder-popup-icon">
            <i class="fa-solid fa-bell"></i>
        </div>

        <h3>Medicine Reminder</h3>

        <p id="reminderMessage">
            It's time to take your medicine.
        </p>

        <button id="takenButton" class="btn btn-success">
            <i class="fa-solid fa-check"></i>
            Taken
        </button>

    </div>
</div>
<script src="../assets/js/reminder.js"></script>
</body>
</html>