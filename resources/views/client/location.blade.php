<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Us | Aroma Bliss Cambodia</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #c0a080;
            --espresso: #1a120b;
            --latte: #f5ebe0;
            --cream: #e3d5ca;
            --white: #ffffff;
            --card-bg: #1e1611;
            --gray: #a89a8e;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #120c08;
            color: var(--white);
            line-height: 1.6;
        }

        /* --- NAVBAR (Synced with Contact/About) --- */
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

        .logo { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 2px; color: var(--white); text-decoration: none; font-weight: 700;}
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
        .search-bar i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--gold); font-size: 0.85rem; }

        .action-btn { color: var(--cream); text-decoration: none; font-size: 1.2rem; position: relative; transition: var(--transition); }
        .action-btn:hover { color: var(--gold); }
        .badge {
            position: absolute; top: -8px; right: -10px; background: var(--gold);
            color: var(--espresso); font-size: 0.65rem; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; border: 2px solid var(--espresso);
        }

        /* --- LOCATION CONTENT --- */
        .location-page {
            padding: 160px 5% 80px;
            max-width: 1200px;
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
        }

        .location-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
            background: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(192, 160, 128, 0.1);
        }

        .info-side {
            padding: 50px;
        }

        .info-side h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
            gap: 15px;
        }

        .contact-item i {
            color: var(--gold);
            font-size: 1.2rem;
            margin-top: 5px;
        }

        .contact-item h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .contact-item p {
            color: var(--gray);
            font-size: 0.95rem;
        }

        .btn-route {
            display: inline-block;
            margin-top: 20px;
            padding: 15px 35px;
            background: var(--gold);
            color: var(--espresso);
            text-decoration: none;
            font-weight: 700;
            border-radius: 5px;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-route:hover {
            background: var(--white);
            transform: translateY(-3px);
        }

        .map-side {
            min-height: 450px;
        }

        .map-side iframe {
            width: 100%;
            height: 100%;
            border: 0;
            filter: grayscale(0.2) contrast(1.1);
        }

        /* --- FOOTER (Synced with Contact) --- */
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

        @media (max-width: 992px) {
            .nav-links, .search-bar { display: none; }
            .location-grid { grid-template-columns: 1fr; }
            .map-side { height: 400px; }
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
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('location') }}" class="active">Location</a></li>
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

    <main class="location-page">
        <header class="section-header">
            <span class="subtitle">Find Your Sanctuary</span>
            <h1>Visit Our Roastery</h1>
        </header>

        <div class="location-grid">
            <div class="info-side">
                <h2>{{ $branch['name'] ?? 'Main Roastery' }}</h2>

                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Address</h4>
                        <p>{{ $branch['address'] ?? '123 Coffee Lane, Roast City' }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Opening Hours</h4>
                        <p>Monday - Sunday<br>{{ $branch['hours'] ?? '7:00 AM - 9:00 PM' }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h4>Call Us</h4>
                        <p>{{ $branch['phone'] ?? '+1 (555) 123-4567' }}</p>
                    </div>
                </div>

                <a href="{{ $branch['map_link'] ?? '#' }}" target="_blank" class="btn-route">
                    <i class="fas fa-directions"></i> See Route on Maps
                </a>
            </div>
            <div class="map-side">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.770623631024!2d104.9191013!3d11.5682976!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3109513e9a4f61b7%3A0x6b49918074d6c4e0!2sPhnom%20Penh!5e0!3m2!1sen!2skh!4v1710000000000"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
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
