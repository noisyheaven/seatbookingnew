<?php
session_start();

// Change this to your own admin password
$ADMIN_PASSWORD = "secret123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'] ?? '';
    if ($password === $ADMIN_PASSWORD) {
        $_SESSION['admin'] = true;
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
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>🔑 Admin Login</h1>
<form method="POST" style="max-width:300px; margin:20px auto; text-align:center;">
    <input type="password" name="password" placeholder="Enter admin password" required style="padding:10px; width:100%; margin-bottom:10px;">
    <br>
    <button type="submit">Login</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
<p style="text-align:center;"><a href="index.php">⬅ Back</a></p>
</body>
</html>
