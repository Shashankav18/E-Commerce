<?php

session_start();

include("php/db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST["password"];

    // Check if email already exists in the database
    $check_query = "SELECT * FROM signup WHERE email = '$email'";
    $result = mysqli_query($con, $check_query);
    if (mysqli_num_rows($result) > 0) {
        // Email already exists, show error message
        echo "<script type='text/javascript'> 
              alert('Email already exists');
              </script>";
    } else {
        // Email doesn't exist, proceed with registration
        if (!empty($email) && !empty($password) && !is_numeric($email)) {
            $query = "INSERT INTO signup(name,email,password) VALUES('$name','$email','$password')";
            mysqli_query($con, $query);

            echo "<script type='text/javascript'> 
                  alert('Successfully registered');
                  setTimeout(function(){
                      window.location.href = 'php/login.php';
                  }); 
                  </script>";
        } else {
            echo "<script type='text/javascript'> alert('Please enter valid information')</script>";
        }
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
    <title>Sign-In</title>
  </head>
  <body>
    <section class="container">
      <header>Sign-In</header>
      <form class="form" method="post">
        
           
        <div class="input-box">
          <label>Full Name</label>
          <input type="text" placeholder="Enter full name" name="name" required />
        </div>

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
        <p style="text-align: center;">Already have an account?<a href="php/login.php">Log-In</a></p>
      </form>
    </section>
  </body>
</html>