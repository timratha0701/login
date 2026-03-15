<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Story | Aroma Bliss</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Global Styles (Synced with Contact/Menu) --- */
        :root {
            --gold: #c0a080;
            --espresso: #1a120b;
            --latte: #f5ebe0;
            --cream: #e3d5ca;
            --white: #ffffff;
            --card-bg: #1e1611;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--espresso);
            color: var(--white);
            line-height: 1.6;
        }

        /* --- Navbar (Identical to Contact) --- */
        .navbar {
            position: fixed;
            top: 0; width: 100%; z-index: 1000;
            background: rgba(26, 18, 11, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(192, 160, 128, 0.2);
            padding: 15px 0;
        }

        .nav-container {
            max-width: 1400px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 50px;
        }

        .nav-left { flex: 1; display: flex; justify-content: flex-start; }
        .nav-links { flex: 2; display: flex; justify-content: center; gap: 35px; list-style: none; }
        .nav-right { flex: 1; display: flex; justify-content: flex-end; }

        .logo { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 2px; color: var(--white); text-decoration: none; }
        .logo span { color: var(--gold); }

        .nav-links a {
            text-decoration: none; color: var(--cream);
            text-transform: uppercase; font-size: 0.85rem;
            letter-spacing: 1.5px; transition: var(--transition);
        }
        .nav-links a:hover, .nav-links a.active { color: var(--gold); }

        .nav-actions { display: flex; align-items: center; gap: 20px; }
        .search-bar { position: relative; margin-right: 10px; }
        .search-bar input {
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(192, 160, 128, 0.3);
            padding: 8px 15px 8px 35px; border-radius: 20px; color: white; width: 160px; outline: none; transition: var(--transition);
        }
        .search-bar input:focus { width: 200px; border-color: var(--gold); }
        .search-bar i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--gold); font-size: 0.85rem; }

        .action-btn { color: var(--cream); text-decoration: none; font-size: 1.2rem; position: relative; transition: var(--transition); }
        .action-btn:hover { color: var(--gold); transform: translateY(-2px); }
        .badge {
            position: absolute; top: -8px; right: -10px; background: var(--gold);
            color: var(--espresso); font-size: 0.65rem; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; border: 2px solid var(--espresso);
        }

        /* --- About Page Content --- */
        .about-hero {
            height: 60vh;
            background: linear-gradient(rgba(26, 18, 11, 0.8), rgba(26, 18, 11, 0.8)),
                url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1920') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding-top: 80px;
        }

        .about-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin-bottom: 10px;
        }

        .gold-divider {
            width: 80px;
            height: 3px;
            background: var(--gold);
            margin: 20px 0;
        }

        .content-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 5%;
        }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .story-image img {
            width: 100%;
            border-radius: 15px;
            border: 1px solid rgba(192, 160, 128, 0.2);
            box-shadow: 20px 20px 0px var(--card-bg);
        }

        .story-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 25px;
            color: var(--gold);
        }

        .story-text p {
            color: var(--cream);
            margin-bottom: 20px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .values-container {
            background: var(--card-bg);
            padding: 80px 5%;
            margin-top: 80px;
            border-radius: 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            text-align: center;
            border: 1px solid rgba(192, 160, 128, 0.1);
        }

        .value-card i {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .value-card p {
            color: var(--cream);
            font-size: 0.95rem;
            opacity: 0.8;
        }

        /* --- Footer (Identical to Contact) --- */
        .footer {
            background: var(--espresso);
            padding: 80px 10% 20px;
            border-top: 1px solid rgba(192, 160, 128, 0.2);
            margin-top: 50px;
        }

        .footer-row { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 40px; }
        .footer-col { flex: 1; min-width: 250px; }
        .footer-col h4 { color: var(--gold); margin-bottom: 25px; font-size: 1.2rem; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul li a { color: var(--cream); text-decoration: none; transition: var(--transition); }
        .footer-col ul li a:hover { color: var(--gold); padding-left: 5px; }

        .socials { margin-top: 20px; display: flex; gap: 15px; }
        .socials a { color: var(--white); font-size: 1.2rem; transition: var(--transition); }
        .socials a:hover { color: var(--gold); }

        .footer-bottom {
            text-align: center; margin-top: 60px; padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.8rem; color: #888;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .nav-links, .search-bar { display: none; }
            .story-grid { grid-template-columns: 1fr; gap: 40px; }
            .values-container { grid-template-columns: 1fr; }
            .about-hero h1 { font-size: 3rem; }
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
            <div class="nav-left">
                <a href="/" class="logo">AROMA<span>BLISS</span></a>
            </div>

            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="{{ route('menu') }}">Menu</a></li>
                <li><a href="{{ route('about') }}" class="active">About Us</a></li>
                <li><a href="{{ route('location') }}">Location</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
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

    <section class="about-hero">
        <span style="color: var(--gold); letter-spacing: 5px; text-transform: uppercase;">Since 1998</span>
        <h1>Our Coffee Journey</h1>
        <div class="gold-divider"></div>
    </section>

    <main class="content-section">
        <div class="story-grid">
            <div class="story-image">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800" alt="Brewing Coffee">
            </div>
            <div class="story-text">
                <h2>Roasting with Passion</h2>
                <p>Aroma Bliss started as a small corner stall with a single vision: to serve the perfect cup of coffee
                    to our neighborhood. Over two decades later, that passion hasn't changed.</p>
                <p>We source our beans directly from sustainable farms in Ethiopia, Colombia, and Vietnam, ensuring
                    every sip supports the global coffee community and delivers unmatched flavor profiles.</p>
                <p>Whether you're looking for a quiet place to work or a vibrant spot to meet friends, we provide the
                    atmosphere and the caffeine to make it happen.</p>
            </div>
        </div>

        <div class="values-container">
            <div class="value-card">
                <i class="fas fa-leaf"></i>
                <h3>Ethical Sourcing</h3>
                <p>100% Fair Trade certified beans from farmers we know and trust.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-fire"></i>
                <h3>Expert Roasting</h3>
                <p>Small-batch roasted daily to bring out unique aromatic notes.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-heart"></i>
                <h3>Community First</h3>
                <p>Creating a warm, welcoming space for everyone in our city.</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-row">
                <div class="footer-col">
                    <div class="logo">AROMA<span>BLISS</span></div>
                    <p>Creating magical coffee moments since 1998. Your daily ritual, elevated.</p>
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
                <p>&copy; 2023 Aroma Bliss Coffee House. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>
