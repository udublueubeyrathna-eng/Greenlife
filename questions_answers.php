<?php

session_start();

$conn = new mysqli("localhost", "root", "", "greenlife_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


$result = $conn->query("SELECT name, subject, message, reply, replied_by FROM contact_messages WHERE reply IS NOT NULL ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Questions & Answers</title>
    <style>
        body { font-family: Arial, sans-serif;
             padding: 20px; 
             background: #f4f4f4; }

        h2 { color: darkgreen; 
            margin-bottom: 20px; }

        .qa-container { background: white; 
            padding: 20px; 
            margin-bottom: 20px;
             border-radius: 8px;
              box-shadow: 0 0 10px rgba(0,0,0,0.1); }

        .question { font-weight: bold; 
            color: #2c3e50; }

        .answer { margin-top: 10px; 
            color: #444; }

        .meta { font-size: 12px; 
            color: #777; 
            margin-top: 5px; }
            
    </style>
</head>
<body>
    <h2>Community Questions & Answers</h2>
    <?php while($row = $result->fetch_assoc()) { ?>
        <div class="qa-container">
            <div class="question">Q: <?= htmlspecialchars($row['message']) ?></div>
            <div class="meta">Asked by: <?= htmlspecialchars($row['name']) ?> | Subject: <?= htmlspecialchars($row['subject']) ?></div>
            <div class="answer">A: <?= htmlspecialchars($row['reply']) ?></div>
            <div class="meta">Replied by: <?= ucfirst($row['replied_by']) ?></div>
        </div>
    <?php } ?>
</body>
</html>
