<?php
session_start();
if (!isset($_SESSION['booking_access']) || $_SESSION['booking_access'] !== true) {
    header("Location: booking_login.php");
    exit;
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Graduation Seat Booking</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .sticky-book-btn {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1000;
      background: #2ecc71;
      color: white;
      border: none;
      padding: 14px 28px;
      font-size: 18px;
      font-weight: bold;
      border-radius: 50px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      cursor: pointer;
    }
    .sticky-book-btn:hover {
      background: #27ae60;
    }
    body { padding-bottom: 120px; font-family: "Segoe UI", Arial, sans-serif; }
    .booking-form {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .form-group { margin-bottom: 20px; }
    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #2c3e50;
    }
    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }
  </style>
</head>
<body>
  <h2>🎓 Graduation Seat Booking</h2>

  <form action="book.php" method="POST" class="booking-form">
    <button type="submit" class="sticky-book-btn">✅ Book Selected Seats</button>

    <div class="form-group">
      <label>Student Name:</label>
      <input type="text" name="student_name" required>
    </div>
    <div class="form-group">
      <label>Class:</label>
      <input type="text" name="student_class" required>
    </div>
    <div class="form-group">
      <label>Student Number:</label>
      <input type="text" name="student_number" required>
    </div>

    <div class="seat-layout">
      <?php
      $result = $conn->query("SELECT * FROM seats ORDER BY section, row_label, seat_number");
      $currentSection = 0;
      while ($row = $result->fetch_assoc()) {
          if ($currentSection != $row['section']) {
              if ($currentSection != 0) echo "</div></div>";
              echo "<div class='section-block'>";
              echo "<h4 style='text-align:center; margin:25px 0 15px;'>Section " . $row['section'] . "</h4>";
              echo "<div class='seat-map' style='display:flex; flex-wrap:wrap; gap:8px; justify-content:center;'>";
              $currentSection = $row['section'];
          }
          $seatId = $row['id'];
          $label  = $row['section'] . "." . $row['row_label'] . $row['seat_number'];
          $status = $row['status'];
          $class = ($status == 'booked') ? 'booked' : 'available';
          $disabled = ($status == 'booked') ? 'disabled' : '';
          echo "<label class='seat $class' style='width:50px; height:50px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-weight:bold; font-size:12px; color:#fff; cursor:pointer;'>
                  <input type='checkbox' name='seat_id[]' value='$seatId' $disabled style='display:none;'>
                  <span class='seat-label'>$label</span>
                </label>";
      }
      if ($currentSection != 0) echo "</div></div>";
      ?>
    </div>
  </form>

  <p style="text-align:center; margin-top:20px;">
    <a href="booking_logout.php">🚪 Logout</a> |
    <a href="admin_dashboard.php">⬅️ Admin Dashboard</a>
  </p>

  <script>
  document.querySelectorAll('.seat').forEach(seat => {
    seat.addEventListener('click', function() {
      const checkbox = this.querySelector('input[type="checkbox"]');
      if (!checkbox.disabled) {
        checkbox.checked = !checkbox.checked;
        this.style.opacity = checkbox.checked ? '1' : '0.7';
        this.style.transform = checkbox.checked ? 'scale(1.05)' : 'scale(1)';
      }
    });
  });
  </script>
</body>
</html>