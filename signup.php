<?php
// 1. Connect to Database
$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// 2. Collect Data from Form
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// 3. Insert into Database
$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
  echo "✅ Registration Successful!";
} else {
  echo "❌ Error: " . $conn->error;
}

$conn->close();
?>