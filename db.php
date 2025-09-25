<?php
$host = "localhost";
$user = "root";
$pass = ""; // set your MySQL password if you have one
$db   = "graduation_booking";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
