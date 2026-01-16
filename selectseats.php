<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "theater_db";  // Your database name
$message = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selectedSeats = $_POST['selectedSeats']; // Get selected seats from form
    $totalPrice = $_POST['totalPrice']; // Get total price from form

    // Create a connection to the database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . htmlspecialchars($conn->connect_error));
    }

    // Insert the seat booking information into the reservations table
    $sql = "INSERT INTO reservations (seats, total_price) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param("ss", $selectedSeats, $totalPrice);

        // Execute the prepared statement
        if ($stmt->execute()) {
            $message = "Reservation saved successfully."; // Success message
        } else {
            $message = "Error: " . htmlspecialchars($stmt->error); // Error message
        }

        // Close the statement
        $stmt->close();
    } else {
        $message = "Prepare failed: " . htmlspecialchars($conn->error); // Error message
    }

    // Close the database connection
    $conn->close();

    // Redirect to a confirmation page or the same page
    header("Location: selectseats.php"); 
    exit(); // Ensure no further code is executed after the redirect
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seat Selection</title>
  <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-size: cover;
        color: white;
        background-image: url("image/seat.jpeg");
      }

      .container {
        width: 80%;
        margin: 0 auto;
      }

      h2 {
        font-size: 50px;
        margin-bottom: 20px;
        color: white;
      }

      .seat-layout {
        display: grid;
        grid-template-columns: repeat(10, 1fr);
        gap: 10px;
        margin-bottom: 30px;
      }

      .seat {
        background: linear-gradient(to right, #FF0000, #800080, #0000FF);
        border: 1px solid #ccc;
        padding: 15px;
        cursor: pointer;
        text-align: center;
        border-radius: 20px;
      }

      .seat.selected {
        background-color: #333;
        color: white;
      }

      .screen {
        background-color: black;
        padding: 15px;
        text-align: center;
        margin-bottom: 30px;
        font-size: 20px;
      }

      .summary {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
      }

      .total, .selected-seats {
        font-size: 20px;
      }

      .actions {
        display: flex;
        gap: 10px;
      }

      .btn {
        background-color: #333;
        color: white;
        padding: 10px 20px;
        width: 100px;
        height: 50px;
        border: none;
        cursor: pointer;
      }

      .btn.back-btn {
        background-color: #ddd;
        color: black;
        border-radius: 15px;
      }

      .btn.proceed-btn:disabled {
        background-color: orange;
        cursor: not-allowed;
        border-radius: 15px;
      }
      
      .btn.proceed-btn:enabled {
        background-color: orange;
        cursor: pointer;
        border-radius: 15px;
      }
      .next{
        border-radius:15px;
        background-color:red;
        width:100px;
        height:70px;
        color:white;
      }
  </style>
</head>
<body>

  <div class="container">
      <h2>Select Your Seats</h2>
      
      <!-- Seat Layout -->
      <div class="seat-layout">
        <?php
          $rows = ['A', 'B', 'C', 'D', 'E', 'F'];
          foreach ($rows as $row) {
            for ($i = 1; $i <= 10; $i++) {
              echo '<button class="seat">' . $row . $i . '</button>';
            }
          }
        ?>
      </div>

      <div class="screen">Screen</div>

      <!-- Booking Summary -->
      <div class="summary">
        <div class="total">
          <p><strong>TOTAL</strong></p>
          <p id="total-price">Rs 0.00</p>
        </div>
        <div class="selected-seats">
          <p><strong>SEATS</strong></p>
          <p id="selected-seats">None</p>
        </div>
        <div class="actions">
          <button class="btn back-btn" onclick="window.location.href='adminweb.php'">Back</button>
          <button class="btn proceed-btn" onclick="proceedToPayment()" >Proceed Payment</button>
    

        </div>
      </div>

      <!-- Form to submit booking -->
      <form id="booking-form" method="POST" style="display:none;">
          <input type="hidden" name="selectedSeats" id="form-seats">
          <input type="hidden" name="totalPrice" id="form-price">
      </form>

      <!-- Message for result -->
      <p style="color: green;" id="message"><?php echo $message; ?></p>
  </div>

  <script>
      let selectedSeats = [];
      let seatPrice = 300; // Price per seat

      document.querySelectorAll('.seat').forEach(seat => {
        seat.addEventListener('click', () => {
          seat.classList.toggle('selected');
          let seatNumber = seat.innerText;

          if (selectedSeats.includes(seatNumber)) {
            selectedSeats = selectedSeats.filter(s => s !== seatNumber);
          } else {
            selectedSeats.push(seatNumber);
          }

          updateSummary();
        });
      });

      function updateSummary() {
        let total = selectedSeats.length * seatPrice;
        document.getElementById('total-price').innerText = 'Rs ' + total + '.00';
        document.getElementById('selected-seats').innerText = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'None';
        document.querySelector('.proceed-btn').disabled = selectedSeats.length === 0;
      }


      function proceedToPayment() {
      if (selectedSeats.length === 0) {
        alert("Please select at least one seat.");
      } else {
        // Save selected seats and total payment to localStorage
        localStorage.setItem('selectedSeats', JSON.stringify(selectedSeats));
        localStorage.setItem('totalPayment', selectedSeats.length * seatPrice);

        // Redirect to payment details page
        window.location.href = 'contact.php';
      }
    }
  </script>

</body>
</html>
