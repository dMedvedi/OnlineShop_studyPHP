<?php
header('Content-Type: application/json');
include_once __DIR__ . '/includes/connect.php';

$stmt = $pdo->query("SELECT * FROM `categories`");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($categories);
?>
