<?php
require("../includes/auth.php");
include("../includes/db_connect.php");

$message = "";
if (isset($_GET['success'])) {
    $message = "<div class='alert alert-success'>
                    Family member added successfully.
                </div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_name = trim($_POST["member_name"]);
    $relationship = trim($_POST["relationship"]);
    $age = $_POST["age"];
    $gender = $_POST["gender"];

    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO family_members (user_id, member_name, relationship, age, gender)
                            VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "issis",
        $user_id,
        $member_name,
        $relationship,
        $age,
        $gender
    );

    if($stmt->execute()){

    header("Location: family.php?success=1");
    exit();

}else{

        $message="<div class='alert alert-danger'>
                    Something went wrong.
                  </div>";

    }

}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Family Members</title>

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

<h2>Family Members</h2>
<div id="successMessage">
    <?php echo $message; ?>
</div>

<div class="family-form-card">

<form method="POST">

<div class="mb-3">

<label class="form-label">Member Name</label>

<input
type="text"
name="member_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Relationship</label>

<input
type="text"
name="relationship"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Age</label>

<input
type="number"
name="age"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label">Gender</label>

<select
name="gender"
class="form-select">

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

</div>

<button
    type="submit"
    class="btn btn-primary-custom"
    id="addMemberBtn">
    Add Family Member
</button>

</form>
</div>

<?php

$user_id = $_SESSION["user_id"];

$result = $conn->query("
    SELECT *
    FROM family_members
    WHERE user_id = $user_id
    ORDER BY id DESC
");

?>

<div class="family-form-card mt-4">

    <h3 class="mb-4">My Family Members</h3>

    <div class="family-grid">

<?php while($row = $result->fetch_assoc()) { ?>

<div class="family-member-card">

    <div class="member-avatar">

        <i class="fa-solid fa-user"></i>

    </div>

    <div class="member-info">

        <h4>
            <?php echo htmlspecialchars($row["member_name"]); ?>
        </h4>

        <p>

            <?php echo htmlspecialchars($row["relationship"]); ?>

        </p>

        <span>

            <?php echo htmlspecialchars($row["gender"]); ?>

            •

            <?php echo $row["age"]; ?> years old

        </span>

    </div>

    <div class="member-actions">

        <a
        href="edit_family.php?id=<?php echo $row["id"]; ?>"
        class="btn-soft-edit">

            <i class="fa-solid fa-pen"></i>

        </a>

        <a
        href="delete_family.php?id=<?php echo $row["id"]; ?>"
        class="btn-soft-delete"
        onclick="return confirm('Delete this family member?');">

            <i class="fa-solid fa-trash"></i>

        </a>

    </div>

</div>

<?php } ?>

</div>

</div>

</div>

</div>
<script>
const successMessage = document.getElementById("successMessage");

if (window.location.search.includes("success=1")) {

    // Remove the parameter from the URL
    window.history.replaceState({}, document.title, "family.php");

    // Hide the message after 3 seconds
    setTimeout(() => {
        successMessage.style.display = "none";
    }, 3000);
}
</script>
</body>

</html>