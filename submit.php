<?php
$servername = "mysql";
$username = "root";
$password = "root";
$dbname = "testdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
  // ✅ Redirect back to form

  header("Location: index.html?success=true");
  exit();
} else {
  echo "Error: " . $conn->error;
}
$conn->close();
?>
