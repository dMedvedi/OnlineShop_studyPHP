document.addEventListener('DOMContentLoaded', () => {

    const buttons = document.querySelectorAll('.dropbtn');
    // извлечение из get_categories.php
    fetch('get_categories.php')
    .then(res => res.json())
    .then(categories => {
        categories.forEach((category) => {
            const btn = document.querySelector(`#category${category.id}-btn`);
            if (btn) {
            btn.textContent = category.name;
            btn.dataset.categoryId = category.id;
            }
        });
    });
    // Обработка нажатия кнопки "Корзина"
    const cartButton = document.getElementById('open-cart');
    const cartContainer = document.getElementById('cart-container');
    cartButton.addEventListener('click', () => {
        if (cartContainer.style.display === 'none' || cartContainer.style.display === '') {
            cartContainer.style.display = 'block';
            // извлечение из cart.php
            fetch('cart.php')
            .then(res => res.text())
            .then(html => {
                cartContainer.innerHTML = html;
            });
        } else {
            cartContainer.style.display = 'none';
        }
    });
    // Обработка нажатия кнопки "О нас"
    const aboutButton = document.getElementById('open-about');
    const aboutContainer = document.getElementById('about-container');
    aboutButton.addEventListener('click', (e) => {
                e.stopPropagation(); // Останавливаем открытие, чтобы глобальный клик не сработал сразу
        if (aboutContainer.style.display === 'block') {
            aboutContainer.style.display = 'none';
        } else {
            aboutContainer.style.display = 'block';
        }
    });
    // Клик вне окна
    document.addEventListener('click', (e) => {
        // Проверяем, если клик был не по контейнеру и не по самой кнопке
        if (!aboutContainer.contains(e.target) && e.target !== aboutButton) {
            aboutContainer.style.display = 'none';
        }
    });
    updateCart();
});

document.addEventListener('click', function(e) {
    // Обработка нажатия кнопки "Добавить в корзину"
    if (e.target && e.target.classList.contains('addToCart')) {
        const btn = e.target;
        const id = e.target.dataset.id;
        // извлечение из addToCart.php
        fetch('addToCart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                updateCart();   // Обновляем корзину
                btn.style.backgroundColor = '#007bff';
                btn.style.color = 'white';
                // Активация изменения цвета на 0.5 секунды
                setTimeout(() => {
                    btn.style.backgroundColor = '';
                    btn.style.color = '';
                }, 500);

            } else {
                alert('Ошибка при добавлении');
            }
        });
    }
    // Обработка нажатия кнопки "Заказать"
    if (e.target && e.target.id === 'place-order-btn') {
        const contactInput = document.getElementById('customer-contact');
        const contactValue = contactInput.value.trim();

        if (contactValue === '') {
            alert('Пожалуйста, введите ваш телефон или email для связи');
            return;
        }

        alert('Мы приняли ваш заказ, наши менеджеры скоро с вами свяжутся');

        contactInput.value = '';
        fetch('clearCart.php')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                updateCart();   // Обновляем корзину
            }
        })
        .catch(err => console.error('Ошибка при очистке корзины:', err));
    }
    // Обработка кнопки "Удалить"
    if (e.target && e.target.classList.contains('removeFromCart')) {
        const id = e.target.dataset.id;
        // извлечение из removeFromCart.php
        fetch('removeFromCart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                updateCart(); // Обновляем корзину
            } else {
                alert('Ошибка: ' + data.message);
            }
        });
    }
    // Обработка кнопки "Удалить всё"
    if (e.target && e.target.id === 'clear-cart-btn') {
        if (confirm('Очистить корзину полностью?')) {
            fetch('clearCart.php')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        updateCart();
                    }
                });
        }
    }
    // Открытие окна карточки товара
    if (e.target && e.target.classList.contains('view-product')) {
        const id = e.target.dataset.id;
        // извлечение из get_product.php
        fetch(`get_product.php?id=${id}`)
            .then(res => res.json())
            .then(product => {
                if (product.error) return;
                const modal = document.getElementById('product-modal');
                const modalBody = document.getElementById('modal-body');
                // Формируем содержимое окна
                modalBody.innerHTML = `
                    <h2>${product.name}</h2>
                    <img src="images/${product.image}" class="modal-product-img">
                    <p style="margin: 20px 0;">${product.description || 'Описание скоро появится...'}</p>
                    <p><strong>Цена: ${product.price} руб.</strong></p>
                    <button class="addToCart" data-id="${product.id}">Добавить в корзину</button>
                `;
                modal.style.display = 'block';
            });
    }
    // Закрытие окна при клике на крестик
    if (e.target && e.target.classList.contains('close-modal')) {
        document.getElementById('product-modal').style.display = 'none';
    }
    // Закрытие при клике вне окна
    if (e.target && e.target.id === 'product-modal') {
        e.target.style.display = 'none';
    }
});
// Функция для обновления корзины
function updateCart() {
    // извлечение из cart.php
    fetch('cart.php')
        .then(res => res.text())
        .then(html => {
            document.querySelector('#cart-container').innerHTML = html;
            updateCartButtonColor();
        });
}
// Функция смены стиля отображения кнопки "Корзина"
function updateCartButtonColor() {
    const cartBtn = document.getElementById('open-cart');
    const cartContainer = document.getElementById('cart-container');

    const hasItems = cartContainer.children.length > 0 &&
                     !cartContainer.innerText.includes('пусто');
    // Если в корзине есть товары, меняем стили
    if (hasItems) {
        cartBtn.style.backgroundColor = '#007bff';
        cartBtn.style.color = 'white';
        cartBtn.style.transition = 'background-color 0.3s ease';
    } else {
        cartBtn.style.backgroundColor = '';
        cartBtn.style.color = '';
        cartBtn.style.transition = '';
    }
}
// Массив с началами для каждого раздела
const starts = [0, 6, 12, 18]; // 24 товара разбиваем по 6
const containers = [
    document.getElementById('section1'),
    document.getElementById('section2'),
    document.getElementById('section3'),
    document.getElementById('section4')
];
// Каждая часть товаров грузится при открытии страницы и показывается в своем контейнере
starts.forEach((start, index) => {
    // извлечение из get_products_batch.php
    fetch(`get_products_batch.php?start=${start}`)
        .then(res => res.text())
        .then(html => {
            containers[index].innerHTML = html;
        });
});
