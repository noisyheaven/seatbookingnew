<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Seat Layout (View Only)</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1 style="text-align:center;">🎓 Graduation Seat Layout</h1>

  <div class="seat-layout">
    <?php
    $sections = [1, 2, 3, 4];
    foreach ($sections as $section) {
        echo "<div class='section-block'>";
        echo "<h4>Section $section</h4>";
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

        echo "</div>"; // close seat-map
        echo "</div>"; // close section-block
    }
    ?>
  </div>

  <p style="text-align:center; margin-top:20px;">
    <a href="admin_dashboard.php">🔑 Admin Dashboard</a>
  </p>
</body>
</html>
