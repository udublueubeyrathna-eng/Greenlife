<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: clientportal.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


$email = $_SESSION['email'];
$result = $conn->prepare("SELECT * FROM contact_messages WHERE email = ?");
$result->bind_param("s", $email);
$result->execute();
$messages = $result->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Messages</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        h2 { color: #2c3e50; }
    </style>
</head>
<body>
    <h2>Your Messages and Replies</h2>

    <table>
        <tr>
            <th>Subject</th>
            <th>Your Message</th>
            <th>Reply</th>
            <th>Replied By</th>
        </tr>
        <?php while ($row = $messages->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['subject'] ?></td>
            <td><?= $row['message'] ?></td>
            <td><?= $row['reply'] ? $row['reply'] : 'Not replied yet' ?></td>
            <td><?= $row['replied_by'] ? ucfirst($row['replied_by']) : '-' ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
