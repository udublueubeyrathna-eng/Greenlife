<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "greenlife_db";


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$name = $_POST['name'];
$age = $_POST['age'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$role = "client"; 


$hashed_password = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO users (name, age, email, phone, password, role)
        VALUES ('$name', '$age', '$email', '$phone', '$hashed_password', '$role')";

if ($conn->query($sql) === TRUE) {
  echo "<script>
    alert('Registration successful!');
    window.location.href = 'clientportal.html';
  </script>";
} else {
  echo "<script>
    alert('Error: " . $conn->error . "');
    window.history.back();
  </script>";
}

$conn->close();
?>
