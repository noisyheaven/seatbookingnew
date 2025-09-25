<?php
include 'db.php';

// Build query (same as history.php)
$query = "
  SELECT b.id, b.student_name, b.student_class, b.student_number,
         s.section, s.row_label, s.seat_number, b.booked_at,
         b.booking_session_id
  FROM bookings b
  JOIN seats s ON b.seat_id = s.id
  WHERE 1=1
";

$types = "";
$params = [];

if (!empty($_GET['class'])) {
    $query .= " AND b.student_class LIKE ?";
    $types .= "s";
    $params[] = '%' . $_GET['class'] . '%';
}
if (!empty($_GET['section'])) {
    $query .= " AND s.section = ?";
    $types .= "i";
    $params[] = intval($_GET['section']);
}
if (!empty($_GET['from'])) {
    $query .= " AND DATE(b.booked_at) >= ?";
    $types .= "s";
    $params[] = $_GET['from'];
}
if (!empty($_GET['to'])) {
    $query .= " AND DATE(b.booked_at) <= ?";
    $types .= "s";
    $params[] = $_GET['to'];
}

$query .= " ORDER BY b.booked_at ASC";

$stmt = $conn->prepare($query);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Generate PDF
require_once __DIR__ . '/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf(['format' => 'A4']);

$html = '
<div style="font-family:Arial; padding:20px;">
    <h2 style="text-align:center; color:#2c3e50;">📋 Booking History</h2>
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse; font-size:12px;">
        <thead>
            <tr style="background:#f2f5f9; font-weight:bold;">
                <th>Booking #</th>
                <th>Student Name</th>
                <th>Class</th>
                <th>Student Number</th>
                <th>Seat</th>
                <th>Booked At</th>
            </tr>
        </thead>
        <tbody>
';

while ($row = $result->fetch_assoc()) {
    // Format Booking # as BK-0042
    $bookingRef = 'BK-' . str_pad($row['id'], 4, '0', STR_PAD_LEFT);

    // If booking_session_id exists, use first ID in session for consistent reference
    if (!empty($row['booking_session_id'])) {
        $firstIdQuery = "SELECT MIN(id) as first_id FROM bookings WHERE booking_session_id = ?";
        $firstIdStmt = $conn->prepare($firstIdQuery);
        $firstIdStmt->bind_param("s", $row['booking_session_id']);
        $firstIdStmt->execute();
        $firstIdResult = $firstIdStmt->get_result()->fetch_assoc();
        $firstId = $firstIdResult['first_id'] ?? $row['id'];
        $bookingRef = 'BK-' . str_pad($firstId, 4, '0', STR_PAD_LEFT);
    }

    $seat = $row['section'] . '.' . $row['row_label'] . $row['seat_number'];

    $html .= '
            <tr>
                <td>' . $bookingRef . '</td>
                <td>' . htmlspecialchars($row['student_name']) . '</td>
                <td>' . htmlspecialchars($row['student_class']) . '</td>
                <td>' . htmlspecialchars($row['student_number']) . '</td>
                <td>' . $seat . '</td>
                <td>' . $row['booked_at'] . '</td>
            </tr>
    ';
}

$html .= '
        </tbody>
    </table>
</div>
';

$mpdf->WriteHTML($html);
$mpdf->Output('booking_history.pdf', \Mpdf\Output\Destination::DOWNLOAD);
exit;
?>