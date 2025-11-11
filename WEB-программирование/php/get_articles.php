<?php
header('Content-Type: application/json');

$mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = $limit * ($page - 1);

$result = $mysql->query("SELECT * FROM `post` LIMIT $limit OFFSET $offset");
$all = $mysql->query("SELECT * FROM `post`");
$count_post = $all->num_rows;
$totalPages = ceil($count_post / $limit);

$articles = [];
while ($row = $result->fetch_assoc()) {
    $articles[] = $row;
}

echo json_encode([
    'articles' => $articles,
    'totalPages' => $totalPages
]);

$mysql->close();