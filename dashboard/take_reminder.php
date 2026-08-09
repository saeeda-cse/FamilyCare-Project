<?php
require("../includes/auth.php");
include("../includes/db_connect.php");
if(!isset($_GET["id"])){
    header("Location: index.php");
    exit();
}
$reminder_id = intval($_GET["id"]);
$today = date("Y-m-d");
$now = date("Y-m-d H:i:s");
/* Check if today's log already exists */
$stmt = $conn->prepare("
SELECT id
FROM reminder_logs
WHERE reminder_id = ?
AND log_date = ?
");
$stmt->bind_param("is", $reminder_id, $today);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows > 0){
    /* Update existing log */
    $stmt = $conn->prepare("
UPDATE reminder_logs
SET status = 'Taken',
    taken_at = ?
WHERE reminder_id = ?
AND log_date = ?
");
$stmt->bind_param(
    "sis",
    $now,
    $reminder_id,
    $today
);
$stmt->execute();
}else{
    /* Create today's log */
    $stmt = $conn->prepare("
    INSERT INTO reminder_logs
    (
        reminder_id,
        log_date,
        status,
        taken_at
    )
    VALUES
    (?, ?, 'Taken', ?)
    ");
    $stmt->bind_param(
        "iss",
        $reminder_id,
        $today,
        $now
    );
    $stmt->execute();
}
header("Location: index.php");
exit();
?>