<?php
  session_start();
  // check if user is already logged in, redirect to dashboard
  if(isset($_SESSION['username'])){
    header("Loacation:dashboard.php"):
    exit();
  }
  
  // php logic for handling form submission and showing error will go here 
  $error="";

  if($_SERVER["REQUEST_METHOD"] == "POST"){
    // answers to 1 - 8
  }
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Login</title>
  </head>  
  <body>
    <h2>Login</h2>
    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>";?>
    <form method="POST" action="">
      Username: <input type="text" name="username" requiered><br><br>
      Password: <input type="password" name="password" required><br><br>
      <input type="submit" value="Login">
    </form>
  </body>
</html> 
