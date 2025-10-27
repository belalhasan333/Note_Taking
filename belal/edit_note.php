<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM notes WHERE id=$id AND user_id=" . $_SESSION['user_id']);
$note = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE notes SET title=?, content=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssii", $title, $content, $id, $_SESSION['user_id']);
    $stmt->execute();
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Note</title></head>
<body>
<h2>Edit Note</h2>
<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" required><br><br>
    <textarea name="content" rows="6" required><?= htmlspecialchars($note['content']) ?></textarea><br>
    <button type="submit">Update</button>
</form>
<a href="dashboard.php">Back</a>
</body>
</html>
