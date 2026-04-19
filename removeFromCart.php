<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    if (isset($_SESSION['cart'])) {
        // Удаление одного экземпляра товара
        $index = array_search($id, $_SESSION['cart']);
        if ($index !== false) {
            unset($_SESSION['cart'][$index]);
            // Пересортировка массива
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            echo json_encode(['status' => 'success', 'message' => 'Товар удален']);
            exit;
        }
    }

    echo json_encode(['status' => 'error', 'message' => 'Товар не найден']);
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Ошибка запроса']);
}
exit;
?>
