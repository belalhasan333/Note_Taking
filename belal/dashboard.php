<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM notes WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Notes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>My Notes</h2>
<a href="create_note.php">Create Note</a> | <a href="logout.php">Logout</a>
<hr>

<?php while ($note = $result->fetch_assoc()) { ?>
    <div class="note">
        <h3><?= htmlspecialchars($note['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($note['content'])) ?></p>
        <small>Created: <?= $note['created_at'] ?></small><br>
        <a href="edit_note.php?id=<?= $note['id'] ?>">Edit</a> |
        <a href="delete_note.php?id=<?= $note['id'] ?>">Delete</a>
    </div>
    <hr>
<?php } ?>
</body>
</html>
