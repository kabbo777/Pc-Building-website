<?php
include("DBconnect.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO user (Name, Email, Password) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sss", $name, $email, $password);
    if($stmt->execute()){
        echo "<p style='color:green;text-align:center;'>Registration successful! <a href='index.php'>Sign In</a></p>";
    } else {
        echo "<p style='color:red;text-align:center;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign Up</title>
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .container {
      max-width: 400px;
      margin: 100px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      color: #0052cc;
      text-align: center;
    }
    input[type=text], input[type=password], input[type=submit] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    input[type=submit] {
      background: #0052cc;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    input[type=submit]:hover {
      background: #003d99;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Create Account</h2>
    <form method="post">
      Name: <input type="text" name="name" required>
      Email: <input type="text" name="email" required>
      Password: <input type="password" name="password" required>
      <input type="submit" value="Sign Up">
    </form>
  </div>
</body>
</html>



