<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'therapist') {
    header("Location: clientportal.html");
    exit();
}

$therapistName = $_SESSION['name']; 

$conn = new mysqli("localhost", "root", "", "greenlife_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


$clients = $conn->query("SELECT * FROM users WHERE role = 'client'");

$appointments = $conn->prepare("SELECT * FROM appointments WHERE therapist LIKE ?");
$therapistLike = "%" . $therapistName . "%";
$appointments->bind_param("s", $therapistLike);
$appointments->execute();
$result = $appointments->get_result();


$messages = $conn->query("SELECT * FROM contact_messages");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($therapistName) ?>'s Dashboard</title>
    <link rel="stylesheet" href="therapist_dashboard.css">
</head>
<body>
    <h2>Welcome <?= htmlspecialchars($therapistName) ?></h2>

    <div class="logout-container">
  <form action="logout.php" method="post">
    <button type="submit">Logout</button>
  </form>
</div>


    <h3>Your Clients</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Age</th></tr>
        <?php while ($row = $clients->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?></td>
            </tr>
        <?php } ?>
    </table>

    <h3>Your Appointments</h3>
    <table>
        <tr><th>Full Name</th><th>Email</th><th>Phone</th><th>Service</th><th>Preferred Date</th><th>Message</th></tr>
        <?php if ($result->num_rows === 0) { ?>
            <tr><td colspan="6">No appointments found for <?= htmlspecialchars($therapistName) ?></td></tr>
        <?php } else { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['service']) ?></td>
                    <td><?= htmlspecialchars($row['preferred_date']) ?></td>
                    <td><?= htmlspecialchars($row['message']) ?></td>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>

    <h3>Contact Messages</h3>
    <table>
        <tr>
            <th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Reply</th><th>Reply Form</th>
        </tr>
        <?php while ($msg = $messages->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($msg['name']) ?></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= htmlspecialchars($msg['phone']) ?></td>
                <td><?= htmlspecialchars($msg['subject']) ?></td>
                <td><?= htmlspecialchars($msg['message']) ?></td>
                <td><?= $msg['reply'] ?: 'No reply yet' ?></td>
                <td>
                    <?php if (!$msg['reply']) { ?>
                        <form method="post" action="reply_message.php">
                            <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                            <textarea name="reply" rows="2" placeholder="Your reply" required></textarea>
                            <input type="hidden" name="replied_by" value="<?= htmlspecialchars($_SESSION['name']) ?>">
                            <button type="submit">Reply</button>
                        </form>
                    <?php } else { echo "Replied by: " . htmlspecialchars($msg['replied_by']); } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
