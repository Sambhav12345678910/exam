<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_movies (title, rating) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['rating']]);
    header('Location: index.php');
    exit;
}

$movies = $pdo->query('SELECT * FROM exam_movies')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Movies</h1>

    <form method="post">
        <input type="text" name="title">
        <select name="rating">
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
        </select>
        <button>Add</button>
    </form>

    <div class="cards">
        <?php foreach ($movies as $movie): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($movie['movieID']) ?></p>
                <p>Title: <?= htmlspecialchars($movie['title']) ?></p>
                <p>Rating: <?= htmlspecialchars($movie['rating']) ?></p>

                <a href="view.php?id=<?= htmlspecialchars($movie['movieID']) ?>">View</a>
                <a href="edit.php?id=<?= htmlspecialchars($movie['movieID']) ?>">Update</a>

                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($movie['movieID']) ?>">
                    <button>Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
