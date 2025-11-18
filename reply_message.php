<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "greenlife_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = $_POST['id'];
$reply = $_POST['reply'];
$replied_by = $_POST['replied_by'];

$stmt = $conn->prepare("UPDATE contact_messages SET reply = ?, replied_by = ? WHERE id = ?");
$stmt->bind_param("ssi", $reply, $replied_by, $id);
$stmt->execute();
$stmt->close();

$conn->close();

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
