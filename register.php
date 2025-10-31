<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "Registration successful. <a href='login.php'>Login</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<form method="POST">
  <h1> FACULTY OF COMPUTING</h1>
  <h2>Register</h2>
  <h4 style="text-align: start;">Username</h4>
  <div class="input-container">
    <i class="fas fa-user"></i>
    <input name="username" placeholder="Enter Username" required>
  </div>
  <h4 style="text-align: start;">Password</h4>
  <div class="input-container">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Enter Password" required>
  </div>
  <button type="submit">Register</button>
  <p>Already have an account? <a href="login.php">Login</a></p>
</form>

</body>
</html>