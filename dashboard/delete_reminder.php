<?php

require("../includes/auth.php");
include("../includes/db_connect.php");

if(!isset($_GET["id"])){
    header("Location: reminders.php");
    exit();
}

$id = intval($_GET["id"]);
$user_id = $_SESSION["user_id"];

/* Delete only reminders belonging to this user */
$stmt = $conn->prepare("
DELETE reminders
FROM reminders

JOIN medicines
ON reminders.medicine_id = medicines.id

WHERE reminders.id = ?
AND medicines.user_id = ?
");

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

header("Location: reminders.php");

exit();

?>