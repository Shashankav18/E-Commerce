<?php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'shopping';

$conn = new mysqli($server, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // echo "<script>alert('Connection is successful');</script>"; // You can uncomment this for debugging
}
?>
