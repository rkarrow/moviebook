<?php
include 'admin/db_connect.php'; // Database connection
$ts = $conn->query("SELECT * FROM theater_settings WHERE theater_id=" . $_GET['id']);
$data = array();
$seat_group = [];
$seat_count = [];

// Fetch seat groups and counts
<?php
$servername = "localhost"; 
$username = "root";
$password = ""; 
$dbname = "theater_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerName = $_POST['name'];
    $customerEmail = $_POST['email'];
    $customerPhone = $_POST['phone'];

    // Prepare and bind
    $sql = "INSERT INTO contact_details (name, email, phone) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql); // Prepare the statement
	
    
    if ($stmt === false) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("sss", $customerName, $customerEmail, $customerPhone);


    // Execute and check if successful
    if ($stmt->execute()) {
        echo "<script>alert('Booking successful!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Details</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 80%;
      margin: 0 auto;
      padding: 20px;
    }
    h2 {
      font-size: 24px;
      margin-bottom: 20px;
    }
    .summary {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .total, .selected-seats {
      font-size: 20px;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      font-size: 16px;
      display: block;
      margin-bottom: 5px;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      background-color: #333;
      color: white;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }
    .btn.submit-btn {
      margin-top: 20px;
      width: 50%;
    }
    .back {
      width: 30%;
      background-color: #333;
      color: white;
      padding: 10px 20px;
      border: none;
      cursor: pointer;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Booking Details</h2>

    <!-- Booking Summary -->
    <div class="summary">
      <div class="selected-seats">
        <p><strong>Selected Seats:</strong></p>
        <p id="selected-seats"></p>
      </div>
      <div class="total">
        <p><strong>Total Payment:</strong></p>
        <p id="total-payment"></p>
      </div>
    </div>

    <!-- Customer Details Form -->
    <form id="payment-form" method="POST">
      <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
      </div>
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
      </div>
      <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone" required>
      </div>
      <input type="hidden" id="seats" name="seats">
      <input type="hidden" id="totalPayment" name="totalPayment">
	  <button type="submit" class="btn submit-btn" onclick="window.location.href='carddetails.php'">Confirm Payment</button>
      <button type="button" class="back" onclick="window.location.href='selectseat.php'">Back</button>
    </form>
  </div>

  <script>
    let selectedSeats = JSON.parse(localStorage.getItem('selectedSeats')) || [];
    let totalPayment = localStorage.getItem('totalPayment') || '0';

    document.getElementById('selected-seats').innerText = selectedSeats.join(', ');
    document.getElementById('total-payment').innerText = 'Rs ' + totalPayment + '.00';

    // Set values for hidden inputs
    document.getElementById('seats').value = selectedSeats.join(', ');
    document.getElementById('totalPayment').value = totalPayment;
	
      console.log('Payment Details Submitted:', formData);
      // You can add your logic for payment processing here

      alert('Payment details!\n\n' +
        'Name: ' + customerName + '\n' +
        'Email: ' + customerEmail + '\n' +
        'Phone: ' + customerPhone + '\n' +
        'Seats: ' + selectedSeats.join(', ') + '\n' +
        'Total: Rs ' + totalPayment + '.00');
		

    document.getElementById('payment-form').addEventListener('submit', (event) => {
        event.preventDefault(); 

    
        window.location.href = 'carddetails.php'; 
    });
</script>

 


</body>
</html>
