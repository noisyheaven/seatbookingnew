<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Graduation Seat Booking</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>🎓 Graduation Seat Booking</h2>

  <form action="book.php" method="POST">
    <label>Student Name:</label>
    <input type="text" name="student_name" required><br><br>

    <label>Class:</label>
    <input type="text" name="student_class" required><br><br>

    <label>Student Number:</label>
    <input type="text" name="student_number" required><br><br>

    <div class="seat-layout">
      <?php
      $result = $conn->query("SELECT * FROM seats ORDER BY section, row_label, seat_number");
      $currentSection = 0;

      while ($row = $result->fetch_assoc()) {
          if ($currentSection != $row['section']) {
              if ($currentSection != 0) {
                  echo "</div></div>"; // close seat-map + section-block
              }
              // start new section
              echo "<div class='section-block'>";
              echo "<h4>Section " . $row['section'] . "</h4>";
              echo "<div class='seat-map'>";
              $currentSection = $row['section'];
          }

          $seatId = $row['id'];
          $label  = $row['section'] . "." . $row['row_label'] . $row['seat_number'];
          $status = $row['status'];

          $class = ($status == 'booked') ? 'booked' : 'available';
          $disabled = ($status == 'booked') ? 'disabled' : '';

          echo "<label class='seat $class'>
                  <input type='checkbox' name='seat_id[]' value='$seatId' $disabled>
                  <span class='seat-label'>$label</span>
                </label>";
      }
      // close last section
      if ($currentSection != 0) {
          echo "</div></div>";
      }
      ?>
    </div>

    <br>
    <button type="submit">✅ Book Selected Seats</button>
  </form>
</body>
</html>
<p style="text-align:center; margin-top:20px;">
  <a href="admin_dashboard.php">⬅️ Back to Admin Dashboard</a>
</p>
