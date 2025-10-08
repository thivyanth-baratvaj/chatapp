<?php
$conn = mysqli_connect("localhost", "root", "", "chatdb");
if (!$conn) {
  die("Database connection failed: " . mysqli_connect_error());
}
session_start();
?>
