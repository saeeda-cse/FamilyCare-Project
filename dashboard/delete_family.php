<?php

require("../includes/auth.php");
include("../includes/db_connect.php");

if (!isset($_GET["id"])) {
    header("Location: family.php");
    exit();
}

$id = (int) $_GET["id"];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "DELETE FROM family_members
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: family.php");
exit();

?>