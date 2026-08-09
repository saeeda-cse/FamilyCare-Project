<?php
require("../includes/auth.php");
include("../includes/db_connect.php");
if(!isset($_GET["id"])){
    header("Location: reminders.php");
    exit();
}
$id = intval($_GET["id"]);
$stmt = $conn->prepare("
SELECT
    reminders.*,
    medicines.user_id
FROM reminders
JOIN medicines
ON reminders.medicine_id = medicines.id
WHERE reminders.id = ?
AND medicines.user_id = ?
");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    header("Location: reminders.php");
    exit();
}
$reminder = $result->fetch_assoc();
$user_id = $_SESSION["user_id"];
$message = "";
/* Load medicines for dropdown */
$medicines = $conn->query("
SELECT
    family_members.member_name,
    medicines.id,
    medicines.medicine_name
FROM medicines
JOIN family_members
ON medicines.member_id = family_members.id
WHERE medicines.user_id = $user_id
ORDER BY family_members.member_name, medicines.medicine_name
");
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $medicine_id = $_POST["medicine_id"];
    $reminder_time = $_POST["reminder_time"];
    $repeat_interval = $_POST["repeat_interval"];
    $repeat_unit = $_POST["repeat_unit"];
    $stmt = $conn->prepare("
    UPDATE reminders
    SET
        medicine_id = ?,
        reminder_time = ?,
        repeat_interval = ?,
        repeat_unit = ?
    WHERE id = ?
    ");
    $stmt->bind_param(
        "isisi",
        $medicine_id,
        $reminder_time,
        $repeat_interval,
        $repeat_unit,
        $id
    );
    if($stmt->execute()){
        header("Location: reminders.php?updated=1");
        exit();
    }else{
        $message = "<div class='alert alert-danger'>
                        Failed to update reminder.
                    </div>";
    }
}
/* Load reminders */
$result = $conn->query("
SELECT
    reminders.*,
    medicines.medicine_name,
    medicines.start_date,
    medicines.end_date
FROM reminders
JOIN medicines
ON reminders.medicine_id = medicines.id
WHERE medicines.user_id = $user_id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reminders | FamilyCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/styles.css">
<link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="dashboard">
<?php include("sidebar.php"); ?>
<main class="content">
<h2 class="mb-4">
    <i class="fa-solid fa-bell"></i>
    Medicine Reminders
</h2>
<?php
if(isset($_GET["success"])){
    echo "<div class='alert alert-success'>
            Reminder added successfully.
          </div>";
}
if(isset($_GET["updated"])){
    echo "<div class='alert alert-success'>
            Reminder updated successfully.
          </div>";
}
echo $message;
?>
<div class="dashboard-panel reminder-form">
<form method="POST">
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Medicine</label>
        <select name="medicine_id" class="form-select" required>
            <option value="">Select Medicine</option>
<?php
$currentMember = "";
while($medicine = $medicines->fetch_assoc()){
    if($currentMember != $medicine["member_name"]){
        if($currentMember != ""){
            echo "</optgroup>";
        }
        $currentMember = $medicine["member_name"];
        echo "<optgroup label='".htmlspecialchars($currentMember)."'>";
    }
?>
<option value="<?php echo $medicine["id"]; ?>">
    <?php echo htmlspecialchars($medicine["medicine_name"]); ?>
</option>
<?php
}
if($currentMember != ""){
    echo "</optgroup>";
}
?>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Reminder Time</label>
        <input
type="time"
name="reminder_time"
class="form-control"
value="<?php echo $reminder["reminder_time"]; ?>"
required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Repeat Every
        </label>
        <input
        type="number"
        name="repeat_interval"
        class="form-control"
        value="<?php echo $reminder["repeat_interval"]; ?>"
        min="1"
        required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Unit
        </label>
        <select
        name="repeat_unit"
        class="form-select"
        required>
            <option
    value="Day"
    <?php if($reminder["repeat_unit"]=="Day") echo "selected"; ?>>
    Day
    </option>
    <option
    value="Week"
    <?php if($reminder["repeat_unit"]=="Week") echo "selected"; ?>>
    Week
    </option>
    <option
    value="Month"
    <?php if($reminder["repeat_unit"]=="Month") echo "selected"; ?>>
    Month
    </option>
        </select>
    </div>
</div>
<button
type="submit"
class="btn btn-primary-custom">
<i class="fa-solid fa-plus"></i>
&nbsp; Update Reminder
</button>
</form>
</div>
<div class="dashboard-panel mt-4">
<h3>
    <i class="fa-solid fa-clock"></i>
    Your Reminders
</h3>
<table class="table table-hover align-middle">
<thead>
<tr>
<th>Medicine</th>
<th>Time</th>
<th>Duration</th>
<th>Repeat</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td>
<?php echo htmlspecialchars($row["medicine_name"]); ?>
</td>
<td>
<?php echo date("g:i A", strtotime($row["reminder_time"])); ?>
</td>
<td>
<?php echo $row["start_date"]; ?>
<br>
<small>
to
<?php echo $row["end_date"]; ?>
</small>
</td>
<td>
<?php
$interval = $row["repeat_interval"];
$unit = $row["repeat_unit"];
echo "Every ";
echo $interval . " ";
if($interval == 1){
    echo $unit;
}else{
    echo $unit . "s";
}
?>
</td>
<td>
<?php if($row["status"] == "Active"){ ?>
<span class="badge bg-success">
    Active
</span>
<?php } else { ?>
<span class="badge bg-secondary">
    Inactive
</span>
<?php } ?>
</td>
<td>
<a
href="edit_reminder.php?id=<?php echo $row["id"]; ?>"
class="btn btn-edit btn-sm">
<i class="fa-solid fa-pen"></i>
</a>
<a
href="delete_reminder.php?id=<?php echo $row["id"]; ?>"
class="btn btn-delete btn-sm"
onclick="return confirm('Delete this reminder?');">
<i class="fa-solid fa-trash"></i>
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</main>
</div>
</body>
</html>