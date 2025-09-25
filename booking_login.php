<?php
session_start();

// Change this password to whatever you want
$BOOKING_PASSWORD = "secret123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'] ?? '';
    if ($password === $BOOKING_PASSWORD) {
        $_SESSION['booking_access'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "❌ Wrong password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>🔑 Booking Login</h1>
<form method="POST" style="max-width:300px; margin:20px auto; text-align:center;">
    <input type="password" name="password" placeholder="Enter booking password" required style="padding:10px; width:100%; margin-bottom:10px;">
    <br>
    <button type="submit">Login</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
<p style="text-align:center;"><a href="home.php">⬅ Back to Seat Layout</a></p>
</body>
</html>
