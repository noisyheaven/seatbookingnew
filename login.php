<?php
session_start();

// If already logged in, go to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // ⚠️ DEMO ONLY — Replace with database check in production
    $valid_username = 'admin';
    $valid_password = 'password123'; // CHANGE THIS!

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['username'] = $username;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "❌ Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🔐 Admin Login</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 420px;
      text-align: center;
    }
    h2 {
      margin: 0 0 25px;
      color: #2c3e50;
      font-size: 1.8em;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
      transition: border 0.3s;
    }
    input:focus {
      border-color: #2b9bff;
      outline: none;
    }
    button {
      width: 100%;
      padding: 14px;
      background: #2b9bff;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.3s;
    }
    button:hover {
      background: #1a73d8;
    }
    .error {
      color: #e74c3c;
      margin: 15px 0;
      font-weight: 500;
      padding: 10px;
      background: #fdf2f2;
      border-radius: 6px;
      border: 1px solid #fbd5d5;
    }
    .footer {
      margin-top: 25px;
      font-size: 14px;
      color: #7f8c8d;
    }
    .back-link {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 24px;
      background: #f8f9fa;
      color: #2c3e50;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 500;
      border: 1px solid #ddd;
      transition: all 0.2s;
    }
    .back-link:hover {
      background: #e9ecef;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>🔐 Admin Login</h2>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required autofocus>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">🔓 Log In</button>
    </form>

    <a href="seat_layout.php" class="back-link">⬅️ Back to Seat Layout</a>

    <div class="footer">
      For authorized personnel only.
    </div>
  </div>
</body>
</html>