<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: clientportal.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "greenlife_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_therapist'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "therapist";

    $stmt = $conn->prepare("INSERT INTO users (name, age, email, phone, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissss", $name, $age, $email, $phone, $password, $role);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Therapist registered successfully');</script>";
}


$clients = $conn->query("SELECT * FROM users WHERE role = 'client'");
$appointments = $conn->query("SELECT * FROM appointments");
$messages = $conn->query("SELECT * FROM contact_messages");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="Admin_dashboard.css">
  <style>
    .section { display: none; margin-top: 20px; }
    .dashboard-buttons button {
      margin: 10px;
      padding: 12px 20px;
      background-color: darkgreen;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .dashboard-buttons button:hover {
      background-color: green;
    }
  </style>
</head>
<body>

<h2>Welcome Admin</h2>

<div class="logout-container">
  <form action="logout.php" method="post">
    <button type="submit">Logout</button>
  </form>
</div>


<div class="dashboard-buttons">
  <button onclick="showSection('therapistForm')">Register Therapist</button>
  <button onclick="showSection('clientTable')">Registered Clients</button>
  <button onclick="showSection('appointmentTable')">Appointments</button>
  <button onclick="showSection('contactMessages')">Contact Messages</button>
</div>


<div class="section" id="therapistForm">
  <h3>Register Therapist</h3>
  <form method="post">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="number" name="age" placeholder="Age" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="phone" placeholder="Phone" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="register_therapist">Register Therapist</button>
  </form>
</div>


<div class="section" id="clientTable">
  <h3>Registered Clients</h3>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Age</th></tr>
    <?php while ($row = $clients->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['age'] ?></td>
        </tr>
    <?php } ?>
  </table>
</div>


<div class="section" id="appointmentTable">
  <h3>Appointments</h3>
  <table>
    <tr><th>Full Name</th><th>Email</th><th>Phone</th><th>Service</th><th>Preferred Date</th><th>Message</th></tr>
    <?php while ($row = $appointments->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['fullname'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['service'] ?></td>
            <td><?= $row['preferred_date'] ?></td>
            <td><?= $row['message'] ?></td>
        </tr>
    <?php } ?>
  </table>
</div>


<div class="section" id="contactMessages">
  <h3>Contact Messages</h3>
  <table>
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Reply</th><th>Reply Form</th></tr>
    <?php while ($msg = $messages->fetch_assoc()) { ?>
    <tr>
      <td><?= $msg['name'] ?></td>
      <td><?= $msg['email'] ?></td>
      <td><?= $msg['phone'] ?></td>
      <td><?= $msg['subject'] ?></td>
      <td><?= $msg['message'] ?></td>
      <td><?= $msg['reply'] ?: 'No reply yet' ?></td>
      <td>
        <?php if (!$msg['reply']) { ?>
        <form method="post" action="reply_message.php">
          <input type="hidden" name="id" value="<?= $msg['id'] ?>">
          <textarea name="reply" rows="2" placeholder="Your reply" required></textarea>
          <input type="hidden" name="replied_by" value="<?= $_SESSION['role'] ?>">
          <button type="submit">Reply</button>
        </form>
        <?php } else { echo "Replied by: " . $msg['replied_by']; } ?>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>

<script>
function showSection(id) {
  const sections = document.querySelectorAll('.section');
  sections.forEach(s => s.style.display = 'none');
  document.getElementById(id).style.display = 'block';
}
</script>



</body>
</html>
