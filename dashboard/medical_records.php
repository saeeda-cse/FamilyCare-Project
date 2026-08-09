<?php
require("../includes/auth.php");
include("../includes/db_connect.php");
$user_id = $_SESSION["user_id"];
$message = "";
/* Load family members for dropdown */
$members = $conn->query("
SELECT id, member_name
FROM family_members
WHERE user_id = $user_id
ORDER BY member_name
");
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $member_id=$_POST["member_id"];
    $title=$_POST["title"];
    $diagnosis=$_POST["diagnosis"];
    $doctor_name=$_POST["doctor_name"];
    $visit_date=$_POST["visit_date"];
    $notes=$_POST["notes"];
    $stmt=$conn->prepare("
    INSERT INTO medical_records
    (
        user_id,
        member_id,
        title,
        diagnosis,
        doctor_name,
        visit_date,
        notes
    )
    VALUES
    (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "iisssss",
        $user_id,
        $member_id,
        $title,
        $diagnosis,
        $doctor_name,
        $visit_date,
        $notes
    );
    if($stmt->execute()){
        header("Location: medical_records.php?success=1");
        exit();
    }else{
        $message="<div class='alert alert-danger'>
        Something went wrong.
        </div>";
    }
}
/* Load reminders */
$result=$conn->query("
SELECT
medical_records.*,
family_members.member_name
FROM medical_records
JOIN family_members
ON medical_records.member_id=family_members.id
WHERE medical_records.user_id=$user_id
ORDER BY visit_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medical Records | FamilyCare</title>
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
    <i class="fa-solid fa-file-medical"></i>
    Medical Records
</h2>
<?php
if(isset($_GET["success"])){
    echo "<div class='alert alert-success'>
            Medical record added successfully.
          </div>";
}
echo $message;
?>
<div class="dashboard-panel reminder-form">
<form method="POST">
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Family Member</label>
<select name="member_id" class="form-select" required>
    <option value="">Select Family Member</option>
<?php while($member = $members->fetch_assoc()){ ?>
    <option value="<?php echo $member["id"]; ?>">
        <?php echo htmlspecialchars($member["member_name"]); ?>
    </option>
<?php } ?>
</select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Record Title</label>
<input
type="text"
name="title"
class="form-control"
placeholder="e.g. Blood Test, Eye Checkup"
required>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
    <label class="form-label">Doctor Name</label>
    <input
    type="text"
    name="doctor_name"
    class="form-control">
</div>
    <div class="col-md-6 mb-3">
    <label class="form-label">Visit Date</label>
    <input
    type="date"
    name="visit_date"
    class="form-control"
    required>
</div>
<div class="mb-3">
    <label class="form-label">Diagnosis</label>
    <textarea
    name="diagnosis"
    class="form-control"
    rows="3"
    required></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea
    name="notes"
    class="form-control"
    rows="3"></textarea>
</div>
</div>
<button
type="submit"
class="btn btn-primary-custom">
<i class="fa-solid fa-plus"></i>
&nbsp; Add Medical Record
</button>
</form>
</div>
<div class="dashboard-panel mt-4">
<h3>
    <i class="fa-solid fa-file-medical"></i>
    Medical Records
</h3>
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Member</th>
    <th>Title</th>
    <th>Doctor</th>
    <th>Visit Date</th>
    <th>Diagnosis</th>
    <th>Notes</th>
    <th style="width:90px;">Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td>
<?php echo htmlspecialchars($row["member_name"]); ?>
</td>
<td>
<?php echo htmlspecialchars($row["title"]); ?>
</td>
<td>
<?php echo htmlspecialchars($row["doctor_name"]); ?>
</td>
<td>
<?php echo $row["visit_date"]; ?>
</td>
<td>
<?php echo htmlspecialchars($row["diagnosis"]); ?>
</td>
<td>
<?php echo htmlspecialchars($row["notes"]); ?>
</td>
<td>
<a
href="edit_record.php?id=<?php echo $row["id"]; ?>"
class="btn btn-edit btn-sm">
<i class="fa-solid fa-pen"></i>
</a>
<a
href="delete_record.php?id=<?php echo $row["id"]; ?>"
class="btn btn-delete btn-sm"
onclick="return confirm('Delete this record?');">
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