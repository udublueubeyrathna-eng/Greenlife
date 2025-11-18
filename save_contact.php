<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "greenlife_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
$stmt->execute();

$stmt->close();
$conn->close();

echo "<script>alert('Thank you! Your message has been sent.'); window.location.href='contactus.html';</script>";
?>
