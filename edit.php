<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_movies SET title = ?, rating = ? WHERE movieID = ?');
    $stmt->execute([$_POST['title'], $_POST['rating'], $_GET['id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_movies WHERE movieID = ?');
$stmt->execute([$_GET['id']]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Update movie</h1>

    <form method="post">
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>">
        <input type="number" name="rating" min="1" max="5" value="<?= htmlspecialchars($movie['rating']) ?>">
        <button>Save</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>
