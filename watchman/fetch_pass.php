<?php
require_once("../config/db.php");

if (isset($_GET['usn'])) {
    $usn = $_GET['usn'];

    $sql = "SELECT * FROM outpass 
            WHERE USN='$usn' 
            AND status='pending' 
            ORDER BY pass_taken_datetime DESC 
            LIMIT 1";

    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        echo json_encode(["status" => "not_found"]);
        exit;
    }

    $row = $result->fetch_assoc();

    echo json_encode([
    "status" => "found",
    "pass_taken_time" => date("H:i", strtotime($row['pass_taken_datetime'])),
    "pass_type" => $row['pass_type'],
    "campus_left_time" => $row['campus_left_datetime'],
    "actual_return_datetime" => $row['actual_return_datetime']
]);
}
?>