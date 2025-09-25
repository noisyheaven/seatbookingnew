<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}
include "db.php";
?>

<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookingId = intval($_POST['booking_id']);
    $newName = trim($_POST['new_name']);

    if ($newName !== '') {
        $stmt = $conn->prepare("UPDATE bookings SET name=? WHERE id=?");
        $stmt->bind_param("si", $newName, $bookingId);
        $stmt->execute();
    }
}

header("Location: manage.php");
exit;
?>
