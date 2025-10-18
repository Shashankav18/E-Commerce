<?php
session_start();

include("php/db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST["password"];

    // Check if the email and password match a record in the database
    $query = "SELECT * FROM signup WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        // Login successful, insert into login table
        $insert_query = "INSERT INTO login(email, password) VALUES ('$email', '$password')";
        mysqli_query($con, $insert_query);

        echo "<script type='text/javascript'> 
              alert('Login successful');
              setTimeout(function(){
                  window.location.href = 'ecommerce.html'; 
              }); 
              </script>";
    } else {
        // Invalid email or password
        echo "<script type='text/javascript'> 
              alert('Invalid email or password');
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
    <title>Log-In</title>
  </head>
  <body>
    <section class="container">
      <header>Log-In</header>
      <form class="form" method="post">
        <div class="input-box">
          <label>Email Address</label>
          <input type="text" placeholder="Enter email address" name="email" required />
        </div>

        <div class="column">
          
          <div class="input-box">
            <label>Password</label>
            <input type="password" placeholder="Enter the password" name="password" required />
          </div>
        </div>        
        <button name="Submit">Sign-In</button>
        <br><br>
        <p style="text-align: center;">Not yet register?<a href="php/signup.php">Sign-In</a></p>
      </form>
    </section>
  </body>
</html>