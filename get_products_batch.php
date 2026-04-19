<?php
include_once __DIR__ . '/includes/connect.php';

$start = isset($_GET['start']) ? (int)$_GET['start'] : 0; // стартовая позиция
$limit = 6; // сколько товаров берем
// выбираем из таблицы products
$query = "SELECT id, name, price, description, image
        FROM products
        ORDER BY id
        LIMIT " . intval($start) . ", " . intval($limit);
// подготовленный запрос
$stmt = $pdo->prepare($query);
$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$html = '';
if ($products) {
    foreach ($products as $product) {
        $imagePath = 'images/' . htmlspecialchars($product['image']);
        $html .= '<div class="product-item">';
        $html .= '<div class="product-details">';
        $html .= '<h3 class="view-product" data-id="' . $product['id'] . '"  style="cursor:pointer">' . htmlspecialchars($product['name']) . '</h3>';
        $html .= '<p>Цена: ' . htmlspecialchars($product['price']) . '</p>';
        $html .= '<button class="addToCart" data-id="' . htmlspecialchars($product['id']) . '">Добавить в корзину</button>';
        $html .= '</div>';
        $html .= '<div class="product-image"><img src="' . $imagePath . '" class="view-product" data-id="' . $product['id'] . '" style="cursor:pointer"></div>';
        $html .= '</div>';
    }
} else {
    $html = '<p>Товары не найдены.</p>';
}
echo $html;
?>
