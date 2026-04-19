<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<title>Главная страница</title>
<link rel="stylesheet" href="style.css" />
<!-- Скрипты -->
<script src="script.js" defer></script>
<script src="script2.js" defer></script>
</head>
<body>
    <!-- Навигационная панель -->
<nav class="navbar">
<div class="menu-left">
    <!-- Выпадающие списки разделов -->
    <div class="dropdown">
        <button class="dropbtn" id="category1-btn" data-category="Раздел1">Раздел1</button>
        <div class="dropdown-content" id="section1">
        <!-- Сюда загружаются товары -->
        </div>
    </div>
    <div class="dropdown">
        <button class="dropbtn" id="category2-btn" data-category="Раздел2">Раздел2</button>
        <div class="dropdown-content" id="section2">
        </div>
    </div>
    <div class="dropdown">
        <button class="dropbtn" id="category3-btn" data-category="Раздел3">Раздел3</button>
        <div class="dropdown-content" id="section3">
        </div>
    </div>
    <div class="dropdown">
        <button class="dropbtn" id="category4-btn" data-category="Раздел4">Раздел4</button>
        <div class="dropdown-content" id="section4">
        </div>
    </div>
</div>
<!-- Центральная кнопка "Домой" -->
<a href="/Test/Index.php" class="home-link"><button class="nav-button">Домой</button></a>
<!-- Справа — корзина и поиск -->
<div class="menu-right">
    <button class="nav-button" id="open-cart">Корзина</button>
    <div id="cart-container">
    <!-- Сюда загружается содержимое корзины -->
    </div>
    <button class="nav-button" id="open-about">О нас</button>
    <div id="about-container">
    <h4>Наш магазин специализируется на продаже профессиональных клавиатур.</h4>
    <h4>У нас вы сможете приобрести товары по приятным ценам и с гарантией от производителя.</h4>
    </div>
</div>
</nav>

<div>
<!-- Слайдшоу -->
    <div class="carousel-container">
        <div class="carousel" id="carousel">
            <img src="images/1.jpg" alt="Image 1" />
            <img src="images/2.jpg" alt="Image 2" />
            <img src="images/3.jpg" alt="Image 3" />
            <img src="images/1.jpg" alt="Image 4" />
            <img src="images/2.jpg" alt="Image 5" />
        </div>
    </div>
<!-- Карточка товара -->
<div id="product-modal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div id="modal-body"></div>
    </div>
</div>
