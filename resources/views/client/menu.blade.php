<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Aroma Bliss Coffee House</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --gold: #c0a080;
            --espresso: #1a120b;
            --latte: #f5ebe0;
            --cream: #e3d5ca;
            --white: #ffffff;
            --dark: #120c08;
            --card-bg: #1e1611;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--white);
            line-height: 1.6;
        }

        /* --- NAVBAR --- */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(26, 18, 11, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(192, 160, 128, 0.2);
            padding: 15px 0;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 50px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            letter-spacing: 2px;
            color: var(--white);
            text-decoration: none;
            font-weight: 700;
        }

        .logo span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--cream);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            transition: var(--transition);
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--gold);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-bar {
            position: relative;
        }

        .search-bar input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(192, 160, 128, 0.3);
            padding: 8px 15px 8px 35px;
            border-radius: 20px;
            color: white;
            width: 160px;
            outline: none;
        }

        .search-bar i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
        }

        .action-btn {
            color: var(--cream);
            text-decoration: none;
            font-size: 1.2rem;
            position: relative;
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--gold);
            color: var(--espresso);
            font-size: 0.65rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--espresso);
            font-weight: 700;
        }

        /* --- FOOTER --- */
        .footer {
            background: var(--espresso);
            padding: 80px 10% 20px;
            border-top: 1px solid rgba(192, 160, 128, 0.2);
            margin-top: 50px;
        }

        .footer-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-col {
            flex: 1;
            min-width: 250px;
        }

        .footer-col h4 {
            color: var(--gold);
            margin-bottom: 25px;
            font-size: 1.2rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 12px;
        }

        .footer-col ul li a {
            color: var(--cream);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-col ul li a:hover {
            color: var(--gold);
            padding-left: 5px;
        }

        .socials {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }

        .socials a {
            color: var(--white);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .socials a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.8rem;
            color: #888;
        }

        /* Custom SweetAlert Styling to match theme */
        .swal2-popup {
            background: var(--card-bg) !important;
            color: var(--white) !important;
            border: 1px solid var(--gold) !important;
        }

        .swal2-title {
            color: var(--white) !important;
            font-family: 'Playfair Display', serif;
        }

        .swal2-confirm {
            background-color: var(--gold) !important;
            color: var(--espresso) !important;
        }

        @media (max-width: 1100px) {
            .menu-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 800px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }

        /* --- MENU CONTENT --- */
        .menu-page {
            padding: 160px 5% 80px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 600;
            display: block;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .menu-card {
            background: var(--card-bg);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid rgba(192, 160, 128, 0.1);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .menu-card:hover {
            border-color: var(--gold);
            transform: translateY(-5px);
        }

        .img-box {
            position: relative;
            width: 100%;
            height: 180px;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .fav-on-card {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(0, 0, 0, 0.6);
            border: none;
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .fav-on-card.active {
            color: #ff4757;
            background: #fff;
        }

        .menu-card h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            font-family: 'Playfair Display', serif;
        }

        .item-desc {
            font-size: 0.75rem;
            color: #aaa;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .price {
            color: var(--gold);
            font-weight: 600;
            font-size: 1rem;
            margin-top: auto;
            margin-bottom: 10px;
        }

        .card-btns {
            display: flex;
            gap: 8px;
        }

        .btn-order, .btn-addcard {
            border: none;
            padding: 8px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            transition: var(--transition);
        }

        .btn-order {
            background: var(--gold);
            color: var(--espresso);
            flex: 2;
        }

        .btn-addcard {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            flex: 1;
        }

        /* --- DRAWERS --- */
        .drawer-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 3500;
            display: none;
            backdrop-filter: blur(3px);
        }

        .drawer {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100%;
            background: var(--card-bg);
            z-index: 4000;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.5);
            border-left: 1px solid var(--gold);
            padding: 40px 25px;
            display: flex;
            flex-direction: column;
        }

        .drawer.active {
            right: 0;
        }

        .drawer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(192, 160, 128, 0.2);
            padding-bottom: 15px;
        }

        .drawer-header h2 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: 1.8rem;
        }

        .drawer-content {
            flex: 1;
            overflow-y: auto;
        }

        .drawer-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.03);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid rgba(192, 160, 128, 0.1);
            position: relative;
        }

        .drawer-item img {
            width: 60px;
            height: 60px;
            border-radius: 5px;
            object-fit: cover;
        }

        .drawer-item-info {
            flex-grow: 1;
        }

        .drawer-item-info h4 {
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .drawer-item-info p {
            font-size: 0.8rem;
            color: var(--gold);
        }

        .btn-delete {
            color: #ff4757;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.2s;
            background: none;
            border: none;
        }

        .btn-delete:hover {
            transform: scale(1.2);
        }

        /* --- MODAL --- */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 5000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(8px);
        }

        .modal-content {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            border: 1px solid var(--gold);
        }

        .modal-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--gold);
            margin-bottom: 15px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .qty-btn {
            background: var(--gold);
            color: var(--espresso);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
        }

        .total-price {
            font-size: 1.8rem;
            color: var(--gold);
            font-weight: 700;
            display: block;
            margin-bottom: 15px;
        }

        .confirm-btn {
            background: var(--gold);
            color: var(--espresso);
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
        }
          .action-btn.logout-link {
            color: #333;
            /* This is the standard dark gray/black for navbars */
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: opacity 0.3s ease;
        }

        /* Match the hover effect of your other links */
        .action-btn.logout-link:hover {
            color: #000;
            /* Or whatever your 'Home' or 'Menu' hover color is */
            opacity: 0.8;
        }

        .nav-actions {
            /* display: flex;
            align-items: center; */
            gap: 25px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left"><a href="/" class="logo">AROMA<span>BLISS</span></a></div>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="/menu" class="active">Menu</a></li>
                <li><a href="/about">About Us</a></li>
                <li><a href="/location">Location</a></li>
                <li><a href="/contact">Contact</a></li>
            </ul>
            <div class="nav-right">
                <div class="nav-actions">
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" id="menuSearch" placeholder="Search..." onkeyup="search()">
                    </div>
                    <a href="javascript:void(0)" class="action-btn" onclick="openDrawer('fav-drawer')">
                        <i class="far fa-heart"></i>
                        <span class="badge" id="fav-count">0</span>
                    </a>
                    <a href="javascript:void(0)" class="action-btn" onclick="openDrawer('cart-drawer')">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="badge" id="cart-count">0</span>
                    </a>
                     <a href="{{ route('logout') }}" class="action-btn" title="Logout"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>
    <div class="drawer-overlay" id="drawerOverlay" onclick="closeDrawer()"></div>

    <div id="fav-drawer" class="drawer">
        <div class="drawer-header">
            <h2>Favorites</h2>
            <i class="fas fa-times btn-delete" style="color:white" onclick="closeDrawer()"></i>
        </div>
        <div class="drawer-content" id="fav-list">
            <p class="empty-msg" style="text-align:center; color:#666; margin-top:50px;">No favorites yet.</p>
        </div>
    </div>

    <div id="cart-drawer" class="drawer">
        <div class="drawer-header">
            <h2>Your Bag</h2>
            <i class="fas fa-times btn-delete" style="color:white" onclick="closeDrawer()"></i>
        </div>
        <div class="drawer-content" id="cart-list">
            <p class="empty-msg" style="text-align:center; color:#666; margin-top:50px;">Your bag is empty.</p>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid var(--gold); margin-top:10px;">
            <button class="confirm-btn" onclick="Swal.fire('Success', 'Proceeding to checkout...', 'success')">Checkout</button>
        </div>
    </div>

    <main class="menu-page">
        <header class="section-header">
            <span class="subtitle">Artisan Selection</span>
            <h1>Our Coffee Menu</h1>
        </header>
        <div class="menu-grid" id="menuGrid"></div>
    </main>

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <img id="modal-img" src="" alt="" class="modal-img">
            <h2 id="modal-title" style="font-family: 'Playfair Display', serif; margin-bottom:10px;">Product</h2>
            <div class="quantity-controls">
                <button class="qty-btn" onclick="changeQty(-1)">-</button>
                <span id="order-qty" style="font-size:1.5rem; font-weight:600;">1</span>
                <button class="qty-btn" onclick="changeQty(1)">+</button>
            </div>
            <span id="total-price-modal" class="total-price">$0.00</span>
            <button class="confirm-btn" onclick="confirmOrder()">Confirm Order</button>
            <button onclick="closeOrder()" style="background:none; border:none; color:#888; margin-top:15px; cursor:pointer;">Cancel</button>
        </div>
    </div>


    <footer class="footer">
        <div class="footer-row">
            <div class="footer-col">
                <div class="logo">AROMA<span>BLISS</span></div>
                <p style="margin-top: 15px;">Creating magical coffee moments since 1998. Your daily ritual, elevated.
                </p>
                <div class="socials">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Career</a></li>
                    <li><a href="#">Wholesale</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Visit Us</h4>
                <p><i class="fas fa-map-marker-alt"></i> 123 Coffee Lane, Roast City</p>
                <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p><i class="fas fa-envelope"></i> hello@aromabliss.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Aroma Bliss Coffee House. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        const items = [
            { name: 'Midnight Espresso', price: 4.50, img: 'https://i.pinimg.com/1200x/c2/78/a7/c278a799410bc6594d4cdb568cbf775f.jpg' },
            { name: 'Caramel Macchiato', price: 5.25, img: 'https://i.pinimg.com/736x/99/dd/15/99dd154f1ff7536ffef022cf01a74dae.jpg' },
            { name: 'Velvet Latte', price: 4.75, img: 'https://i.pinimg.com/1200x/b2/4e/09/b24e09f20c23f9f5244e53c7b90a447c.jpg' },
            { name: 'Golden Cappuccino', price: 5.00, img: 'https://media.istockphoto.com/id/2168005130/photo/heart-shaped-latte-art-in-a-white-cup-with-coffee-beans-isolated-on-wooden-table-side-view-of.jpg?s=612x612&w=0&k=20&c=hQmWzRmUpVsrEVD97Dwy7jxk6FmRJhKbA2VNh_D5V9s=' },
            { name: 'Hazelnut Brew', price: 4.25, img: 'https://t3.ftcdn.net/jpg/05/34/82/24/360_F_534822425_9Ok2L60rSndeunIM6sELPKvuDqzhopX7.jpg' },
            { name: 'Mocha Bliss', price: 5.50, img: 'https://img.freepik.com/premium-photo/top-view-hot-latte-coffee-with-latte-art-roasted-coffee-beans-wooden-table_43538-1.jpg' },
            { name: 'Cold Brew Reserve', price: 4.00, img: 'https://static.thairath.co.th/media/dFQROr7oWzulq5Fa5K33D3QtX83z5hybqL4QJBtULlqOOaZ6zhihhVdootdj6OkCdFZ.webp' },
            { name: 'Vanilla Bean Latte', price: 5.25, img: 'https://img.freepik.com/premium-photo/christmas-drink-mug-hot-coffee-with-marshmallow-wooden-background-new-year_1257223-108309.jpg' },
            { name: 'Americano Classico', price: 3.75, img: 'https://kaldiscoffee.com/cdn/shop/articles/Banner_Cinn_Card_Scone_73df3cf1-6b27-4f2d-a58c-8f85924af329.jpg?crop=center&height=1600&v=1738960885&width=2000' },
            { name: 'Affogato Dream', price: 6.50, img: 'https://cafebiz.cafebizcdn.vn/162123310254002176/2023/11/24/jpg-bot-que-la-gi-4-1700732305689236132342-1700732994177-17007329945412124541653-1700829662098-1700829662190913852825.jpg' },
            { name: 'Flat White', price: 4.80, img: 'https://cafefcdn.com/203337114487263232/2023/11/4/10-reasons-you-need-add-cinnamon-your-coffeew1456-1699095214564-16990952170792068779127-1699116684428-16991166845061073960329.jpg' },
            { name: 'Irish Cream Brew', price: 5.75, img: 'https://i0.wp.com/myhappysimpleliving.com/wp-content/uploads/2019/10/spiced-coffee-6.jpg?resize=792%2C528&ssl=1' },
            { name: 'Pumpkin Spice', price: 5.50, img: 'https://img.freepik.com/premium-photo/cup-hot-coffee-with-marshmallow-burlap-cloth-with-lump-sugar-sticks-cinnamon-star-anise-rustic-wooden-planks-background_392895-345204.jpg' },
            { name: 'White Choco Mocha', price: 5.90, img: 'https://img.freepik.com/premium-photo/christmas-drink-mug-hot-coffee-with-marshmallow-wooden-background-new-year_1257223-108309.jpg' },
            { name: 'Turkish Coffee', price: 4.50, img: 'https://cubes-asia.com/storage/blogs/2023/cafe-latte.jpg' },
            { name: 'Cortado Noir', price: 4.20, img: 'https://i.pinimg.com/1200x/e5/8f/c7/e58fc764d2484a6b5b3f1b3bc440ddbb.jpg' }
        ];
        let cartItems = [];
        let favoriteItems = [];
        let currentItem = {};

       // Render Menu
        const menuGrid = document.getElementById('menuGrid');
        menuGrid.innerHTML = items.map(item => `
            <div class="menu-card" data-name="${item.name}">
                <div class="img-box">
                    <img src="${item.img}" alt="${item.name}">
                    <button class="fav-on-card" onclick="toggleFav(this, '${item.name}', '${item.img}')"><i class="fas fa-heart"></i></button>
                </div>
                <h3>${item.name}</h3>
                <p class="item-desc">Premium artisan roast.</p>
                <span class="price">$${item.price.toFixed(2)}</span>
                <div class="card-btns">
                    <button class="btn-order" onclick="openOrder('${item.name}', ${item.price}, '${item.img}')">Order</button>
                    <button class="btn-addcard" onclick="addToCart('${item.name}', ${item.price}, '${item.img}', 1)">Add</button>
                </div>
            </div>
        `).join('');

        function openDrawer(id) {
            document.getElementById(id).classList.add('active');
            document.getElementById('drawerOverlay').style.display = 'block';
        }

        function closeDrawer() {
            document.querySelectorAll('.drawer').forEach(d => d.classList.remove('active'));
            document.getElementById('drawerOverlay').style.display = 'none';
        }

        // --- CART LOGIC ---
        function addToCart(name, price, img, qty) {
            cartItems.push({ name, price, img, qty });
            updateCartUI();
            Swal.fire({ icon: 'success', title: 'Added to Bag', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
        }

        function removeFromCart(index) {
            cartItems.splice(index, 1);
            updateCartUI();
        }

        function updateCartUI() {
            const list = document.getElementById('cart-list');
            document.getElementById('cart-count').innerText = cartItems.length;
            if (cartItems.length === 0) {
                list.innerHTML = '<p class="empty-msg" style="text-align:center; color:#666; margin-top:50px;">Your bag is empty.</p>';
            } else {
                list.innerHTML = cartItems.map((item, index) => `
                    <div class="drawer-item">
                        <img src="${item.img}">
                        <div class="drawer-item-info">
                            <h4>${item.name}</h4>
                            <p>${item.qty}x - $${(item.price * item.qty).toFixed(2)}</p>
                        </div>
                        <button class="btn-delete" onclick="removeFromCart(${index})"><i class="fas fa-trash-alt"></i></button>
                    </div>
                `).join('');
            }
        }

        // --- FAVORITES LOGIC ---
        function toggleFav(btn, name, img) {
            const index = favoriteItems.findIndex(f => f.name === name);
            if (index === -1) {
                favoriteItems.push({ name, img });
                btn.classList.add('active');
            } else {
                favoriteItems.splice(index, 1);
                btn.classList.remove('active');
            }
            updateFavUI();
        }

        function removeFromFav(name, index) {
            favoriteItems.splice(index, 1);
            // De-activate heart icon on main menu
            const cards = document.querySelectorAll('.menu-card');
            cards.forEach(card => {
                if(card.dataset.name === name) {
                    card.querySelector('.fav-on-card').classList.remove('active');
                }
            });
            updateFavUI();
        }

        function updateFavUI() {
            const list = document.getElementById('fav-list');
            document.getElementById('fav-count').innerText = favoriteItems.length;
            if (favoriteItems.length === 0) {
                list.innerHTML = '<p class="empty-msg" style="text-align:center; color:#666; margin-top:50px;">No favorites yet.</p>';
            } else {
                list.innerHTML = favoriteItems.map((item, index) => `
                    <div class="drawer-item">
                        <img src="${item.img}">
                        <div class="drawer-item-info">
                            <h4>${item.name}</h4>
                        </div>
                        <button class="btn-delete" onclick="removeFromFav('${item.name}', ${index})"><i class="fas fa-trash-alt"></i></button>
                    </div>
                `).join('');
            }
        }

        // --- ORDER MODAL LOGIC ---
        function openOrder(name, price, img) {
            currentItem = { name, price, img, qty: 1 };
            document.getElementById('modal-title').innerText = name;
            document.getElementById('modal-img').src = img;
            document.getElementById('order-qty').innerText = 1;
            updateModalPrice();
            document.getElementById('orderModal').style.display = 'flex';
        }

        function closeOrder() { document.getElementById('orderModal').style.display = 'none'; }

        function changeQty(amt) {
            currentItem.qty = Math.max(1, currentItem.qty + amt);
            document.getElementById('order-qty').innerText = currentItem.qty;
            updateModalPrice();
        }

        function updateModalPrice() {
            document.getElementById('total-price-modal').innerText = `$${(currentItem.price * currentItem.qty).toFixed(2)}`;
        }

        function confirmOrder() {
            addToCart(currentItem.name, currentItem.price, currentItem.img, currentItem.qty);
            closeOrder();
        }

        function search() {
            let q = document.getElementById('menuSearch').value.toLowerCase();
            document.querySelectorAll('.menu-card').forEach(card => {
                card.style.display = card.dataset.name.toLowerCase().includes(q) ? "flex" : "none";
            });
        }
    </script>
</body>

</html>
