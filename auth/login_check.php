<?php
require_once("../config/db.php");
session_start();

$usn = $_POST['usn'];
$password = $_POST['password'];

/* 🔍 Check in gssietw table */
$sql = "SELECT * FROM gssietw WHERE USN = '$usn'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {

    $row = $result->fetch_assoc();

    // 🔐 password check (plain text for now)
    if (trim($password) == trim($row['password'])) {

        $_SESSION['usn'] = $usn;
        $_SESSION['stay_type'] = $row['stay_type'];

        // 🚀 REDIRECT BASED ON STAY TYPE
        if ($row['stay_type'] == 'local') {
            header("Location: ../local/local.php");
        } else {
            header("Location: ../pages/index2.php");
        }
        exit();

    } else {
        echo "<script>alert('Wrong password ❌'); window.location='../index.php';</script>";
    }

} else {
    echo "<script>alert('User not found ❌'); window.location='../index.php';</script>";
}
?>