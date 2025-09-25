<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎓 Graduation Seat Layout</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .section-block {
      margin-bottom: 40px;
    }
    .seat-map {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      justify-content: center;
      margin-top: 15px;
    }
    .seat {
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      font-weight: bold;
      font-size: 12px;
      color: #fff;
      cursor: default;
    }
    .available { background: #2ecc71; }
    .booked { background: #e74c3c; }
    .seat-label {
      text-align: center;
    }
    .admin-cta {
      text-align: center;
      margin-top: 30px;
      padding: 20px;
    }
    .admin-cta a {
      display: inline-block;
      padding: 12px 24px;
      background: #3498db;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 500;
    }
    .admin-cta a:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <!-- ✅ ONLY ONE SUCCESS MESSAGE BLOCK -->
  <?php if (isset($_GET['success'])): ?>
  <div style="text-align: center; color: green; margin: 20px; font-weight: bold; font-size: 1.2em;">
    ✅ Booking successful!
    <?php if (!empty($_GET['receipt'])): ?>
      <br>
      <a href="receipts/<?= htmlspecialchars($_GET['receipt']) ?>" 
         download 
         style="color: #2b9bff; text-decoration: underline; font-size: 1em;">
        📥 Download Your Receipt
      </a>
    <?php else: ?>
      <br><small>Receipt will be available shortly.</small>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <h1 style="text-align:center;">🎓 Graduation Seat Layout</h1>

  <div class="seat-layout">
    <?php
    $sections = [1, 2, 3, 4];
    foreach ($sections as $section) {
        echo "<div class='section-block'>";
        echo "<h4 style='text-align:center;'>Section $section</h4>";
        echo "<div class='seat-map'>";

        $query = "SELECT * FROM seats WHERE section = $section ORDER BY row_label, seat_number";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            $label = $section . "." . $row['row_label'] . $row['seat_number'];
            $statusClass = $row['status'] == 'booked' ? 'booked' : 'available';

            echo "<div class='seat $statusClass'>
                    <span class='seat-label'>$label</span>
                  </div>";
        }

        echo "</div>";
        echo "</div>";
    }
    ?>
  </div>

  <div class="admin-cta">
    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
      <a href="admin_dashboard.php">🔑 Go to Admin Dashboard</a>
    <?php else: ?>
      <a href="login.php">🔐 Admin Login</a>
    <?php endif; ?>
  </div>
</body>
</html>