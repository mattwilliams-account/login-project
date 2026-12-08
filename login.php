<?php
  ini_set('display_errors', '1');
  error_reporting(E_ALL);
  session_start();
  // check if user is already logged in, redirect to dashboard
  if(isset($_SESSION['username'])){
    header("Loacation: dashboard.php");
    exit();
  }
  
  // php logic for handling form submission and showing error will go here 
  $error="";

  if($_SERVER["REQUEST_METHOD"] == "POST"){
  // answers to 1 - 8
  // step 1 username & password
    if(isset($_POST['username'])){
      $username = trim($_POST['username']);
    } else {
      $username = '';
    }
    if(isset($_POST['password'])){
      $password = $_POST['password'];
    } else {
      $password = '';
    }
   // step 2 connect to db
    $connect = mysqli_connect("localhost", "root", "", "user_auth");
      if (!$connect){
        die("database connection failed");
      }
  // step 3 make query
    $query = $connect->prepare("SELECT password_hash FROM users WHERE username = ?"); // should not put $username directly in query bc of sql injection  
  // step 4 bind execute and get result
    $query->bind_param("s", $username); // bind $username as string type 
    $query->execute(); // run the query 
    $result = $query->get_result(); // store the result
  // step 5 fetch stored hash 
    $user = $result->fetch_assoc();
  // step 6 verify
    if ($user && password_verify($password, $user['password_hash'])) {
      // step 7 on success login and redirect
      $_SESSION['username'] = $username;
      header("Location: dashboard.php");
      exit();
    } else {
      //step 8 set the error
      $error = "invalid username or password";
    }
    $query->close();
    $connect->close();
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
      Username: <input type="text" name="username" required><br><br>
      Password: <input type="password" name="password" required><br><br>
      <input type="submit" value="Login">
    </form>
  </body>
</html> 
