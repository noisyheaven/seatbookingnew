<?php
include 'db.php';

// Handle delete — SECURE with prepared statements
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Free the seat back to available
    $stmt = $conn->prepare("SELECT seat_id FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $seatRes = $stmt->get_result();

    if ($seatRes && $seatRes->num_rows > 0) {
        $seatRow = $seatRes->fetch_assoc();
        $seatId = $seatRow['seat_id'];

        $updateStmt = $conn->prepare("UPDATE seats SET status = 'available' WHERE id = ?");
        $updateStmt->bind_param("i", $seatId);
        $updateStmt->execute();
    }

    // Delete booking
    $deleteStmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $deleteStmt->bind_param("i", $id);
    $deleteStmt->execute();

    header("Location: manage.php");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $id = intval($_POST['update_id']);
    $name = $_POST['student_name'];
    $class = $_POST['student_class'];
    $number = $_POST['student_number'];

    $stmt = $conn->prepare("UPDATE bookings SET student_name = ?, student_class = ?, student_number = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $class, $number, $id);
    $stmt->execute();

    header("Location: manage.php");
    exit;
}

// Fetch all bookings
$result = $conn->query("
    SELECT 
        b.id, 
        b.student_name, 
        b.student_class, 
        b.student_number,
        s.id AS seat_id, 
        s.section, 
        s.row_label, 
        s.seat_number, 
        b.booked_at
    FROM bookings b
    JOIN seats s ON b.seat_id = s.id
    ORDER BY b.booked_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Bookings</title>
  <style>
    /* ========== GLOBAL RESET & BASE ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f6f8fb;
      padding: 20px;
      color: #333;
    }

    h2 {
      text-align: center;
      margin: 0 0 30px;
      color: #2c3e50;
      font-size: 1.8em;
    }

    /* ========== TABLE ========== */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 14px;
      border: 1px solid #e0e0e0;
      text-align: center;
      font-size: 14px;
    }

    th {
      background: #f8f9fa;
      font-weight: 600;
      color: #2c3e50;
    }

    tr:nth-child(even) {
      background: #fafafa;
    }

    tr:hover {
      background: #f0f7ff;
      transition: background 0.2s;
    }

    /* ========== INPUTS ========== */
    input[type="text"] {
      width: 100%;
      max-width: 180px;
      padding: 6px 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      text-align: center;
    }

    /* ========== ACTIONS ========== */
    .actions {
      display: flex;
      justify-content: center;
      gap: 8px;
      white-space: nowrap;
    }

    .actions button, .actions a {
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
    }

    .update-btn {
      background: #2b9bff;
      color: #fff;
    }

    .update-btn:hover {
      background: #1a73d8;
      transform: translateY(-1px);
    }

    .delete-btn {
      background: #ff6b6b;
      color: #fff;
    }

    .delete-btn:hover {
      background: #e55a5a;
      transform: translateY(-1px);
    }

    .help-tip {
      font-size: 0.8em;
      color: #999;
      cursor: help;
      margin-left: 4px;
    }

    /* ========== BACK LINK ========== */
    .back-link {
      text-align: center;
      margin-top: 30px;
    }

    .back-link a {
      color: #3498db;
      text-decoration: none;
      font-weight: 500;
    }

    .back-link a:hover {
      text-decoration: underline;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
      input[type="text"] {
        max-width: 120px;
        font-size: 13px;
      }
      th, td {
        padding: 10px 8px;
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <h2>⚙️ Manage Bookings</h2>

  <table>
    <tr>
      <th>
        Booking #
        <span class="help-tip" title="Unique reference number for this booking">ⓘ</span>
      </th>
      <th>Student Name</th>
      <th>Class</th>
      <th>Student Number</th>
      <th>Seat</th>
      <th>Booked At</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <form method="POST" action="manage.php">
          <td title="Booking Reference Number">
            BK-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?>
          </td>
          <td><input type="text" name="student_name" value="<?= htmlspecialchars($row['student_name']) ?>" title="Edit student's full name"></td>
          <td><input type="text" name="student_class" value="<?= htmlspecialchars($row['student_class']) ?>" title="Edit student's class (e.g., 10A)"></td>
          <td><input type="text" name="student_number" value="<?= htmlspecialchars($row['student_number']) ?>" title="Edit student's ID number"></td>
          <td><?= htmlspecialchars($row['section']) ?>.<?= htmlspecialchars($row['row_label']) ?><?= htmlspecialchars($row['seat_number']) ?></td>
          <td><?= htmlspecialchars($row['booked_at']) ?></td>
          <td class="actions">
            <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
            <button type="submit" class="update-btn" title="Save changes to student's name, class, or number">
              💾 Update Student
            </button>
            <a 
              class="delete-btn" 
              href="manage.php?delete=<?= $row['id'] ?>" 
              onclick="return confirm('Are you sure you want to delete booking BK-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?>? This will free up seat <?= htmlspecialchars($row['section']) ?>.<?= htmlspecialchars($row['row_label']) ?><?= htmlspecialchars($row['seat_number']) ?>.')"
              title="Delete this booking and make the seat available again"
            >
              🗑 Delete
            </a>
          </td>
        </form>
      </tr>
    <?php endwhile; ?>
  </table>

  <p class="back-link">
    <a href="admin_dashboard.php">⬅️ Back to Admin Dashboard</a>
  </p>
</body>
</html>