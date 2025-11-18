<?php

$conn = new mysqli("localhost", "root", "", "greenlife_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$therapist = $_POST['therapist'];
$date = $_POST['date'];
$message = $_POST['message'];


$sql = "INSERT INTO appointments (fullname, email, phone, service, therapist, preferred_date, message)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $fullname, $email, $phone, $service, $therapist, $date, $message);


if ($stmt->execute()) {
    echo "<script>alert('Appointment booked successfully!'); window.location.href='Appoinment.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
