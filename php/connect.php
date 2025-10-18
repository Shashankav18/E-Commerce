<?php
$sec = $_POST['sec'];
$quantity = $_POST['quantity'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$payment = $_POST['payment'];
$address = $_POST['address'];
$totalprice = $_POST['totalprice'];

$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbname = "shopping";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbname);

if ($conn->connect_error) {
    die('Connect Error(' . $conn->connect_errno . ')' . $conn->connect_error);
}

// Use a simplified query with a fixed value for 'totalprice'
$sql = "INSERT INTO shopnow (product, quantity, name, email, phone, payment, address, totalprice) VALUES ('$sec', $quantity, '$name', '$email', '$phone', '$payment', '$address', '$totalprice')";

$result = $conn->query($sql);

if ($result) {
    echo "<script type='text/javascript'> 
              alert('Order is shipped!🛍️');
              setTimeout(function(){
                  window.location.href = 'form.html'; 
              }); 
              </script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>