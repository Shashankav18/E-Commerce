<?php

$email = $_POST['email'];


$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbname = "shopping";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbname);

if ($conn->connect_error) {
    die('Connect Error(' . $conn->connect_errno . ')' . $conn->connect_error);
}

// Use a simplified query with a fixed value for 'totalprice'
$sql = "INSERT INTO newsletter (email) VALUES ('$email')";

$result = $conn->query($sql);

if ($result) {
    echo "Stay tunned for any updates!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>