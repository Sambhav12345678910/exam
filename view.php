<?php
require 'connect.php';

$stmt = $pdo->prepare('SELECT * FROM exam_movies WHERE movieID = ?');
$stmt->execute([$_GET['id']]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>View movie</h1>

    <div class="card">
        <p>ID: <?= htmlspecialchars($movie['movieID']) ?></p>
        <p>Title: <?= htmlspecialchars($movie['title']) ?></p>
        <p>Rating: <?= htmlspecialchars($movie['rating']) ?></p>
    </div>

    <a href="index.php">Back</a>
</body>
</html>
