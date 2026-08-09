<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require("../includes/auth.php");
include("../includes/db_connect.php");
$user_id = $_SESSION["user_id"];
$message = "";
/* Load family members for the dropdown */
$members = $conn->query("
    SELECT id, member_name
    FROM family_members
    WHERE user_id = $user_id
    ORDER BY member_name
");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST["member_id"];
    $medicine_name = trim($_POST["medicine_name"]);
    $dosage = trim($_POST["dosage"]);
    $frequency = trim($_POST["frequency"]);
    $start_date = $_POST["start_date"];
    $end_date = $_POST["end_date"];
    $stmt = $conn->prepare("
        INSERT INTO medicines
        (user_id, member_id, medicine_name, dosage, frequency, start_date, end_date)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
$stmt->bind_param(
    "iisssss",
    $user_id,
    $member_id,
    $medicine_name,
    $dosage,
    $frequency,
    $start_date,
    $end_date
);
    if ($stmt->execute()) {
        header("Location: medicines.php?success=1");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Something went wrong.</div>";
    }
}
/* Load all medicines for this user */
$result = $conn->query("
    SELECT medicines.*, family_members.member_name
    FROM medicines
    JOIN family_members
    ON medicines.member_id = family_members.id
    WHERE medicines.user_id = $user_id
    ORDER BY medicines.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medicines | FamilyCare</title>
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
<h2 class="mb-4">Medicines</h2>
<?php
if(isset($_GET["success"])){
    echo "<div class='alert alert-success'>Medicine added successfully.</div>";
}
echo $message;
?>
<div class="dashboard-panel">
<form method="POST">
<div class="mb-3">
<label class="form-label">Family Member</label>
<select
name="member_id"
class="form-select"
required>
<option value="">Select Family Member</option>
<?php while($member = $members->fetch_assoc()){ ?>
<option value="<?php echo $member["id"]; ?>">
    <?php echo htmlspecialchars($member["member_name"]); ?>
</option>
<?php } ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">Medicine Name</label>
<input
type="text"
name="medicine_name"
class="form-control"
required>
</div>
<div class="mb-3">
<label class="form-label">Dosage</label>
<input
type="text"
name="dosage"
class="form-control"
placeholder="e.g. 500 mg"
required>
</div>
<div class="mb-3">
<label class="form-label">Frequency</label>
<input
type="text"
name="frequency"
class="form-control"
placeholder="e.g. Twice a day"
required>
</div>
<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Start Date</label>
<input
type="date"
name="start_date"
class="form-control"
required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">End Date</label>
<input
type="date"
name="end_date"
class="form-control"
required>
</div>
</div>
<button
type="submit"
class="btn btn-primary-custom">
<i class="fa-solid fa-plus"></i>
&nbsp; Add Medicine
</button>
</form>
</div>
<div class="dashboard-panel mt-4">
    <h3 class="mb-3">
        <i class="fa-solid fa-pills"></i>
        Your Medicines
    </h3>
    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th>Family Member</th>
            <th>Medicine</th>
            <th>Dosage</th>
            <th>Frequency</th>
            <th>Duration</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["member_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["medicine_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["dosage"]); ?></td>
            <td><?php echo htmlspecialchars($row["frequency"]); ?></td>
            <td>
                <?php echo $row["start_date"]; ?>
                <br>
                <small>to <?php echo $row["end_date"]; ?></small>
            </td>
            <td>
                <a href="edit_medicine.php?id=<?php echo $row["id"]; ?>"
                   class="btn btn-edit btn-sm">
                    <i class="fa-solid fa-pen"></i>
                </a>
                <a href="delete_medicine.php?id=<?php echo $row["id"]; ?>"
                   class="btn btn-delete btn-sm"
                   onclick="return confirm('Delete this medicine?');">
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