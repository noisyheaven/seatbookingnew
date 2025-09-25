<?php
// admin_book.php
// Turn on error reporting while testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $event = trim($_POST['event'] ?? '');
    $seat  = trim($_POST['seat'] ?? '');

    if ($name === '' || $event === '' || $seat === '') {
        echo "❌ All fields required.";
    } else {
        // Example: Save booking into DB
        // require 'db.php';
        // $stmt = $mysqli->prepare("INSERT INTO bookings (name, event, seat) VALUES (?,?,?)");
        // $stmt->bind_param("sss", $name, $event, $seat);
        // $stmt->execute();

        echo "✅ Booking saved! Name: $name | Event: $event | Seats: $seat";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Seat Booking</title>
  <style>
    .seat {
      width: 40px;
      height: 40px;
      margin: 5px;
      background-color: #ccc;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      border-radius: 6px;
      cursor: pointer;
      transition: transform 0.1s ease, background-color 0.2s ease;
      user-select: none;
    }

    .seat:active {
      transform: scale(0.9); /* pressed effect */
    }

    .seat.selected {
      background-color: #4caf50;
      color: #fff;
    }

    .seat-row {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<h2>Admin Booking Page</h2>

<!-- Seat layout (add more as needed) -->
<div id="seatContainer">
  <div class="seat-row">
    <div class="seat" data-seat="A1">A1</div>
    <div class="seat" data-seat="A2">A2</div>
    <div class="seat" data-seat="A3">A3</div>
    <div class="seat" data-seat="A4">A4</div>
  </div>
  <div class="seat-row">
    <div class="seat" data-seat="B1">B1</div>
    <div class="seat" data-seat="B2">B2</div>
    <div class="seat" data-seat="B3">B3</div>
    <div class="seat" data-seat="B4">B4</div>
  </div>
</div>

<!-- Booking form -->
<form method="POST" action="">
  <input type="hidden" name="seat" id="seatInput">

  <label>
    Name:
    <input type="text" name="name">
  </label><br><br>

  <label>
    Event:
    <input type="text" name="event">
  </label><br><br>

  <button type="submit">Book Now</button>
</form>

<script>
  const seats = document.querySelectorAll(".seat");
  const seatInput = document.getElementById("seatInput");

  seats.forEach(seat => {
    seat.addEventListener("click", () => {
      seat.classList.toggle("selected");

      // collect selected seat IDs
      const selected = [...document.querySelectorAll(".seat.selected")].map(
        s => s.dataset.seat
      );

      seatInput.value = selected.join(",");
      console.log("Selected seats:", seatInput.value);
    });
  });
</script>

</body>
</html>
