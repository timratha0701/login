<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Aroma Bliss</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- Global Styles --- */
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

        /* --- Navbar (Same as Homepage) --- */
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

        /* --- Contact Content --- */
        .contact-page { padding: 160px 10% 80px; max-width: 1200px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h1 { font-family: 'Playfair Display', serif; font-size: 3.5rem; margin-bottom: 10px; }
        .subtitle { color: var(--gold); text-transform: uppercase; letter-spacing: 3px; font-weight: 600; display: block; }

        .contact-container { display: grid; grid-template-columns: 1.5fr 1fr; gap: 50px; }

        .contact-form { background: var(--card-bg); padding: 40px; border-radius: 15px; border: 1px solid rgba(192, 160, 128, 0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--gold); }
        .form-group input, .form-group textarea {
            width: 100%; padding: 12px 15px; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(192, 160, 128, 0.2); color: white; border-radius: 5px; outline: none; transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--gold); }

        .submit-btn {
            width: 100%; padding: 15px; background: var(--gold); color: var(--espresso);
            border: none; border-radius: 5px; font-weight: 700; text-transform: uppercase;
            cursor: pointer; transition: 0.3s;
        }
        .submit-btn:hover { background: var(--white); transform: translateY(-2px); }

        .info-card h3 { font-family: 'Playfair Display', serif; color: var(--gold); font-size: 1.5rem; margin-bottom: 15px; }
        .info-link { display: flex; align-items: center; gap: 15px; color: var(--cream); text-decoration: none; margin-bottom: 10px; }
        .info-link i { color: var(--gold); }


          /* --- Footer --- */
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

        @media (max-width: 900px) {
            .nav-links, .search-bar { display: none; }
            .contact-container { grid-template-columns: 1fr; }
            .section-header h1 { font-size: 2.5rem; }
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

    <main class="contact-page">
        <header class="section-header">
            <span class="subtitle">Get In Touch</span>
            <h1>We'd Love To Hear From You</h1>
        </header>

        <div class="contact-container">
            <div class="contact-form">
                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>

            <div class="contact-info">
                <div class="info-card">
                    <h3>Contact Info</h3>
                    <div class="info-link"><i class="fas fa-map-marker-alt"></i> 123 Coffee Lane, Roast City</div>
                    <div class="info-link"><i class="fas fa-phone"></i> +1 (555) 123-4567</div>
                    <div class="info-link"><i class="fas fa-envelope"></i> hello@aromabliss.com</div>
                </div>
            </div>
        </div>
    </main>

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

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sent!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#c0a080',
            background: '#1a120b',
            color: '#ffffff'
        });
    </script>
    @endif

</body>
</html>
