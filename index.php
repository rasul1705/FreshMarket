<?php
require_once 'includes/db.php';
require_once 'includes/translations.php';
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#E8561E">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="FreshMarket">
    <title>Выберите магазин | FreshMarket Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #fef9f2;
            color: #2c2c2c;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            flex-wrap: wrap;
            gap: 15px;
        }
        .logo h1 {
            color: #e67e22;
            font-size: 26px;
        }
        .logo span {
            font-size: 12px;
            color: #888;
        }
        .nav {
            display: flex;
            gap: 25px;
            align-items: center;
            flex-wrap: wrap;
        }
        .nav a {
            text-decoration: none;
            color: #555;
            transition: 0.2s;
        }
        .nav a:hover {
            color: #e67e22;
        }
        .cart-link {
            background: #fdf0e6;
            padding: 8px 16px;
            border-radius: 40px;
            position: relative;
        }
        .cart-count {
            background: #e67e22;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            margin-left: 8px;
        }
        .btn {
            background: #e67e22;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 40px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
            font-size: 13px;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid #e67e22;
            color: #e67e22;
        }
        .btn-outline:hover {
            background: #e67e22;
            color: white;
        }
        .btn:hover {
            background: #d35400;
        }
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 30px 0 20px;
        }
        .filter-chip {
            background: white;
            padding: 8px 22px;
            border-radius: 40px;
            cursor: pointer;
            border: 1px solid #f0e0d0;
            transition: 0.2s;
        }
        .filter-chip.active, .filter-chip:hover {
            background: #e67e22;
            color: white;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .stores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        .store-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.25s;
            cursor: pointer;
        }
        .store-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        .store-img {
            height: 200px;
            overflow: hidden;
        }
        .store-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        .store-info {
            padding: 24px;
        }
        .store-info h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #2c2c2c;
        }
        .store-info p {
            color: #8a7a6a;
            line-height: 1.5;
            margin-bottom: 16px;
        }
        .store-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .store-features span {
            background: #fdf0e6;
            color: #e67e22;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .product-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.25s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
        }
        .product-img {
            height: 180px;
            overflow: hidden;
        }
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }
        .product-info {
            padding: 18px;
        }
        .product-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .product-desc {
            font-size: 13px;
            color: #8a7a6a;
            margin-bottom: 12px;
            line-height: 1.4;
            height: 36px;
            overflow: hidden;
        }
        .size-select {
            width: 100%;
            border: 1px solid #f0e0d0;
            border-radius: 14px;
            padding: 8px 12px;
            margin-bottom: 12px;
            background: #fbf3ec;
            font-size: 13px;
            color: #333;
        }
        .price {
            font-size: 22px;
            font-weight: 800;
            color: #e67e22;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-group {
            display: flex;
            gap: 8px;
        }
        .footer {
            background: #2c2c2c;
            color: #ccc;
            text-align: center;
            padding: 30px;
            margin-top: 60px;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #27ae60;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            z-index: 9999;
            animation: fadeOut 2s ease-in-out forwards;
        }
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }

        .notification-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        .notification-modal {
            background: white;
            border-radius: 24px;
            padding: 24px;
            width: min(420px, 90%);
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }
        .notification-modal h3 {
            margin: 0 0 12px;
            font-size: 20px;
            color: #2c2c2c;
        }
        .notification-modal p {
            margin: 0;
            color: #555;
            line-height: 1.6;
        }
        .notification-modal-close {
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 600;
        }
        .notification-modal-close:hover {
            background: #d35400;
        }
        
        /* Модальное окно */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            border-radius: 28px;
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: modalSlide 0.3s ease;
        }
        @keyframes modalSlide {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .modal-header {
            background: #e67e22;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h2 {
            font-size: 22px;
        }
        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
        }
        .modal-body {
            padding: 20px;
        }
        .nutrition-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .nutrition-item {
            background: #fef9f2;
            padding: 12px;
            border-radius: 16px;
            text-align: center;
        }
        .nutrition-value {
            font-size: 24px;
            font-weight: 800;
            color: #e67e22;
        }
        .nutrition-label {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
        .modal-price {
            font-size: 28px;
            font-weight: 800;
            color: #e67e22;
            text-align: center;
            margin: 15px 0;
        }
        .modal-btn {
            width: 100%;
            padding: 14px;
            background: #000000;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .lang-switcher {
            display: flex;
            gap: 0;
            background: #f0e0d0;
            border-radius: 30px;
            padding: 4px;
        }

        .lang-btn {
            padding: 6px 14px;
            border: none;
            background: transparent;
            cursor: pointer;
            border-radius: 24px;
            font-weight: 600;
            font-size: 13px;
            transition: 0.2s;
            color: #555;
        }

        .lang-btn.active {
            background: #e67e22;
            color: white;
        }

        .lang-btn:hover {
            color: #e67e22;
        }

        .lang-btn.active:hover {
            background: #d35400;
        }
        
        @media (max-width: 768px) {
            .header-inner {
                flex-direction: column;
                text-align: center;
            }
            .products-grid {
                grid-template-columns: 1fr;
            }
            .btn-group {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container header-inner">
            <div class="logo">
                <h1>FreshMarket Delivery</h1>
                <span>жеткізу 30-45 минут</span>
            </div>
            <div style="display: flex; gap: 30px; align-items: center; width: 100%; justify-content: flex-end; flex-wrap: wrap;">
                <div class="lang-switcher" id="langSwitcher">
                    <button type="button" class="lang-btn active" data-lang="kk" onclick="switchLanguage('kk')">КҚ</button>
                    <button type="button" class="lang-btn" data-lang="ru" onclick="switchLanguage('ru')">РУ</button>
                </div>
                <div class="nav">
                <a href="index.php">🏪 Дүкендер</a>
                <a href="cart.php" class="cart-link">
                    🛒 Сауда себеті
                    <span class="cart-count" id="cartCount">0</span>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="notifications-bell" id="notificationsBell" style="cursor:pointer; position:relative;">
                        <i class="fas fa-bell" style="font-size:20px; color:#e67e22;"></i>
                        <span class="notifications-count" id="notificationsCount" style="display:none;">0</span>
                        <div class="notifications-dropdown" id="notificationsDropdown" style="display:none; position:absolute; right:0; top:35px; width:300px; background:white; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.15); z-index:1000;">
                            <div class="notifications-header" style="padding:12px 15px; border-bottom:1px solid #eee; font-weight:600;">🔔 Ескертпелер</div>
                            <div class="notifications-list" id="notificationsList" style="max-height:300px; overflow-y:auto;"></div>
                        </div>
                    </span>
                    <a href="orders.php">📦 Тапсырыстар</a>
                    <a href="logout.php">🚪 Шығу</a>
                <?php else: ?>
                    <a href="login.php">🔑 Кіру</a>
                    <a href="register.php">📝 Тіркеу</a>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <main class="container">
        <h1 style="text-align: center; margin: 40px 0; color: #2c2c2c; font-size: 32px;">Дүкенді таңдаңыз</h1>
        
        <div class="stores-grid">
            <div class="store-card" onclick="selectStore('small')">
                <div class="store-img">
                    <img src="assets/images/small.jpg" 
                         onerror="this.src='https://placehold.co/400x250?text=Small'"
                         alt="Small">
                </div>
                <div class="store-info">
                    <h2>Small</h2>
                    <p>Негізгі өндіктерімен құралған ықшам дүкен.</p>
                    <div class="store-features">
                        <span>Май және құрама өнімдер</span>
                        <span>Сүт және нан өнімдері</span>
                        <span>Сусындар</span>
                    </div>
                </div>
            </div>
            
            <div class="store-card" onclick="selectStore('greenwich')">
                <div class="store-img">
                    <img src="assets/images/greenwich.jpg" 
                         onerror="this.src='https://placehold.co/400x250?text=Greenwich'"
                         alt="Greenwich">
                </div>
                <div class="store-info">
                    <h2>Greenwich</h2>
                    <p>Органикалық өндіктер және жаңа көкөністерімен сау тамақтану дүкені.</p>
                    <div class="store-features">
                        <span>Жеміс, қызанақтар</span>
                        <span>Сүт өнімдері</span>
                        <span>Май және құрама өнімдер</span>
                    </div>
                </div>
            </div>
            
            <div class="store-card" onclick="selectStore('inmart')">
                <div class="store-img">
                    <img src="assets/images/inmart.jpg" 
                         onerror="this.src='https://placehold.co/400x250?text=Inmart'"
                         alt="Inmart">
                </div>
                <div class="store-info">
                    <h2>Inmart</h2>
                    <p>Үй тауарлары мен өндіктердің кең ассортиментімен ірі супермаркет.</p>
                    <div class="store-features">
                        <span>Май және құрама өнімдер</span>
                        <span>Нан өнімдері</span>
                        <span>Сусындар</span>
                    </div>
                </div>
            </div>
        </div>
    </main>



    <div class="footer">
        <p>© 2026 FreshMarket Delivery | Ежедневно новые продукты</p>
    </div>

    <script>
        function selectStore(store) {
            console.log('Selecting store:', store); // Для отладки
            if (store === 'small') {
                window.location.href = 'small.php';
            } else if (store === 'greenwich') {
                window.location.href = 'greenwich.php';
            } else if (store === 'inmart') {
                window.location.href = 'inmart.php';
            }
        }
        
        // ========== РАБОТА С КОРЗИНОЙ ==========
        
        function getCart() {
            const cart = localStorage.getItem('product_cart');
            return cart ? JSON.parse(cart) : [];
        }
        
        function saveCart(cart) {
            localStorage.setItem('product_cart', JSON.stringify(cart));
            updateCartCount();
        }
        
        function updateCartCount() {
            const cart = getCart();
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            const countElement = document.getElementById('cartCount');
            if (countElement) countElement.textContent = count;
        }
        
        // Показать toast
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }
        
        function initPage() {
            updateCartCount();
            initLanguage();
            initNotifications();
        }

        function initLanguage() {
            const savedLang = localStorage.getItem('language') || 'kk';
            updateLanguageBtnState(savedLang);
            applyTranslations(savedLang);
        }

        document.addEventListener('DOMContentLoaded', initPage);

        // ========== УВЕДОМЛЕНИЯ ==========
        
        let lastNotificationId = 0;
        const bell = document.getElementById('notificationsBell');
        const dropdown = document.getElementById('notificationsDropdown');

        function initNotifications() {
            if (!bell || !dropdown) return;

            bell.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
                if (dropdown.style.display === 'block') {
                    loadNotifications();
                }
            });

            dropdown.addEventListener('click', function(e) {
                e.stopPropagation();
            });

            document.addEventListener('click', function(e) {
                if (!bell.contains(e.target)) {
                    dropdown.style.display = 'none';
                }
            });

            loadNotifications();

            fetch('api/get_notifications.php')
                .then(res => res.json())
                .then(data => {
                    if (Array.isArray(data) && data.length > 0) {
                        const ids = data.map(n => n.id).filter(id => id);
                        if (ids.length > 0) {
                            lastNotificationId = Math.max(...ids);
                        }
                    }
                })
                .catch(console.error);

            setInterval(checkNotificationUpdates, 10000);
        }

        function checkNotificationUpdates() {
            if (!bell || !dropdown) return;

            fetch('api/get_notifications.php')
                .then(res => res.json())
                .then(data => {
                    console.log('Polling проверка:', data);
                    if (!data || data.error || !Array.isArray(data)) {
                        console.log('Polling: нет данных или не авторизован', data && data.error);
                        return;
                    }
                    if (data.length > 0) {
                        const ids = data.map(n => n.id).filter(id => id);
                        if (ids.length > 0) {
                            const maxId = Math.max(...ids);
                            console.log('maxId:', maxId, 'lastNotificationId:', lastNotificationId);
                            if (maxId > lastNotificationId) {
                                lastNotificationId = maxId;
                                const newNotif = data.find(n => n.id === maxId);
                                if (newNotif && !newNotif.is_read) {
                                    console.log('Новое уведомление!', newNotif);
                                    showPushNotification(newNotif.title, newNotif.message);
                                }
                            }
                        }
                    }
                })
                .catch(console.error);
        }

        // Загрузка уведомлений
        function loadNotifications() {
            fetch('api/get_notifications.php')
                .then(res => res.json())
                .then(data => {
                    if (!data || data.error) return;
                    
                    const countElement = document.getElementById('notificationsCount');
                    const unreadCount = data.filter(n => !n.is_read).length;
                    
                    if (countElement) {
                        countElement.textContent = unreadCount;
                        countElement.style.display = unreadCount > 0 ? 'inline-block' : 'none';
                    }
                    
                    const list = document.getElementById('notificationsList');
                    if (!list) return;
                    
                    list.innerHTML = data.slice(0, 10).map(n => `
                        <div class="notification-item" style="padding:12px 15px; border-bottom:1px solid #f0e0d0; cursor:pointer; ${n.is_read ? '' : 'background:#fef5ed;'}" onclick="markAsRead(${n.id})">
                            <div style="font-weight:600; font-size:13px;">${escapeHtml(n.title)}</div>
                            <div style="font-size:12px; color:#666; margin-top:4px;">${escapeHtml(n.message)}</div>
                            <div style="font-size:10px; color:#999; margin-top:4px;">${n.created_at}</div>
                        </div>
                    `).join('');
                })
                .catch(err => {
                    console.error('Ошибка загрузки уведомлений:', err);
                });
        }
        
        // Отметить как прочитанное
        function markAsRead(id) {
            fetch('api/mark_notification_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            }).then(() => loadNotifications());
        }
        
        // Push уведомления
        function showPushNotification(title, message) {
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(title, { body: message, icon: '/favicon.ico' });
            }
            showToast(`🔔 ${title}: ${message}`);
        }
        
        // Экранирование HTML
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }
        
        // ========== ПЕРЕКЛЮЧЕНИЕ ЯЗЫКА ==========
        
        // Объект с переводами
        const translations = {
            kk: {
                app_title: 'FreshMarket Delivery',
                delivery_time: 'жеткізу 30-45 минут',
                stores: '🏪 Дүкендер',
                cart: '🛒 Сауда себеті',
                orders: '📦 Тапсырыстар',
                notifications: '🔔 Ескертпелер',
                logout: '🚪 Шығу',
                login: '🔑 Кіру',
                register: '📝 Тіркеу',
                select_store: 'Дүкенді таңдаңыз',
                small_desc: 'Негізгі өнімдермен құралған ықшам дүкен.',
                greenwich_desc: 'Органикалық өнімдерер және жаңа көкөністерімен сау тамақтану дүкені.',
                inmart_desc: 'Үй тауарлары мен өндіктердің кең ассортиментімен ірі супермаркет.',
                main_products: '🛒 Негізгі өнімдер',
                dairy_bread: '🥛 Сүт және нан',
                household: '🧴 Тұрмыстық химия',
                organic: '🥦 Органикалық',
                fresh_fruits: '🍎 Жаңа жемістер',
                healthy: '🌱 Сау тамақтану',
                home_goods: '🏠 Үй бөлмелеріне арналған тауарлар',
                snacks: '🍪 Тіске басар және кондитерлік өнімдер',
                drinks: '🥤 Ішімдіктер',
                copyright: '© 2026 FreshMarket Delivery | Әр күні жаңа өнімдер',
            },
            ru: {
                app_title: 'FreshMarket Delivery',
                delivery_time: 'доставка 30-45 минут',
                stores: '🏪 Магазины',
                cart: '🛒 Корзина',
                orders: '📦 Заказы',
                notifications: '🔔 Уведомления',
                logout: '🚪 Выход',
                login: '🔑 Вход',
                register: '📝 Регистрация',
                select_store: 'Выберите магазин',
                small_desc: 'Компактный магазин с основными товарами.',
                greenwich_desc: 'Магазин здорового питания с органическими продуктами и свежими овощами.',
                inmart_desc: 'Крупный супермаркет с широким ассортиментом товаров для дома и продуктов.',
                main_products: '🛒 Основные товары',
                dairy_bread: '🥛 Молоко и хлеб',
                household: '🧴 Бытовая химия',
                organic: '🥦 Органические',
                fresh_fruits: '🍎 Свежие фрукты',
                healthy: '🌱 Здоровое питание',
                home_goods: '🏠 Товары для дома',
                snacks: '🍪 Закуски и кондитерские',
                drinks: '🥤 Напитки',
                copyright: '© 2026 FreshMarket Delivery | Новые товары каждый день',
            }
        };
        
        function switchLanguage(lang) {
            localStorage.setItem('language', lang);
            updateLanguageBtnState(lang);
            applyTranslations(lang);
        }

        function updateLanguageBtnState(lang) {
            document.querySelectorAll('.lang-btn').forEach(btn => {
                if (btn.dataset.lang === lang) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        function t(key, lang) {
            const currentLang = lang || localStorage.getItem('language') || 'kk';
            return translations[currentLang] && translations[currentLang][key] ? translations[currentLang][key] : key;
        }

        function applyTranslations(lang) {
            // Заголовок
            const logoTitle = document.querySelector('.logo h1');
            if (logoTitle) logoTitle.textContent = t('app_title', lang);
            
            const logoSpan = document.querySelector('.logo span');
            if (logoSpan) logoSpan.textContent = t('delivery_time', lang);
            
            
            const navLinks = document.querySelectorAll('.nav a');
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === 'index.php') link.textContent = t('stores', lang);
                if (href === 'cart.php') {
                    const span = link.querySelector('.cart-count');
                    link.textContent = t('cart', lang);
                    link.appendChild(span);
                }
                if (href === 'orders.php') link.textContent = t('orders', lang);
                if (href === 'logout.php') link.textContent = t('logout', lang);
                if (href === 'login.php') link.textContent = t('login', lang);
                if (href === 'register.php') link.textContent = t('register', lang);
            });
            
            // Уведомления
            const notifHeader = document.querySelector('.notifications-header');
            if (notifHeader) notifHeader.textContent = t('notifications', lang);
            
            // Основной заголовок
            const mainHeading = document.querySelector('main h1');
            if (mainHeading) mainHeading.textContent = t('select_store', lang);
            
            // Описания магазинов
            const storeCards = document.querySelectorAll('.store-card');
            storeCards.forEach((card, idx) => {
                const desc = card.querySelector('.store-info p');
                if (desc) {
                    if (idx === 0) desc.textContent = t('small_desc', lang);
                    if (idx === 1) desc.textContent = t('greenwich_desc', lang);
                    if (idx === 2) desc.textContent = t('inmart_desc', lang);
                }
                
                const features = card.querySelectorAll('.store-features span');
                if (features.length > 0) {
                    if (idx === 0) {
                        features[0].textContent = t('main_products', lang);
                        features[1].textContent = t('dairy_bread', lang);
                        features[2].textContent = t('household', lang);
                    } else if (idx === 1) {
                        features[0].textContent = t('organic', lang);
                        features[1].textContent = t('fresh_fruits', lang);
                        features[2].textContent = t('healthy', lang);
                    } else if (idx === 2) {
                        features[0].textContent = t('home_goods', lang);
                        features[1].textContent = t('snacks', lang);
                        features[2].textContent = t('drinks', lang);
                    }
                }
            });
            
            // Footer
            const footer = document.querySelector('.footer p');
            if (footer) footer.textContent = t('copyright', lang);
        }
    </script>
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/service-worker.js')
        .then(reg => console.log('Service Worker тіркелді:', reg.scope))
        .catch(err => console.log('Қате:', err));
    });
  }
</script>
</body>
</html>