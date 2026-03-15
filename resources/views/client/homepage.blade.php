<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aroma Bliss | Premium Coffee House</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* --- Global Styles --- */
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
            background-color: var(--espresso);
            color: var(--white);
            line-height: 1.6;
            scroll-behavior: smooth;
        }

        /* --- Navbar --- */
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
            gap: 30px;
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
            width: 140px;
            outline: none;
            transition: var(--transition);
        }

        .search-bar input:focus {
            width: 180px;
            border-color: var(--gold);
        }

        .search-bar i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gold);
            font-size: 0.85rem;
        }

        .action-btn {
            color: var(--cream);
            text-decoration: none;
            font-size: 1.1rem;
            position: relative;
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: var(--gold);
            color: var(--espresso);
            font-size: 0.6rem;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- Hero --- */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 10%;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            line-height: 1.2;
            margin: 20px 0;
            letter-spacing: 1px;
        }

        .tagline {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--espresso);
            padding: 14px 35px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 700;
            display: inline-block;
            transition: var(--transition);
        }

        .btn-gold:hover {
            background: var(--white);
            transform: translateY(-3px);
        }

        /* --- Coffee Bean Detail --- */
        .bean-section {
            padding: 120px 10%;
            background: var(--espresso);
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }

        .section-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .underline {
            width: 60px;
            height: 3px;
            background: var(--gold);
            margin: 0 auto;
        }

        .anatomy-card {
            background: var(--card-bg);
            border: 1px solid rgba(192, 160, 128, 0.1);
            border-radius: 20px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .anatomy-img {
            flex: 1;
            background: url('https://meetingplaceonmarket.com/cdn/shop/files/coffee-sampler-gift-box-variety-set-of-6-holiday-coffees-906158.jpg?v=1715391446&width=1946');
            background-size: cover;
            background-position: center;
            min-height: 400px;
        }

        .anatomy-info {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .anatomy-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 15px;
        }

        .anatomy-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 25px;
        }

        .detail-item h4 {
            color: var(--gold);
            margin-bottom: 8px;
            font-size: 1.05rem;
        }

        .detail-item p {
            font-size: 0.85rem;
            color: var(--cream);
            line-height: 1.5;
        }

        /* --- Roast Circles --- */
        .roast-row {
            display: flex;
            justify-content: space-around;
            margin-top: 80px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .roast-circle {
            text-align: center;
            flex: 1;
            min-width: 150px;
        }

        .roast-circle img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 2px solid var(--gold);
            padding: 6px;
            transition: var(--transition);
            object-fit: cover;
        }

        .roast-circle:hover img {
            transform: scale(1.1);
            background: var(--gold);
        }

        .roast-circle span {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: var(--gold);
            font-size: 0.95rem;
        }

        /* --- Customer Feedback --- */
        .feedback-section {
            padding: 120px 10%;
            background: var(--dark);
        }

        .feedback-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .feedback-card {
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(192, 160, 128, 0.1);
            transition: var(--transition);
        }

        .feedback-card:hover {
            transform: translateY(-10px);
            border-color: var(--gold);
        }

        .cust-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 2px solid var(--gold);
        }

        .stars {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 0.85rem;
            letter-spacing: 2px;
        }

        .feedback-card p {
            font-size: 0.95rem;
            font-style: italic;
            color: var(--cream);
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .cust-name {
            font-weight: 600;
            color: var(--white);
            display: block;
            letter-spacing: 1px;
        }

        /* --- Footer --- */
        .footer {
            background: var(--espresso);
            padding: 80px 10% 20px;
            border-top: 1px solid rgba(192, 160, 128, 0.2);
        }

        .footer-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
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

        /* --- Responsive --- */
        @media (max-width: 1024px) {
            .anatomy-card {
                flex-direction: column;
            }

            .hero h1 {
                font-size: 3.2rem;
            }
        }

        @media (max-width: 768px) {

            .nav-links,
            .search-bar {
                display: none;
            }

            .hero h1 {
                font-size: 2.8rem;
            }

            .section-header h2 {
                font-size: 2.4rem;
            }

            .nav-container {
                padding: 0 20px;
            }
        }

        /* Ensure the logout button matches the other nav icons */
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
                <li><a href="">Home</a></li>
                <li><a href="{{ route('menu') }}">Menu</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('location') }}">Location</a></li>
                <li><a href="{{ route('contact') }}" class="active">Contact</a></li>
            </ul>
            <div class="nav-right">
                <div class="nav-actions">
                    <div class="search-bar"><i class="fas fa-search"></i><input type="text" placeholder="Search...">
                    </div>
                    <a href="#" class="action-btn"><i class="far fa-heart"></i><span class="badge">0</span></a>
                    <a href="#" class="action-btn"><i class="fas fa-shopping-bag"></i><span class="badge">0</span></a>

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

    <header class="hero">
        <div class="hero-content">
            <span class="tagline">Brewed to Perfection</span>
            <h1>Wake Up Your <br> Inner Barista</h1>
            <p style="max-width: 500px; margin-bottom: 30px; color: var(--cream);">Sourcing the finest beans from
                Ethiopia to Brazil. Every cup is a story waiting to be told.</p>
            <a href="#" class="btn-gold">Order Now</a>
        </div>
    </header>

    <section class="bean-section">
        <div class="section-header">
            <h2>Bean Intelligence</h2>
            <div class="underline"></div>
        </div>

        <div class="anatomy-card">
            <div class="anatomy-img"></div>
            <div class="anatomy-info">
                <h3>The Anatomy of Quality</h3>
                <p>We analyze every millimeter of our beans to ensure the perfect roast profile and ultimate freshness.
                </p>
                <div class="anatomy-grid">
                    <div class="detail-item">
                        <h4>Center Cut</h4>
                        <p>Deep S-curve identifying high-altitude Arabica.</p>
                    </div>
                    <div class="detail-item">
                        <h4>Silver Skin</h4>
                        <p>Protective layer locking in organic oils.</p>
                    </div>
                    <div class="detail-item">
                        <h4>Endosperm</h4>
                        <p>The core where flavor and caffeine develop.</p>
                    </div>
                    <div class="detail-item">
                        <h4>Moisture</h4>
                        <p>Strict 11% level for the ideal "first crack".</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="roast-row">
            <div class="roast-circle">
                <img
                    src="https://d1r9hss9q19p18.cloudfront.net/uploads/2017/09/green-coffee-bean-weight-loss_thumb.jpg">
                <span>Green Bean</span>
            </div>
            <div class="roast-circle">
                <img src="https://coffeebros.com/cdn/shop/articles/unnamed.jpg?v=1766963670">
                <span>Light Roast</span>
            </div>
            <div class="roast-circle">
                <img
                    src="https://5.imimg.com/data5/SELLER/Default/2023/12/371023765/VC/ZK/RA/11070458/common-blend-roasted-coffee-beans-500x500.jpg">
                <span>Medium Roast</span>
            </div>
            <div class="roast-circle">
                <img
                    src="https://homeblendcoffee.com/cdn/shop/products/ItalianRoastHomeBlendCoffeeRoastersCupBag.png?v=1754394445&width=1445">
                <span>Dark Roast</span>
            </div>
        </div>
    </section>

    <section class="feedback-section">
        <div class="section-header">
            <h2>Customer Reviews</h2>
            <div class="underline"></div>
        </div>
        <div class="feedback-grid">
            <div class="feedback-card">
                <img src="https://i.pravatar.cc/150?u=11" class="cust-img">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p>"The best espresso in the city. The aroma is truly bliss! Highly recommended for coffee lovers."</p>
                <span class="cust-name">James Wilson</span>
            </div>
            <div class="feedback-card">
                <img src="https://i.pravatar.cc/150?u=22" class="cust-img">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p>"Love the atmosphere and the quality of their Arabica beans. Great place to work from."</p>
                <span class="cust-name">Sarah Jenkins</span>
            </div>
            <div class="feedback-card">
                <img src="https://i.pravatar.cc/150?u=33" class="cust-img">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="far fa-star"></i></div>
                <p>"Fast service and the Velvet Latte is a must-try for everyone. Deliciously smooth."</p>
                <span class="cust-name">Michael Chen</span>
            </div>
            <div class="feedback-card">
                <img src="https://i.pravatar.cc/150?u=44" class="cust-img">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                        class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p>"A daily ritual for me. Their dark roast is unmatched. The flavor depth is incredible."</p>
                <span class="cust-name">Elena Rodriguez</span>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer" id="contact">
        <div class="footer-container">
            <div class="footer-row">
                <!-- Branding -->
                <div class="footer-col">
                    <div class="logo">AROMA<span>BLISS</span></div>
                    <p>Creating magical coffee moments since 1998. Your daily ritual, elevated.</p>
                    <div class="socials">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Career</a></li>
                        <li><a href="#">Wholesale</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-col" id="location">
                    <h4>Visit Us</h4>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Coffee Lane, Roast City</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> hello@aromabliss.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 Aroma Bliss Coffee House. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>
