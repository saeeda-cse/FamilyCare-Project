<?php
require("../includes/auth.php");
include("../includes/db_connect.php");
date_default_timezone_set("Asia/Dhaka");
header("Content-Type: application/json");
$playSound = false;
$reminderId = null;
$medicineName = null;
$memberName = null;
$today = date("Y-m-d");
$currentTime = new DateTime();
/*
30-minute grace period
*/
$graceMinutes = 30;
$result = $conn->query("
SELECT
    reminders.id,
    reminders.reminder_time,
    medicines.medicine_name,
    family_members.member_name,
    medicines.start_date,
    medicines.end_date,
    reminders.repeat_interval,
    reminders.repeat_unit
FROM reminders
JOIN medicines
ON reminders.medicine_id = medicines.id
JOIN family_members
ON medicines.member_id = family_members.id
");
while($row = $result->fetch_assoc()){
    $start = new DateTime($row["start_date"]);
    $end = new DateTime($row["end_date"]);
    $todayDate = new DateTime($today);
    /*
    Ignore medicines outside treatment period
    */
    if($todayDate < $start || $todayDate > $end){
        continue;
    }
    $days = $start->diff($todayDate)->days;
    $dueToday = false;
    switch($row["repeat_unit"]){
        case "Day":
            if($days % $row["repeat_interval"] == 0){
                $dueToday = true;
            }
            break;
        case "Week":
            if(
                floor($days / 7) % $row["repeat_interval"] == 0 &&
                $todayDate->format("N") == $start->format("N")
            ){
                $dueToday = true;
            }
            break;
        case "Month":
            if($todayDate->format("d") == $start->format("d")){
                $months =
                ($todayDate->format("Y") - $start->format("Y")) * 12 +
                ($todayDate->format("m") - $start->format("m"));
                if($months % $row["repeat_interval"] == 0){
                    $dueToday = true;
                }
            }
            break;
    }
    if(!$dueToday){
        continue;
    }
        $stmt = $conn->prepare("
    SELECT
        id,
        status
    FROM reminder_logs
    WHERE reminder_id = ?
    AND log_date = ?
    ");
    $stmt->bind_param(
        "is",
        $row["id"],
        $today
    );
    $stmt->execute();
    $logResult = $stmt->get_result();
    $log = $logResult->fetch_assoc();
    /*
    Skip if already taken today
    */
    if($log && $log["status"] == "Taken"){
        continue;
    }
    $reminderTime = new DateTime(
        $today . " " . $row["reminder_time"]
    );
    $minutesLate =
    (
        $currentTime->getTimestamp()
        -
        $reminderTime->getTimestamp()
    ) / 60;
    /*
    Ring during the 30-minute reminder window
    */
if($minutesLate >= 0 && $minutesLate < $graceMinutes){
    $playSound = true;
    $reminderId = $row["id"];
    $medicineName = $row["medicine_name"];
    $memberName = $row["member_name"];
}
    /*
    Don't mark missed until after the grace period
    */
    if($minutesLate < $graceMinutes){
        continue;
    }
    if($log){
        $stmt = $conn->prepare("
        UPDATE reminder_logs
        SET status = 'Missed'
        WHERE id = ?
        ");
        $stmt->bind_param(
            "i",
            $log["id"]
        );
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("
        INSERT INTO reminder_logs
        (
            reminder_id,
            log_date,
            status
        )
        VALUES
        (?, ?, 'Missed')
        ");
        $stmt->bind_param(
            "is",
            $row["id"],
            $today
        );
        $stmt->execute();
    }
}
echo json_encode([
    "play" => $playSound,
    "reminder_id" => $reminderId,
    "medicine_name" => $medicineName,
    "member_name" => $memberName
]);