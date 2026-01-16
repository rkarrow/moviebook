<?php
// Fetch booking details for updating
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "theater_db";
$message = "";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM bookings WHERE id=$id";
    $result = $conn->query($sql);
    $booking = $result->fetch_assoc();
}

// Handle Update Booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_booking'])) {
    $id = $_POST['id'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
    $sql = "UPDATE bookings SET location='$location', date='$date', time='$time' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php");
        exit();
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 20px auto;
        }
        input[type="text"], input[type="date"], input[type="time"] {
            padding: 10px;
            margin: 10px;
            width: calc(33.33% - 40px);
        }
        button {
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Update Booking</h1>
    
    <!-- Update Booking Form -->
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
        <input type="text" name="location" value="<?php echo $booking['location']; ?>" required>
        <input type="date" name="date" value="<?php echo $booking['date']; ?>" required>
        <input type="time" name="time" value="<?php echo $booking['time']; ?>" required>
        <button type="submit" name="update_booking">Update Booking</button>
    </form>
</div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
