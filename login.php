<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "greenlife_db";


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$email = $_POST['email'];
$password = $_POST['password'];


$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();


  if (password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    switch ($user['role']) {
      case 'admin':
        header("Location: admin_dashboard.php");
        break;
      case 'therapist':
        header("Location: therapist_dashboard.php");
        break;
      case 'client':
        header("Location: index.html");
        break;
      default:
        echo "<script>alert('Unknown user role.'); window.location.href='clientportal.html';</script>";
    }
    exit();
  } else {

    echo "<script>alert('Incorrect password.'); window.location.href='clientportal.html';</script>";
  }
} else {

  echo "<script>alert('No account found with that email.'); window.location.href='clientportal.html';</script>";
}

$conn->close();
?>
