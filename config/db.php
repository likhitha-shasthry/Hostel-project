<?php
$conn = new mysqli("localhost", "root", "", "outpass");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>