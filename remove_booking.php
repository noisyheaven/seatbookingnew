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
    $seatId = intval($_POST['seat_id']);

    // Delete booking record
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i", $bookingId);
    $stmt->execute();

    // Mark seat as available again
    $stmt2 = $conn->prepare("UPDATE seats SET status='available' WHERE id=?");
    $stmt2->bind_param("i", $seatId);
    $stmt2->execute();
}

header("Location: manage.php");
exit;
?>
