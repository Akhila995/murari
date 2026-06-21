<?php
// menu.php - Murari Indian Village Restaurant
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu – Murari Indian Village Restaurant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Cinzel+Decorative:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold:       #C8860A;
            --gold-light: #E8A825;
            --gold-pale:  #F5D580;
            --amber-bg:   #3B1F02;
            --amber-mid:  #5C2E05;
            --amber-dark: #2A1301;
            --cream:      #FDF6E3;
            --text-dark:  #1A0A00;
            --text-light: #FDF0CC;
            --divider:    rgba(232, 168, 37, 0.35);
        }

        body {
            background-color: var(--amber-bg);
            color: var(--text-light);
            font-family: 'Lato', sans-serif;
            font-weight: 300;
            min-height: 100vh;
        }

        /* ══ NAVBAR ══ */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(26, 10, 0, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--divider);
            padding: 0 32px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-logo-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid #FFD700;
            box-shadow: 0 0 0 3px rgba(200,134,10,0.35), 0 0 14px rgba(255,215,0,0.25);
            overflow: hidden;
            flex-shrink: 0;
            background: var(--amber-dark);
            transition: box-shadow 0.3s, transform 0.3s;
        }
        .navbar-brand:hover .nav-logo-circle {
            box-shadow: 0 0 0 3px rgba(255,215,0,0.6), 0 0 22px rgba(255,215,0,0.4);
            transform: scale(1.06);
        }
        .nav-logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .nav-murari-img {
            height: 46px;
            width: auto;
            display: block;
            filter: drop-shadow(0 0 8px rgba(255,215,0,0.8)) drop-shadow(0 0 20px rgba(255,190,0,0.4));
            animation: navLogoGlow 3s ease-in-out infinite;
        }
        @keyframes navLogoGlow {
            0%, 100% { filter: drop-shadow(0 0 6px rgba(255,215,0,0.6)) drop-shadow(0 0 14px rgba(255,190,0,0.3)); }
            50%       { filter: drop-shadow(0 0 16px rgba(255,230,0,1)) drop-shadow(0 0 32px rgba(255,200,0,0.75)) drop-shadow(0 0 54px rgba(255,180,0,0.4)); }
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }
        .nav-links a {
            font-family: 'Lato', sans-serif;
            font-weight: 400;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(253,240,204,0.75);
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 2px;
            transition: color 0.2s, background 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: #FFD700;
            background: rgba(255,215,0,0.07);
        }
        .nav-links a i { font-size: 0.75rem; opacity: 0.7; }

        .nav-book-btn {
            font-family: 'Lato', sans-serif !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.12em !important;
            background: #FFD700 !important;
            color: var(--amber-dark) !important;
            padding: 8px 18px !important;
            border-radius: 2px !important;
            margin-left: 8px !important;
            transition: background 0.2s, transform 0.15s !important;
        }
        .nav-book-btn:hover {
            background: #F5D580 !important;
            transform: translateY(-1px) !important;
        }

        .nav-toggle {
            display: none;
            background: none;
            border: 1px solid var(--divider);
            color: #FFD700;
            font-size: 1.1rem;
            padding: 7px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        /* Mobile menu */
        .mobile-menu {
            display: none;
            flex-direction: column;
            background: rgba(26,10,0,0.98);
            border-bottom: 1px solid var(--divider);
            padding: 12px 0 18px;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(253,240,204,0.75);
            text-decoration: none;
            font-size: 0.85rem;
            padding: 10px 28px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: color 0.2s;
        }
        .mobile-menu a i { color: var(--gold-light); font-size: 0.85rem; }
        .mobile-menu a:hover { color: #FFD700; }

        @media (max-width: 860px) {
            .nav-toggle { display: block; }
            .nav-links { display: none; }
            .nav-murari-img { height: 34px; }
        }
        @media (max-width: 480px) {
            .navbar { padding: 0 16px; }
            .nav-logo-circle { width: 40px; height: 40px; }
            .nav-murari-img { height: 28px; }
        }

        /* ══ HERO ══ */
        .hero {
            background: linear-gradient(160deg, #5C2E05 0%, #3B1F02 60%);
            text-align: center;
            padding: 80px 20px 64px;
            border-bottom: 1px solid var(--divider);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% -10%, rgba(200,134,10,0.28) 0%, transparent 65%);
            pointer-events: none;
        }
        .hero::after {
            content: '✦';
            position: absolute;
            top: 22px; right: 32px;
            font-size: 1.4rem;
            color: var(--gold);
            opacity: 0.35;
        }
        .hero-ornament-left {
            position: absolute;
            top: 22px; left: 32px;
            font-size: 1.4rem;
            color: var(--gold);
            opacity: 0.35;
        }
        .hero-eyebrow {
            font-family: 'Cinzel', serif;
            font-size: clamp(0.7rem, 1.8vw, 0.9rem);
            letter-spacing: 0.45em;
            color: var(--gold);
            text-transform: uppercase;
            margin-bottom: 18px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Hero MURARI logo image */
        .hero-murari-img {
            display: block;
            margin: 0 auto 8px;
            width: clamp(260px, 55vw, 640px);
            height: auto;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 0 24px rgba(255,215,0,0.5)) drop-shadow(0 0 60px rgba(255,190,0,0.25));
            animation: heroLogoGlow 3s ease-in-out infinite;
        }
        @keyframes heroLogoGlow {
            0%, 100% { filter: drop-shadow(0 0 16px rgba(255,215,0,0.4)) drop-shadow(0 0 36px rgba(255,190,0,0.2)); }
            50%       { filter: drop-shadow(0 0 36px rgba(255,225,0,0.8)) drop-shadow(0 0 72px rgba(255,200,0,0.5)) drop-shadow(0 0 110px rgba(255,180,0,0.25)); }
        }

        .hero-sub {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: clamp(0.85rem, 2.6vw, 1.25rem);
            letter-spacing: 0.38em;
            color: var(--gold-light);
            margin-top: 10px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }
        .hero-tagline {
            margin-top: 18px;
            font-size: clamp(0.8rem, 1.8vw, 0.95rem);
            letter-spacing: 0.12em;
            color: rgba(253,240,204,0.65);
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .hero-tagline i { color: var(--gold); font-size: 0.85rem; }
        .hero-divider {
            margin: 28px auto 0;
            width: 160px;
            height: 2px;
            background: linear-gradient(to right, transparent, var(--gold-light), transparent);
            position: relative;
            z-index: 1;
        }
        .hero-page-title {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 28px;
            padding: 10px 28px;
            border: 1px solid var(--gold);
            background: rgba(200,134,10,0.12);
            font-family: 'Cinzel', serif;
            font-size: clamp(0.9rem, 2.2vw, 1.15rem);
            letter-spacing: 0.3em;
            color: var(--gold-pale);
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }

        /* ══ FILTER BAR ══ */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            padding: 24px 24px 20px;
            background: var(--amber-mid);
            border-bottom: 1px solid var(--divider);
        }
        .filter-btn {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold-pale);
            font-family: 'Lato', sans-serif;
            font-size: 0.82rem;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 9px 18px;
            border-radius: 2px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .filter-btn i { font-size: 0.85rem; }
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--gold);
            color: var(--amber-bg);
            font-weight: 700;
        }

        /* ══ MENU LAYOUT ══ */
        .menu-wrapper {
            max-width: 1160px;
            margin: 0 auto;
            padding: 52px 24px 100px;
        }
        .menu-section { margin-bottom: 60px; }
        .section-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 26px;
        }
        .section-header::before,
        .section-header::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--gold));
        }
        .section-header::after {
            background: linear-gradient(to left, transparent, var(--gold));
        }
        .section-title {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-light);
            white-space: nowrap;
            padding: 8px 18px;
            border: 1px solid var(--gold);
            border-radius: 2px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { font-size: 1rem; }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2px;
        }
        .menu-item {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 14px;
            padding: 14px 18px;
            background: rgba(255,255,255,0.025);
            border-bottom: 1px solid var(--divider);
            transition: background 0.15s;
        }
        .menu-item:hover { background: rgba(200,134,10,0.1); }
        .item-name {
            font-size: 0.97rem;
            font-weight: 400;
            color: var(--cream);
            letter-spacing: 0.02em;
        }
        .item-dots {
            flex: 1;
            border-bottom: 1px dotted rgba(253,240,204,0.18);
            margin-bottom: 4px;
        }
        .item-price {
            font-family: 'Cinzel', serif;
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--gold-light);
            white-space: nowrap;
        }
        .menu-section.hidden { display: none; }

        /* ══ FOOTER ══ */
        .footer-murari-img {
            height: 70px;
            width: auto;
            display: block;
            filter: drop-shadow(0 0 12px rgba(255,215,0,0.85)) drop-shadow(0 0 28px rgba(255,190,0,0.45));
            animation: footerLogoGlow 3s ease-in-out infinite;
        }
        @keyframes footerLogoGlow {
            0%, 100% { filter: drop-shadow(0 0 8px rgba(255,215,0,0.65)) drop-shadow(0 0 18px rgba(255,190,0,0.3)); }
            50%       { filter: drop-shadow(0 0 20px rgba(255,230,0,1)) drop-shadow(0 0 44px rgba(255,200,0,0.75)) drop-shadow(0 0 72px rgba(255,180,0,0.4)); }
        }
        .footer-tagline {
            font-family: 'Garamond', 'Georgia', serif;
            font-size: 0.78rem;
            font-style: italic;
            letter-spacing: 0.18em;
            color: rgba(245,213,128,0.55);
            display: block;
            margin-top: 6px;
            white-space: nowrap;
        }

        @media (max-width: 600px) {
            .navbar { padding: 0 16px; height: 64px; }
            .menu-grid { grid-template-columns: 1fr; }
            .hero { padding: 60px 16px 48px; }
            .hero-murari-img { width: clamp(200px, 82vw, 360px); }
            .filter-btn { font-size: 0.74rem; padding: 7px 12px; }
            .hero-ornament-left { display: none; }
        }
    </style>
</head>
<body>

<!-- ══ NAVBAR ══ -->
<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="nav-logo-circle">
            <img src="images/logo.png" alt="Murari Logo">
        </div>
        <img src="images/mu.png" alt="MURARI" class="nav-murari-img">
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <ul class="nav-links">
        <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li><a href="menu.php" class="active"><i class="fa-solid fa-utensils"></i> Menu</a></li>
        <li><a href="about.php"><i class="fa-solid fa-info-circle"></i> About</a></li>
        <li><a href="gallery.php"><i class="fa-solid fa-images"></i> Gallery</a></li>
        <li><a href="contact.php"><i class="fa-solid fa-phone"></i> Contact</a></li>
    </ul>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
    <a href="menu.php"><i class="fa-solid fa-utensils"></i> Menu</a>
    <a href="about.php"><i class="fa-solid fa-info-circle"></i> About</a>
    <a href="gallery.php"><i class="fa-solid fa-images"></i> Gallery</a>
    <a href="contact.php"><i class="fa-solid fa-phone"></i> Contact</a>
</div>

<!-- ══ HERO ══ -->
<header class="hero">
    <span class="hero-ornament-left">✦</span>
    <div class="hero-eyebrow">Authentic Telugu &amp; Indian Cuisine</div>

    <!-- MURARI logo image replaces text -->
    <img src="images/mu.png" alt="MURARI" class="hero-murari-img">

    <div class="hero-sub">Indian Village Restaurant</div>
    <p class="hero-tagline">
        <i class="fa-solid fa-star"></i>
        Where Every Flavour Tells a Story
        <i class="fa-solid fa-star"></i>
    </p>
    <div class="hero-divider"></div>
    <div class="hero-page-title">
        <i class="fa-solid fa-utensils"></i> Our Menu
    </div>
</header>

<!-- ══ FILTER BAR ══ -->
<div class="filter-bar">
    <button class="filter-btn active" data-filter="all"><i class="fa-solid fa-th-large"></i> All</button>
    <button class="filter-btn" data-filter="veg-biryani"><i class="fa-solid fa-seedling"></i> Veg Biryani</button>
    <button class="filter-btn" data-filter="nonveg-biryani"><i class="fa-solid fa-drumstick-bite"></i> Non-Veg Biryani</button>
    <button class="filter-btn" data-filter="veg-starters"><i class="fa-solid fa-leaf"></i> Veg Starters</button>
    <button class="filter-btn" data-filter="nonveg-starters"><i class="fa-solid fa-fire-flame-curved"></i> Non-Veg Starters</button>
    <button class="filter-btn" data-filter="indo-chinese"><i class="fa-solid fa-wand-sparkles"></i> Indo Chinese</button>
    <button class="filter-btn" data-filter="veg-curries"><i class="fa-solid fa-bowl-rice"></i> Veg Curries</button>
    <button class="filter-btn" data-filter="nonveg-curries"><i class="fa-solid fa-meat"></i> Non-Veg Curries</button>
    <button class="filter-btn" data-filter="rice-breads"><i class="fa-solid fa-bread-slice"></i> Rice &amp; Breads</button>
    <button class="filter-btn" data-filter="desserts-drinks"><i class="fa-solid fa-ice-cream"></i> Desserts &amp; Drinks</button>
</div>

<main class="menu-wrapper">

<?php
$menuData = [
    'veg-biryani' => [
        'title' => "Veg Biryani's",
        'icon'  => 'fa-seedling',
        'items' => [
            ['Veg Dum Biryani',          '£7'],
            ['Paneer Biryani',           '£8'],
            ['Mushroom Biryani',         '£8'],
            ['Malai Paneer Biryani',     '£9'],
            ['Gongura Paneer Biryani',   '£9'],
            ['Gongura Mushroom Biryani', '£9'],
            ['Gongura Veg Biryani',      '£8'],
            ['Jack Fruit Biryani',       '£9'],
            ['Gutti Vankaya Biryani',    '£9'],
            ['Kaju Paneer Biryani',      '£9'],
            ['Paneer 65 Biryani',        '£8'],
            ['Butta Biryani (All Veg)',  '£16'],
        ]
    ],
    'nonveg-biryani' => [
        'title' => "Non-Veg Biryani's",
        'icon'  => 'fa-drumstick-bite',
        'items' => [
            ['Chicken Dum Biryani',               '£8'],
            ['Chicken Mughlai Biryani',            '£10'],
            ['Chicken Fry Piece Biryani',          '£9'],
            ['Chicken Joint Biryani',              '£10'],
            ['Chicken 65 Biryani',                 '£9'],
            ['Egg Biryani',                        '£8'],
            ['Gongura Egg Biryani',                '£9'],
            ['Lamb Biryani',                       '£10'],
            ['Gongura Lamb Biryani',               '£12'],
            ['Fish 65 Biryani',                    '£10'],
            ['Prawn Biryani',                      '£9'],
            ['Gongura Prawn Biryani',              '£12'],
            ['Gongura Chicken Biryani',            '£11'],
            ['Chicken Lollipop Biryani',           '£10'],
            ['Malai Lamb Biryani',                 '£12'],
            ['Malai Chicken Biryani',              '£10'],
            ['Chicken Liver Fry Piece Biryani',    '£10'],
            ['Chicken Kheema Biryani',             '£12'],
            ['Butta Biryani (All Non Veg)',         '£20'],
        ]
    ],
    'veg-starters' => [
        'title' => 'Veg Starters',
        'icon'  => 'fa-leaf',
        'items' => [
            ['Paneer Majestic',      '£8'],
            ['Paneer Manchurian',    '£8'],
            ['Chilli Paneer',        '£8'],
            ['Veg Manchurian',       '£8'],
            ['Chilli Gobi',          '£8'],
            ['Gobi Manchurian',      '£8'],
            ['Chilli Mushroom',      '£8'],
            ['Paneer 65',            '£8'],
            ['Gobi 65',              '£8'],
            ['Mushroom 65',          '£8'],
            ['Mushroom Manchurian',  '£8'],
            ['Kaju Paneer Pakoda',   '£8'],
            ['Paneer Fingers',       '£9'],
            ['Honey Chilli Paneer',  '£9'],
        ]
    ],
    'nonveg-starters' => [
        'title' => 'Non-Veg Starters',
        'icon'  => 'fa-fire-flame-curved',
        'items' => [
            ['Chicken 65',          '£9'],
            ['Chicken Manchurian',  '£9'],
            ['Chilli Chicken',      '£9'],
            ['Chicken Majestic',    '£10'],
            ['Kaju Chicken Pakoda', '£10'],
            ['Chicken Pakoda',      '£9'],
            ['Honey Chilli Chicken','£10'],
            ['Prawn Tawa Fry',      '£10'],
            ['Chilli Prawns',       '£12'],
            ['Lamb Ghee Roast',     '£12'],
            ['Prawn Ghee Roast',    '£10'],
            ['Chicken Ghee Roast',  '£10'],
            ['Malai Chicken',       '£11'],
            ['Chilli Fish',         '£11'],
            ['Fish Pakoda',         '£11'],
            ['Egg Ghee Roast',      '£8'],
            ['Chicken Lollipops',   '£10'],
            ['Chilli Wings',        '£10'],
        ]
    ],
    'indo-chinese' => [
        'title' => 'Indo Chinese',
        'icon'  => 'fa-wand-sparkles',
        'items' => [
            ['Veg Fried Rice / Schezwan',      '£7 / £8'],
            ['Egg Fried Rice / Schezwan',      '£8 / £9'],
            ['Paneer Fried Rice / Schezwan',   '£8 / £9'],
            ['Mushroom Fried Rice / Schezwan', '£8 / £9'],
            ['Chicken Fried Rice / Schezwan',  '£8 / £9'],
            ['Prawn Fried Rice / Schezwan',    '£9 / £10'],
        ]
    ],
    'veg-curries' => [
        'title' => 'Veg Curries',
        'icon'  => 'fa-bowl-rice',
        'items' => [
            ['Dal Fry',              '£8'],
            ['Paneer Kaju Masala',   '£8'],
            ['Kaju Masala',          '£8'],
            ['Kadai Paneer',         '£8'],
            ['Mix Veg Curry',        '£8'],
            ['Kadai Veg',            '£8'],
            ['Methi Chaman',         '£9'],
            ['Gutti Vankaya Curry',  '£10'],
            ['Paneer Butter Masala', '£9'],
        ]
    ],
    'nonveg-curries' => [
        'title' => 'Non-Veg Curries',
        'icon'  => 'fa-meat',
        'items' => [
            ['Chicken Curry',         '£9'],
            ['Kadai Chicken',         '£9'],
            ['Gongura Chicken Curry', '£9'],
            ['Prawn Curry',           '£9'],
            ['Lamb Curry',            '£10'],
            ['Egg Masala',            '£9'],
            ['Chicken Butter Masala', '£10'],
            ['Gongura Lamb Curry',    '£11'],
            ['Egg Kheema Curry',      '£8'],
            ['Chicken Kheema Curry',  '£11'],
            ['Malai Chicken Curry',   '£10'],
        ]
    ],
    'rice-breads' => [
        'title' => 'Rice & Breads',
        'icon'  => 'fa-bread-slice',
        'items' => [
            ['Jeera Rice',                   '£5'],
            ['Ghee Rice',                    '£5'],
            ['Plain Rice',                   '£4'],
            ['Biryani Flavoured Rice',       '£5'],
            ['Curd Rice',                    '£5'],
            ['Sambar Rice',                  '£8'],
            ['Sambar Rice with Chicken Fry', '£12'],
            ['Pulka',                        '£4'],
            ['Parotta',                      '£4'],
            ['Chapati',                      '£4'],
        ]
    ],
    'desserts-drinks' => [
        'title' => "Desserts, Lassi's & Drinks",
        'icon'  => 'fa-ice-cream',
        'items' => [
            ['Carrot Halwa',    '£4'],
            ['Bread Halwa',     '£4'],
            ['Gulab Jamun',     '£5'],
            ['Kala Jamun',      '£5'],
            ['Junnu',           '£6'],
            ['Kheer',           '£4'],
            ['Mango Lassi',     '£4'],
            ['Sweet Lassi',     '£3'],
            ['Rose Milk',       '£5'],
            ['Onion Salad',     '£1'],
            ['Green Salad',     '£2.50'],
            ['Plain Pappadom',  '£2'],
            ['Masala Poppadom', '£3'],
            ['Plain Raita',     '£1'],
            ['Mixed Raita',     '£2'],
            ['Coke',            '£2'],
            ['Thums Up',        '£2.50'],
            ['Diet Coke',       '£2'],
            ['Pepsi',           '£2'],
            ['Pepsi Max',       '£2'],
            ['Fanta',           '£2'],
            ['Sprite',          '£2'],
            ['Limca',           '£2.50'],
            ['Water Bottle',    '£1'],
        ]
    ],
];

foreach ($menuData as $sectionKey => $section): ?>
    <section class="menu-section" data-section="<?= htmlspecialchars($sectionKey) ?>">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fa-solid <?= htmlspecialchars($section['icon']) ?>"></i>
                <?= htmlspecialchars($section['title']) ?>
            </h2>
        </div>
        <div class="menu-grid">
            <?php foreach ($section['items'] as $item): ?>
                <div class="menu-item">
                    <span class="item-name"><?= htmlspecialchars($item[0]) ?></span>
                    <span class="item-dots"></span>
                    <span class="item-price"><?= htmlspecialchars($item[1]) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

</main>

<!-- ══ FOOTER ══ -->
<footer style="background:#1A0A00;border-top:2px solid #C8860A;padding:50px 20px 28px;text-align:center;">

    <!-- Circular badge + MURARI image + tagline -->
    <div style="display:flex;align-items:center;justify-content:center;gap:18px;margin-bottom:16px;">
        <div style="width:62px;height:62px;border-radius:50%;border:2px solid #FFD700;box-shadow:0 0 0 3px rgba(200,134,10,0.35),0 0 18px rgba(255,215,0,0.2);overflow:hidden;background:#2A1301;flex-shrink:0;">
            <img src="images/logo.png" alt="Murari Logo" style="width:100%;height:100%;object-fit:cover;object-position:center;display:block;">
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-start;">
            <img src="images/mu.png" alt="MURARI" class="footer-murari-img">
            <div style="width:100%;height:1px;background:linear-gradient(to right,rgba(200,134,10,0.8),rgba(245,213,128,0.4),transparent);margin:5px 0;"></div>
            <span class="footer-tagline">Where Every Flavour Tells a Story</span>
        </div>
    </div>

    <div style="width:80px;height:1px;background:linear-gradient(to right,transparent,#C8860A,transparent);margin:20px auto;"></div>

    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px;margin-bottom:14px;">
        <a href="tel:+447526072242" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-phone" style="color:#FFD700;"></i> +44 7526 072242
        </a>
        <a href="mailto:murarikitchenofficial@gmail.com" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-envelope" style="color:#FFD700;"></i> murarikitchenofficial@gmail.com
        </a>
        <a href="https://instagram.com/murarikitchenofficial" target="_blank" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-brands fa-instagram" style="color:#FFD700;"></i>Murari_official_uk
        </a>
    </div>

    <p style="font-size:0.8rem;color:rgba(253,240,204,0.4);letter-spacing:0.05em;display:flex;align-items:center;justify-content:center;gap:7px;margin-bottom:18px;">
        <i class="fa-solid fa-location-dot" style="color:#FFD700;"></i> 119 Gosford Street, Coventry, CV1 5DL
    </p>

    <div style="width:80px;height:1px;background:linear-gradient(to right,transparent,#C8860A,transparent);margin:0 auto 20px;"></div>

    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px;margin-bottom:18px;">
        <a href="index.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-house" style="color:#FFD700;"></i> Home</a>
        <a href="menu.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-utensils" style="color:#FFD700;"></i> Menu</a>
        <a href="about.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-info-circle" style="color:#FFD700;"></i> About</a>
        <a href="gallery.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-images" style="color:#FFD700;"></i> Gallery</a>
        <a href="contact.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;"><i class="fa-solid fa-phone" style="color:#FFD700;"></i> Contact</a>
    </div>

    <p style="font-size:0.75rem;color:rgba(253,240,204,0.25);margin-top:14px;letter-spacing:0.04em;">
        &copy; <?php echo date('Y'); ?> Murari Indian Village Restaurant. All rights reserved.
    </p>
</footer>

<script>
    const buttons  = document.querySelectorAll('.filter-btn');
    const sections = document.querySelectorAll('.menu-section');
    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            sections.forEach(sec => {
                sec.classList.toggle('hidden', filter !== 'all' && sec.dataset.section !== filter);
            });
        });
    });

    document.getElementById('navToggle').addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('open');
    });
</script>

</body>
</html>