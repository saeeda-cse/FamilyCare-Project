<?php
require("../includes/auth.php");
include("../includes/db_connect.php");
$user_id = $_SESSION["user_id"];
if(!isset($_GET["id"])){
    header("Location: medical_records.php");
    exit();
}
$id = intval($_GET["id"]);
$stmt = $conn->prepare("
SELECT *
FROM medical_records
WHERE id=?
AND user_id=?
");
$stmt->bind_param("ii",$id,$user_id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows==0){
    header("Location: medical_records.php");
    exit();
}
$record = $result->fetch_assoc();
$members = $conn->query("
SELECT id, member_name
FROM family_members
WHERE user_id=$user_id
ORDER BY member_name
");
$message="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $member_id=$_POST["member_id"];
    $title=$_POST["title"];
    $doctor_name=$_POST["doctor_name"];
    $visit_date=$_POST["visit_date"];
    $diagnosis=$_POST["diagnosis"];
    $notes=$_POST["notes"];
    $stmt=$conn->prepare("
    UPDATE medical_records
    SET
    member_id=?,
    title=?,
    doctor_name=?,
    visit_date=?,
    diagnosis=?,
    notes=?
    WHERE id=?
    AND user_id=?
    ");
    $stmt->bind_param(
        "isssssii",
        $member_id,
        $title,
        $doctor_name,
        $visit_date,
        $diagnosis,
        $notes,
        $id,
        $user_id
    );
    if($stmt->execute()){
        header("Location: medical_records.php?updated=1");
        exit();
    }
    $message="<div class='alert alert-danger'>Update failed.</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Medical Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/styles.css">
<link rel="stylesheet" href="dashboard.css">
</head>
<body>
<div class="dashboard">
<?php include("sidebar.php"); ?>
<main class="content">
<h2>Edit Medical Record</h2>
<?php echo $message; ?>
<div class="dashboard-panel">
<form method="POST">
<div class="mb-3">
<label class="form-label">Family Member</label>
<select name="member_id" class="form-select" required>
<?php while($member=$members->fetch_assoc()){ ?>
<option
value="<?php echo $member["id"]; ?>"
<?php if($member["id"]==$record["member_id"]) echo "selected"; ?>>
<?php echo htmlspecialchars($member["member_name"]); ?>
</option>
<?php } ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Title</label>
<input
type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($record["title"]); ?>"
required>
</div>
<div class="mb-3">
<label class="form-label">Doctor Name</label>
<input
type="text"
name="doctor_name"
class="form-control"
value="<?php echo htmlspecialchars($record["doctor_name"]); ?>">
</div>
<div class="mb-3">
<label class="form-label">Visit Date</label>
<input
type="date"
name="visit_date"
class="form-control"
value="<?php echo $record["visit_date"]; ?>"
required>
</div>
<div class="mb-3">
<label class="form-label">Diagnosis</label>
<textarea
name="diagnosis"
class="form-control"
rows="4"
required><?php echo htmlspecialchars($record["diagnosis"]); ?></textarea>
</div>
<div class="mb-3">
<label class="form-label">Notes</label>
<textarea
name="notes"
class="form-control"
rows="4"><?php echo htmlspecialchars($record["notes"]); ?></textarea>
</div>
<button
type="submit"
class="btn btn-primary-custom">
Update Record
</button>
<a
href="medical_records.php"
class="btn btn-secondary">
Cancel
</a>
</form>
</div>
</main>
</div>
</body>
</html>