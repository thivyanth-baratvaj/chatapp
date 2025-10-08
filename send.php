<?php
include 'db.php';

if (!isset($_SESSION['username'])) exit;

$username = $_SESSION['username'];
$message = $_POST['message'];

if (!empty($message)) {
  $sql = "INSERT INTO messages (username, message) VALUES ('$username', '$message')";
  mysqli_query($conn, $sql);
}
?>
