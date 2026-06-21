<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Murari Indian Village Restaurant – Coventry</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Cinzel+Decorative:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --gold:        #C8860A;
            --gold-light:  #E8A825;
            --gold-pale:   #F5D580;
            --yellow:      #FFD700;
            --amber-dark:  #2A1301;
            --amber-mid:   #5C2E05;
            --divider:     rgba(232,168,37,0.35);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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

        /* Circular logo badge */
        .nav-logo-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 2px solid var(--yellow);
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

        /* MURARI logo image in navbar */
        .nav-murari-img {
            height: 46px;
            width: auto;
            display: block;
            filter:
                drop-shadow(0 0 8px rgba(255,215,0,0.8))
                drop-shadow(0 0 20px rgba(255,190,0,0.4));
            animation: navLogoGlow 3s ease-in-out infinite;
        }
        @keyframes navLogoGlow {
            0%, 100% {
                filter:
                    drop-shadow(0 0 6px rgba(255,215,0,0.6))
                    drop-shadow(0 0 14px rgba(255,190,0,0.3));
            }
            50% {
                filter:
                    drop-shadow(0 0 16px rgba(255,230,0,1))
                    drop-shadow(0 0 32px rgba(255,200,0,0.75))
                    drop-shadow(0 0 54px rgba(255,180,0,0.4));
            }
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
            color: var(--yellow);
            background: rgba(255,215,0,0.07);
        }
        .nav-links a i { font-size: 0.75rem; opacity: 0.7; }

        .nav-book-btn {
            font-family: 'Lato', sans-serif !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.12em !important;
            background: var(--yellow) !important;
            color: var(--amber-dark) !important;
            padding: 8px 18px !important;
            border-radius: 2px !important;
            margin-left: 8px !important;
            transition: background 0.2s, transform 0.15s !important;
        }
        .nav-book-btn:hover {
            background: #F5D580 !important;
            color: var(--amber-dark) !important;
            transform: translateY(-1px) !important;
        }

        .nav-toggle {
            display: none;
            background: none;
            border: 1px solid var(--divider);
            color: var(--yellow);
            font-size: 1.1rem;
            padding: 7px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        @media (max-width: 860px) {
            .nav-toggle { display: block; }
            .nav-links {
                display: none;
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                position: absolute;
                top: 72px;
                left: 0;
                right: 0;
                background: rgba(26,10,0,0.98);
                border-bottom: 1px solid var(--divider);
                padding: 12px 0 18px;
            }
            .nav-links.open { display: flex; }
            .nav-links a {
                width: 100%;
                padding: 10px 28px;
                border-radius: 0;
                font-size: 0.85rem;
            }
            .nav-book-btn {
                margin: 10px 28px 0 !important;
                width: calc(100% - 56px) !important;
                justify-content: center;
            }
            .nav-murari-img { height: 34px; }
        }

        @media (max-width: 480px) {
            .navbar { padding: 0 16px; }
            .nav-logo-circle { width: 40px; height: 40px; }
            .nav-murari-img { height: 28px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <!-- Circular logo badge -->
        <div class="nav-logo-circle">
            <img src="images/logo.png" alt="Murari Logo">
        </div>

        <!-- MURARI logo image -->
        <img src="images/mu.png" alt="MURARI" class="nav-murari-img">
    </a>

    <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')" aria-label="Toggle menu">
        <i class="fa-solid fa-bars"></i>
    </button>

    <ul class="nav-links">
        <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li><a href="menu.php"><i class="fa-solid fa-utensils"></i> Menu</a></li>
        <li><a href="about.php"><i class="fa-solid fa-info-circle"></i> About</a></li>
        <li><a href="gallery.php"><i class="fa-solid fa-images"></i> Gallery</a></li>
        <li><a href="contact.php"><i class="fa-solid fa-phone"></i> Contact</a></li>

    </ul>
</nav>