<?php
session_start();
include_once __DIR__ . '/includes/connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // обработка данных формы
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    echo "<p>Спасибо, {$name}! Ваш заказ оформлен.</p>";
    $_SESSION['cart'] = [];
} else {
    ?>
    <h2>Оформление заказа</h2>
    <form method="post">
    <label>Имя:<input type="text" name="name" reqired></label><br>
    <label>Телефон:<input type="text" name="phone" required></label><br>
    <button type="submit">Отправить заказ</button>
    </form>
    <?php
}
?>
