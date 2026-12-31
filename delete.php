<?php
require 'connect.php';

$stmt = $pdo->prepare('DELETE FROM exam_movies WHERE movieID = ?');
$stmt->execute([$_POST['id']]);
header('Location: index.php');
