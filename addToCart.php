<?php
session_start();
include_once __DIR__ . '/includes/connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    // добавление товара в корзину
    $_SESSION['cart'][] = $id;

    echo json_encode(['status' => 'success', 'message' => 'Товар успешно добавлен']);
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Некорректный запрос']);
}
exit;
?>
