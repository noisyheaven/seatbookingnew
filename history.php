<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking History</title>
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

    /* ========== FILTER FORM ========== */
    .filter-container {
      max-width: 900px;
      margin: 0 auto;
    }

    .filter-form {
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .filter-form label {
      font-weight: 600;
      margin-right: 6px;
      color: #34495e;
    }

    .filter-form input,
    .filter-form select {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .filter-form button {
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      background: #2b9bff;
      color: #fff;
      cursor: pointer;
      font-weight: 500;
    }

    .filter-form button:hover {
      background: #1a73d8;
    }

    .clear-filters {
      position: absolute;
      right: 20px;
      top: 20px;
      font-size: 13px;
      color: #e74c3c;
      text-decoration: none;
      font-weight: 500;
    }

    .clear-filters:hover {
      text-decoration: underline;
    }

    /* ========== TABLE & DATA ========== */
    .data-container {
      margin: 30px auto 0;
      width: 90%;
      max-width: 1000px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    th {
      background: #f2f5f9;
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

    .help-tip {
      font-size: 0.8em;
      color: #999;
      cursor: help;
      margin-left: 4px;
    }

    /* ========== RECEIPT BUTTON ========== */
    .receipt-link {
      display: inline-block;
      padding: 6px 12px;
      background: #3498db;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-size: 13px;
      margin: 0 auto;
    }
    .receipt-link:hover {
      background: #2980b9;
    }
    .receipt-na {
      color: #95a5a6;
      font-style: italic;
    }

    /* ========== EXPORT BUTTONS ========== */
    .export-buttons {
      text-align: center;
      margin: 30px 0;
    }

    .export-buttons button {
      margin: 0 8px;
      padding: 10px 18px;
      border: none;
      border-radius: 8px;
      background: #4caf50;
      color: #fff;
      cursor: pointer;
      font-weight: 500;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .export-buttons button:hover {
      background: #43a047;
      transform: translateY(-1px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      transition: all 0.2s;
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
      text-align: center;
      margin: 50px auto 0;
      padding: 40px;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.06);
      max-width: 600px;
      border: 2px dashed #bdc3c7;
      animation: fadeInUp 0.6s ease-out;
    }

    .empty-state h3 {
      margin: 0 0 15px;
      color: #2c3e50;
      font-size: 1.5em;
    }

    .empty-state p {
      margin: 10px 0 0;
      font-style: normal;
      color: #95a5a6;
    }

    .emoji-large {
      font-size: 2.5em;
      display: block;
      margin-bottom: 15px;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ========== BACK LINK ========== */
    .back-link {
      text-align: center;
      margin-top: 40px;
    }

    .back-link a {
      color: #3498db;
      text-decoration: none;
      font-weight: 500;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>📋 Booking History</h2>

  <!-- FILTERS -->
  <div class="filter-container">
    <form method="GET" class="filter-form">
      <div>
        <label>Class:</label>
        <input type="text" name="class" value="<?= isset($_GET['class']) ? htmlspecialchars($_GET['class']) : '' ?>" placeholder="e.g. 10A">
      </div>
      <div>
        <label>Section:</label>
        <select name="section">
          <option value="">All Sections</option>
          <?php for ($i = 1; $i <= 4; $i++): ?>
            <option value="<?= $i ?>" <?= (isset($_GET['section']) && $_GET['section'] == $i) ? 'selected' : '' ?>>
              Section <?= $i ?>
            </option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <label>Date From:</label>
        <input type="date" name="from" value="<?= isset($_GET['from']) ? htmlspecialchars($_GET['from']) : '' ?>">
      </div>
      <div>
        <label>Date To:</label>
        <input type="date" name="to" value="<?= isset($_GET['to']) ? htmlspecialchars($_GET['to']) : '' ?>">
      </div>
      <div style="display: flex; gap: 10px; align-items: center;">
        <button type="submit">🔍 Apply Filters</button>
        <a href="history.php" style="text-decoration: none; color: #7f8c8d; font-size: 14px;">↻ Reset</a>
      </div>
      <?php if (!empty($_GET)): ?>
        <a href="history.php" class="clear-filters">🗑️ Clear All Filters</a>
      <?php endif; ?>
    </form>
  </div>

  <?php
    // Build query — include booking_session_id if it exists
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
  ?>

  <!-- DATA DISPLAY -->
  <div class="data-container">
    <?php if ($result && $result->num_rows > 0): ?>
      <table>
        <tr>
          <th>Booking # <span class="help-tip" title="Unique reference number">ⓘ</span></th>
          <th>Student Name</th>
          <th>Class</th>
          <th>Student Number</th>
          <th>Seat</th>
          <th>Booked At</th>
          <th>Receipt</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
          <?php
          // Determine receipt filename
          $bookingRef = 'BK-' . str_pad($row['id'], 4, '0', STR_PAD_LEFT);
          $safeName = preg_replace('/[^a-zA-Z0-9]/', '_', $row['student_name']);
          $safeClass = preg_replace('/[^a-zA-Z0-9]/', '_', $row['student_class']);
          $safeName = substr($safeName, 0, 30);
          $safeClass = substr($safeClass, 0, 20);

          // If booking_session_id exists, use the FIRST id in that session for filename
          if (!empty($row['booking_session_id'])) {
              $firstIdQuery = "SELECT MIN(id) as first_id FROM bookings WHERE booking_session_id = ?";
              $firstIdStmt = $conn->prepare($firstIdQuery);
              $firstIdStmt->bind_param("s", $row['booking_session_id']);
              $firstIdStmt->execute();
              $firstIdResult = $firstIdStmt->get_result()->fetch_assoc();
              $firstId = $firstIdResult['first_id'] ?? $row['id'];
              $bookingRef = 'BK-' . str_pad($firstId, 4, '0', STR_PAD_LEFT);
          }

          $receiptFilename = $safeName . '_' . $safeClass . '_' . $bookingRef . '.pdf';
          $receiptPath = 'receipts/' . $receiptFilename;
          $receiptExists = file_exists(__DIR__ . '/receipts/' . $receiptFilename);
          ?>
          <tr>
            <td title="Booking Reference Number"><?= $bookingRef ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['student_class']) ?></td>
            <td><?= htmlspecialchars($row['student_number']) ?></td>
            <td><?= htmlspecialchars($row['section']) ?>.<?= htmlspecialchars($row['row_label']) ?><?= htmlspecialchars($row['seat_number']) ?></td>
            <td><?= htmlspecialchars($row['booked_at']) ?></td>
            <td>
              <?php if ($receiptExists): ?>
                <a href="<?= htmlspecialchars($receiptPath) ?>" class="receipt-link" download>📄 Download</a>
              <?php else: ?>
                <span class="receipt-na">Not available</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>

      <div class="export-buttons">
        <form method="GET" action="export_excel.php" style="display:inline;">
          <?php foreach ($_GET as $key => $value): ?>
            <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
          <?php endforeach; ?>
          <button type="submit">📊 Export to Excel</button>
        </form>

        <form method="GET" action="export_pdf.php" style="display:inline;">
          <?php foreach ($_GET as $key => $value): ?>
            <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
          <?php endforeach; ?>
          <button type="submit">📑 Export to PDF</button>
        </form>
      </div>

    <?php else: ?>
      <div class="empty-state">
        <span class="emoji-large">🪑</span>
        <h3>No Bookings Found</h3>
        <p>Try adjusting your filters — or maybe everyone’s taking a break! 😊</p>
        <p><small>Tip: Clear filters to see all records.</small></p>
      </div>
    <?php endif; ?>
  </div>

  <p class="back-link">
    <a href="admin_dashboard.php">⬅️ Back to Admin Dashboard</a>
  </p>
</body>
</html>