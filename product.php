<!DOCTYPE html>
<html>
<body>

<?php
session_start();

// initializing variables
$username = "";
$email    = "";
$errors = array(); 

// connect to the database
$db = mysqli_connect('localhost', 'root', '', 'theater_db');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$sql = "SELECT id, username, email, img FROM users";
$result = $db->query($sql);

if ($result->num_rows > 1) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        print "<br> id: ". $row["id"]. "<br> - Name: ". $row["username"]. "<br> - Email: " . $row["email"] . "<br>";
        print "<img src=\"".$row["img"]."\">";
    }
} else {
    print "0 results";
}

// Do not close the connection here; move this after handling form submission
// $db->close(); 
?>  



</body>
</html>
