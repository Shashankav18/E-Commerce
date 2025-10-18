<?php
session_start();

include("php/db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST["password"];

    // Check if the email and password match a record in the database
    $query = "SELECT * FROM adminlogin WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        // Login successful, insert into login table
        

        echo "<script type='text/javascript'> 
              alert('Login successful');
              setTimeout(function(){
                  window.location.href = 'php/product.php'; 
              }); 
              </script>";
    } else {
        // Invalid email or password
        echo "<script type='text/javascript'> 
              alert('Invalid username or password');
              </script>";
    }
}



?>





<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="css/style/style2.css" />
    <title>Admin</title>
  </head>
  <body>
    <section class="container">
      <header>Admin</header>
      <form class="form" method="post">
        <div class="input-box">
          <label>Email</label>
          <input type="text" placeholder="Enter your username" name="email" required />
        </div>

        <div class="column">
          
          <div class="input-box">
            <label>Password</label>
            <input type="password" placeholder="Enter the password" name="password" required />
          </div>
        </div>        
        <button name="Submit">Admin Login</button>
        <br><br>
       
      </form>
    </section>
  </body>
</html>