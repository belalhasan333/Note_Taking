<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $content);
    $stmt->execute();
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Note</title>
</head>
<body>
<h2>Create a New Note</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Title" required><br><br>
    <textarea name="content" rows="6" placeholder="Write your note..." required></textarea><br>
    <button type="submit">Save</button>
</form>
<a href="dashboard.php">Back</a>
</body>
</html>
