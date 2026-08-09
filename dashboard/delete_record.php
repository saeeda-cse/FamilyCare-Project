<?php
require("../includes/auth.php");
include("../includes/db_connect.php");

if(!isset($_GET["id"])){
    header("Location: medical_records.php");
    exit();
}

$id = intval($_GET["id"]);
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
DELETE FROM medical_records
WHERE id = ?
AND user_id = ?
");

$stmt->bind_param("ii",$id,$user_id);
$stmt->execute();

header("Location: medical_records.php");
exit();
?>