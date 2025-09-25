<?php
session_start();
unset($_SESSION['booking_access']);
header("Location: seat_layout.php");
exit;
?>