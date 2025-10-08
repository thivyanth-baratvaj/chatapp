<?php
include 'db.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chat Room</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="chat-container">
  <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
  <a href="logout.php" class="logout">Logout</a>

  <div id="chat-box"></div>

  <form id="chat-form">
    <input type="text" id="message" placeholder="Type your message..." required>
    <button type="submit">Send</button>
  </form>
</div>

<script src="script.js"></script>
<script>
const username = "<?php echo $_SESSION['username']; ?>";
</script>
</body>
</html>
