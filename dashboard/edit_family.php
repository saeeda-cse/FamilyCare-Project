<?php

require("../includes/auth.php");
include("../includes/db_connect.php");

$user_id = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: family.php");
    exit();
}

$id = (int)$_GET["id"];

/* Load the selected family member */
$stmt = $conn->prepare("
    SELECT *
    FROM family_members
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$member = $result->fetch_assoc();

if (!$member) {
    header("Location: family.php");
    exit();
}

/* Update */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_name = trim($_POST["member_name"]);
    $relationship = trim($_POST["relationship"]);
    $age = $_POST["age"];
    $gender = $_POST["gender"];

    $update = $conn->prepare("
        UPDATE family_members
        SET member_name=?,
            relationship=?,
            age=?,
            gender=?
        WHERE id=? AND user_id=?
    ");

    $update->bind_param(
        "ssisii",
        $member_name,
        $relationship,
        $age,
        $gender,
        $id,
        $user_id
    );

    $update->execute();

    header("Location: family.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Family Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/styles.css">
<link rel="stylesheet" href="dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

<?php include("sidebar.php"); ?>

<div class="content">

<h2>Edit Family Member</h2>

<div class="family-form-card">

<form method="POST">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="member_name"
class="form-control"
value="<?php echo htmlspecialchars($member["member_name"]); ?>"
required>

</div>

<div class="mb-3">

<label>Relationship</label>

<input
type="text"
name="relationship"
class="form-control"
value="<?php echo htmlspecialchars($member["relationship"]); ?>"
required>

</div>

<div class="mb-3">

<label>Age</label>

<input
type="number"
name="age"
class="form-control"
value="<?php echo $member["age"]; ?>"
required>

</div>

<div class="mb-4">

<label>Gender</label>

<select
name="gender"
class="form-select">

<option <?php if($member["gender"]=="Male") echo "selected"; ?>>Male</option>

<option <?php if($member["gender"]=="Female") echo "selected"; ?>>Female</option>

<option <?php if($member["gender"]=="Other") echo "selected"; ?>>Other</option>

</select>

</div>

<button
class="btn btn-primary-custom w-100">

Update Family Member

</button>

</form>

</div>

</div>

</div>

</body>

</html>