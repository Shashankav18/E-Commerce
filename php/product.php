<?php
session_start();

include("php/db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $brand = $_POST['brand'];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $details = $_POST['details'];
    $totalprice = $_POST['totalprice'];
    $admin_id = $_POST['admin_id'];

    // Prepare and bind the SQL statement
    $stmt = $con->prepare("INSERT INTO product (brand, product, quantity, price, details, totalprice, admin_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisssi", $brand, $product, $quantity, $price, $details, $totalprice, $admin_id);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script type='text/javascript'> 
                  alert('Product is added!🛍️');
                  setTimeout(function(){
                      window.location.href = 'php/product.php'; 
                  }); 
                  </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}
?>




<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="css/style/style2.css" />
    <title>Product</title>
  </head>
  <body>
    <section class="container">
      <header>Product</header>
      <form class="form" method="post">
        <div class="input-box">
          <label>Brand</label>
          <input type="text" placeholder="Enter the brand" name="brand" required />
               <div class="input-box">
          <label>Product Name</label>
          <input type="text" placeholder="Enter the quantity" name="product" required />
           <div class="input-box">
    <label>Quantity</label>
    <input type="text" placeholder="Enter the quantity" name="quantity" required />
        </div>
        <div class="input-box">
    <label>Price</label>
    <input type="text" placeholder="Enter the price of that product" name="price" required />
    </div>
       
    
        <div class="input-box">
          <label>Product details</label>
          <input type="textarea" placeholder="Enter the details of the product" name="details" required />
        </div>
        <div class="input-box">
    <label>TotalPrice</label>
    <input type="text" name="totalprice" readonly required />
  </div>
        <div class="input-box">
          <label>Admin id</label>
          <input type="text" name="admin_id" placeholder="enter the admin id" />
        </div>
        <button name="Submit">Add Product</button>
        <br><br>
       
      </form>
    </section>
    <script>
    // Function to calculate total price
    function calculateTotalPrice() {
        var quantity = parseFloat(document.getElementsByName("quantity")[0].value);
        var price = parseFloat(document.getElementsByName("price")[0].value);
        var totalPrice = Math.round(quantity * price || 0);
        document.getElementsByName("totalprice")[0].value = totalPrice;
    }

    // Event listeners to trigger calculateTotalPrice() function
    document.getElementsByName("quantity")[0].addEventListener("input", calculateTotalPrice);
    document.getElementsByName("price")[0].addEventListener("input", calculateTotalPrice);

    // Initial calculation on page load
    calculateTotalPrice();
</script>

  </body>
</html>