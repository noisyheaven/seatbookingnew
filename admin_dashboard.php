<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f6f8fb;
      padding: 20px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e0e0e0;
    }
    h1 {
      color: #2c3e50;
      margin: 0;
    }
    .logout-btn {
      background: #e74c3c;
      color: #fff;
      padding: 8px 16px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
    }
    .logout-btn:hover {
      background: #c0392b;
    }
    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .card {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      text-align: center;
    }
    .card h3 {
      margin: 0 0 15px;
      color: #2c3e50;
    }
    .card a {
      display: inline-block;
      padding: 10px 20px;
      background: #2b9bff;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 500;
    }
    .card a:hover {
      background: #1a73d8;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>🎓 Admin Dashboard</h1>
    <a href="logout.php" class="logout-btn">🚪 Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
  </div>

  <div class="card-container">
    <div class="card">
      <h3>BOOK NOW</h3>
      <a href="index.php">✏️ BOOK NOW</a>
    </div>
    <div class="card">
      <h3>Manage Bookings</h3>
      <a href="manage.php">✏️ Edit or Delete</a>
    </div>
    <div class="card">
      <h3>Booking History</h3>
      <a href="history.php">📋 View & Export</a>
    </div>
    <div class="card">
      <h3>Seat Layout</h3>
      <a href="seat_layout.php">🪑 View Seats</a>
    </div>
  </div>
</body>
</html>