<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$name   = trim($_POST['student_name'] ?? '');
$class  = trim($_POST['student_class'] ?? '');
$number = trim($_POST['student_number'] ?? '');
$seats  = $_POST['seat_id'] ?? [];

if (empty($name) || empty($class) || empty($number) || empty($seats)) {
    die("❌ All fields are required.");
}

$bookingSessionId = 'BK' . date('YmdHis') . '_' . uniqid();

foreach ($seats as $seatId) {
    $stmt = $conn->prepare("INSERT INTO bookings (booking_session_id, student_name, student_class, student_number, seat_id, booked_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssi", $bookingSessionId, $name, $class, $number, $seatId);
    $stmt->execute();
    $bookingId = $conn->insert_id;

    $update = $conn->prepare("UPDATE seats SET status = 'booked' WHERE id = ?");
    $update->bind_param("i", $seatId);
    $update->execute();
}

require_once __DIR__ . '/vendor/autoload.php';

$seatsQuery = "
    SELECT s.section, s.row_label, s.seat_number, b.id
    FROM bookings b
    JOIN seats s ON b.seat_id = s.id
    WHERE b.booking_session_id = ?
    ORDER BY s.section, s.row_label, s.seat_number
";
$seatsStmt = $conn->prepare($seatsQuery);
$seatsStmt->bind_param("s", $bookingSessionId);
$seatsStmt->execute();
$bookedSeats = $seatsStmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (!empty($bookedSeats)) {
    $firstBookingId = $bookedSeats[0]['id'];
    $bookingRef = 'BK-' . str_pad($firstBookingId, 4, '0', STR_PAD_LEFT);

    $seatList = [];
    foreach ($bookedSeats as $seat) {
        $seatList[] = htmlspecialchars($seat['section']) . '.' . 
                     htmlspecialchars($seat['row_label']) . 
                     htmlspecialchars($seat['seat_number']);
    }
    $seatDisplay = implode(', ', $seatList);

    $mpdf = new \Mpdf\Mpdf(['format' => 'A5']);
    $html = '
    <div style="font-family:Arial; padding:15px;">
        <h2 style="text-align:center; color:#2c3e50;">🎓 Graduation Booking Receipt</h2>
        <p><strong>Booking #:</strong> ' . $bookingRef . '</p>
        <p><strong>Student Name:</strong> ' . htmlspecialchars($name) . '</p>
        <p><strong>Class:</strong> ' . htmlspecialchars($class) . '</p>
        <p><strong>Student Number:</strong> ' . htmlspecialchars($number) . '</p>
        <p><strong>Seat(s):</strong> ' . $seatDisplay . '</p>
        <p><strong>Booked At:</strong> ' . date('F j, Y \a\t g:i A') . '</p>
        <p style="margin-top:20px; text-align:center; color:#7f8c8d;">
            Thank you for your booking!<br>
            This receipt covers all seats in this booking.
        </p>
    </div>
    ';
    $mpdf->WriteHTML($html);

    $safeName = preg_replace('/[^a-zA-Z0-9]/', '_', $name);
    $safeClass = preg_replace('/[^a-zA-Z0-9]/', '_', $class);
    $safeName = substr($safeName, 0, 30);
    $safeClass = substr($safeClass, 0, 20);
    $filename = $safeName . '_' . $safeClass . '_' . $bookingRef . '.pdf';
    
    $mpdf->Output(__DIR__ . '/receipts/' . $filename, \Mpdf\Output\Destination::FILE);
    
    // ✅ ONLY ONE REDIRECT — with filename
    header("Location: seat_layout.php?success=1&receipt=" . urlencode($filename));
    exit; // ⚠️ Critical: exit after redirect
}

// Fallback if no seats booked (shouldn't happen)
header("Location: seat_layout.php?success=1");
exit;
?>