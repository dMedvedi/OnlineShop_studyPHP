<?php
session_start();
include_once __DIR__ . '/includes/connect.php';

// Проверяем есть ли товары в корзине
$cartIds = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$counts = array_count_values($cartIds);
$totalSum = 0;

if (!empty($cartIds)) {
    $uniqueIds = array_unique($cartIds);
    $uniqueIds = array_map('intval', $uniqueIds);
    $uniqueIds = array_values($uniqueIds);

    $placeholders = implode(',', array_fill(0, count($uniqueIds), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, description FROM products WHERE id IN ($placeholders)");
    $stmt->execute($uniqueIds);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $products = [];
}
?>
<div style="display: flex; justify-content: space-between; align-items: center; padding: 0 10px;">
<h2>Моя корзина</h2>
    <?php if ($products): ?>
        <button id="clear-cart-btn">Удалить всё</button>
    <?php endif; ?>
</div>

<?php if ($products): ?>
    <ul>
    <?php foreach ($products as $product): ?>
        <?php
            $qty = $counts[$product['id']];
            $itemTotal = $product['price'] * $qty;
            $totalSum += $itemTotal;
        ?>
        <li>
            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
            - Цена: <?php echo htmlspecialchars($product['price']); ?>
            <span>(<?php echo $qty; ?> шт. на сумму: <?php echo number_format($itemTotal, 2); ?>)</span>
            <button class="removeFromCart" data-id="<?php  echo htmlspecialchars($product['id']); ?>">Удалить</button>
        </li>
    <?php endforeach; ?>
    </ul>
    <div style="margin-top: 15px; padding:10px; border-top: 2px solid #eee; text-align: right;">
        <strong>Общая сумма: <?php echo number_format($totalSum, 2, '.', ''); ?></strong>
    </div>

    <div id="order-section" style="margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px; border: 1px solid #ddd;">
        <p style="margin-bottom: 8px; font-weight: bold;">Оформление заказа</p>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <label for="customer-contract" style="font-size: 0.9em; color: #555;">Телефон или email</label>
            <div style="display: flex; gap: 10px;">
                <input type="text" id="customer-contact" placeholder="Например, +7..." style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <button id="place-order-btn" style="background: #28a745; color: white; border: none; padding: 8px 20px; cursor: pointer; border-radius: 4px; font-weight: bold;">Заказать</button>
            </div>
        </div>
    </div>

<?php else: ?>
    <p style="text-align: center;">В корзине пусто.</p>
<?php endif; ?>
