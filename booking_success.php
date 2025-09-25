<?php
$bookingNumber = $_GET['booking'] ?? '';
if (empty($bookingNumber)) {
    header("Location: booking.php");
    exit;
}
$filename = "receipt_{$bookingNumber}.pdf";
$filepath = "receipts/{$filename}";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmed</title>
  <style>
    body { font-family: Arial; text-align: center; padding: 50px; background: #f5f7fa; }
    .card { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h1 { color: #27ae60; }
    .booking-id { font-size: 1.2em; margin: 20px 0; padding: 10px; background: #e8f4f8; border-radius: 6px; }
    a { display: inline-block; margin: 10px; padding: 10px 20px; background: #2b9bff; color: white; text-decoration: none; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="card">
    <h1>✅ Booking Confirmed!</h1>
    <div class="booking-id"><?= htmlspecialchars($bookingNumber) ?></div>
    <?php if (file_exists($filepath)): ?>
      <a href="<?= htmlspecialchars($filepath) ?>" target="_blank">📄 View Receipt</a>
      <a href="<?= htmlspecialchars($filepath) ?>" download>⬇️ Download Receipt</a>
    <?php else: ?>
      <p>Receipt not available.</p>
    <?php endif; ?>
    <p><a href="seat_layout.php">← Back to Seat Layout</a></p>
  </div>
</body>
</html>