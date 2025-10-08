<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - Chat App</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
  <h2>Login</h2>
  <form action="" method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Login</button>
  </form>
  <p>Don’t have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>

<?php
if (isset($_POST['login'])) {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = $_POST['password'];

  $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
  $row = mysqli_fetch_assoc($result);

  if ($row && password_verify($password, $row['password'])) {
    $_SESSION['username'] = $username;
    header("Location: index.php");
  } else {
    echo "<script>alert('Invalid username or password');</script>";
  }
}
?>
