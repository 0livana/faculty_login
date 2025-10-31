<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password.";
        }
    } else {
        $error = "No user found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<form method="POST">
  <h1>FACULTY OF COMPUTING</h1>
<h2>Member Login</h2>
  <h4 style="text-align:start;">Username</h4>
  <div class="input-container">
    <i class="fas fa-user"></i>
    <input type="text" name="username" placeholder="Enter Username" required>
  </div>
  <h4 style="text-align:start;">Password</h4>
  <div class="input-container">
    <i class="fas fa-lock"></i>
    <input type="password" name="password" placeholder="Enter Password" required>
  </div>
  <button type="submit">Login</button>
  <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<p>Don't have an account? <a href="register.php">Register</a></p>
</form>
</body>
</html>
