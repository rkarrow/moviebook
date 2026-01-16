<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "";  // Your MySQL password
$dbname = "theater_db";  // Your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all available theaters (locations, dates, and times)
$sql = "SELECT DISTINCT location, date, time FROM bookings";
$result = $conn->query($sql);
$locations = [];
$dates = [];
$times = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $locations[$row['location']] = $row['location'];
        $dates[$row['date']] = $row['date'];
        $times[$row['time']] = $row['time'];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location = $_POST['location'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Ensure the required fields are set
    if (!empty($location) && !empty($date) && !empty($time)) {
        // Prepare and bind the SQL statement
        $stmt = $conn->prepare("INSERT INTO bookings (location, date, time) VALUES (?, ?, ?)");
        if ($stmt === false) {
            die('Error preparing the statement: ' . $conn->error);
        }
        $stmt->bind_param("sss", $location, $date, $time);

        // Execute and check if successful
        if ($stmt->execute()) {
            echo "<script>
                    alert('Booking Successful!');
                    window.location.href = 'selectseats.php';
                  </script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "<script>alert('Please select location, date, and time.');</script>";
    }
}

// Safely close the database connection, ensuring it's only closed once
if (isset($conn) && $conn->ping()) {
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Movie Booking</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 0;
      color:white;
      background-size:cover;
      background-image:url("image/backg.jpg")
      
    }

    .container {
      width: 80%;
      margin: 0 auto;
    }

    h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    .location-section, .date-section, .time-section {
      margin-bottom: 30px;
    }

    button {
      background: linear-gradient(to right, #40E0D0, #000080); /* Turquoise to Navy */
      border: 1px solid #ccc;
      border-radius: 15px; 
      padding: 10px 20px;
      margin: 5px;
      cursor: pointer;
      color:white:
    
   
    }

    button.active {
      background-color: #333;
      color: white;
    }

    .locations, .dates, .time-options {
      display: flex;
      gap: 10px;
    }

    .time-options {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
    }

    .premium, .regular {
      margin-bottom: 20px;
    }

    .proceed-btn{
      background: linear-gradient(to right,orange, #000080); /* Turquoise to Navy */
      color:white;
      width:50px'
      
    }

.proceed-btn:hover {
    background-color: #555; /* Change background color on hover */
}


 

    .summary {
      margin-top: 20px;
      background-color: black;
      padding: 10px;
      
    }

    .message {
      margin-top: 20px;
      color: green;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Location Section -->
  <div class="container">
    <h1>Book Now</h1>

    <div class="location-section">
      <h2>Location</h2>
      <div class="locations">
        <!-- Populate Locations Dynamically from the Database -->
        <?php foreach($locations as $location): ?>
          <button class="location-btn"><?php echo $location; ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Date Section -->
    <div class="date-section">
      <h2>Date</h2>
      <div class="dates">
        <!-- Populate Dates Dynamically from the Database -->
        <?php foreach($dates as $date): ?>
          <button class="date-btn"><?php echo $date; ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Time Section -->
    <div class="time-section">
      <h2>Time</h2>
      <div class="time-options">
        <!-- Populate Times Dynamically from the Database -->
        <?php foreach($times as $time): ?>
          <button class="time-btn"><?php echo $time; ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Summary Section -->
    <div class="summary">
      <h3>Selected Details:</h3>
      <p id="selected-location">Location: None</p>
      <p id="selected-date">Date: None</p>
      <p id="selected-time">Time: None</p>
    </div>

    <!-- Proceed Button -->
    <div class="checkout">
      <form method="POST" action="">
        <input type="hidden" name="location" id="form-location" value="">
        <input type="hidden" name="date" id="form-date" value="">
        <input type="hidden" name="time" id="form-time" value="">
        <div class="checkout">
        <button class="proceed-btn">Proceed</button>
      </form>
    </div>
  </div>
  
  <script>
    let selectedLocation = "None";
    let selectedDate = "None";
    let selectedTime = "None";

    // Location selection
    document.querySelectorAll('.location-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.location-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        selectedLocation = button.textContent.trim();
        document.getElementById('selected-location').textContent = `Location: ${selectedLocation}`;
        document.getElementById('form-location').value = selectedLocation;
      });
    });

    // Date selection
    document.querySelectorAll('.date-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.date-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        selectedDate = button.textContent.trim();
        document.getElementById('selected-date').textContent = `Date: ${selectedDate}`;
        document.getElementById('form-date').value = selectedDate;
      });
    });

    // Time selection
    document.querySelectorAll('.time-btn').forEach(button => {
      button.addEventListener('click', () => {
        document.querySelectorAll('.time-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        selectedTime = button.textContent.trim();
        document.getElementById('selected-time').textContent = `Time: ${selectedTime}`;
        document.getElementById('form-time').value = selectedTime;
      });
    });

    document.querySelector('.proceed-btn').addEventListener('click', () => {
      alert('Proceed to checkout');
      // Redirect to the next page
      window.location.href = 'selectseats.php';
    });
  
  </script>

</body>
</html>

