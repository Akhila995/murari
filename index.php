<?php include 'includes/header.php'; ?>

<style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold:        #C8860A;
            --gold-light:  #E8A825;
            --gold-pale:   #F5D580;
            --yellow:      #FFD700;
            --yellow-soft: #FFF3B0;
            --amber-bg:    #3B1F02;
            --amber-mid:   #5C2E05;
            --amber-dark:  #2A1301;
            --cream:       #FDF6E3;
            --text-light:  #FDF0CC;
            --divider:     rgba(232,168,37,0.35);
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--amber-bg);
            color: var(--text-light);
            font-family: 'Lato', sans-serif;
            font-weight: 300;
        }

        .hero {
            min-height: calc(100vh - 105px);
            background-image: none;
            background: var(--amber-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            padding: 80px 20px;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(42,19,1,0.82) 0%,
                rgba(59,31,2,0.75) 50%,
                rgba(42,19,1,0.88) 100%
            );
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 45%, rgba(255,215,0,0.12) 0%, transparent 60%);
            pointer-events: none;
        }
        .hero-particles span {
            position: absolute;
            width: 3px;
            height: 3px;
            background: var(--yellow);
            border-radius: 50%;
            opacity: 0;
            animation: float-up 6s infinite;
        }
        .hero-particles span:nth-child(1)  { left: 10%; animation-delay: 0s;   animation-duration: 7s; }
        .hero-particles span:nth-child(2)  { left: 25%; animation-delay: 1.5s; animation-duration: 5s; }
        .hero-particles span:nth-child(3)  { left: 42%; animation-delay: 0.8s; animation-duration: 8s; }
        .hero-particles span:nth-child(4)  { left: 60%; animation-delay: 2s;   animation-duration: 6s; }
        .hero-particles span:nth-child(5)  { left: 78%; animation-delay: 0.3s; animation-duration: 7s; }
        .hero-particles span:nth-child(6)  { left: 90%; animation-delay: 1.2s; animation-duration: 5s; }
        @keyframes float-up {
            0%   { transform: translateY(100vh) scale(0); opacity: 0; }
            20%  { opacity: 0.8; }
            100% { transform: translateY(-100px) scale(1.5); opacity: 0; }
        }

        .hero-content { position: relative; z-index: 2; }

        .hero-subtitle {
            display: inline-block;
            font-size: 0.78rem;
            letter-spacing: 0.35em;
            color: var(--yellow);
            text-transform: uppercase;
            border: 1px solid var(--gold);
            padding: 5px 18px;
            border-radius: 2px;
            margin-bottom: 22px;
        }

        /* ══ LOGO IMAGE ══ */
        .hero-logo-img {
            display: block;
            margin: 0 auto 4px;
            width: clamp(280px, 60vw, 700px);
            height: auto;
            filter:
                drop-shadow(0 0 30px rgba(255,215,0,0.35))
                drop-shadow(0 0 60px rgba(255,190,0,0.15));
            animation: logoGlow 3s ease-in-out infinite;
        }

        /* ══ STYLED MURARI TEXT (fallback & all other instances) ══ */
        .murari-styled-text {
            font-family: 'Cinzel Decorative', 'Cinzel', serif;
            font-weight: 700;
            font-size: clamp(3rem, 10vw, 7rem);
            letter-spacing: 0.12em;
            background: linear-gradient(
                180deg,
                #FFFBE0 0%,
                #FFD700 30%,
                #E8C060 60%,
                #C8860A 100%
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter:
                drop-shadow(0 0 18px rgba(255,215,0,0.9))
                drop-shadow(0 0 40px rgba(255,190,0,0.6))
                drop-shadow(0 0 80px rgba(255,170,0,0.3));
            display: block;
            text-align: center;
            margin: 0 auto 4px;
            line-height: 1.1;
            animation: murariGlow 3s ease-in-out infinite;
        }

        @keyframes murariGlow {
            0%, 100% {
                filter:
                    drop-shadow(0 0 14px rgba(255,215,0,0.7))
                    drop-shadow(0 0 30px rgba(255,190,0,0.4));
            }
            50% {
                filter:
                    drop-shadow(0 0 30px rgba(255,230,0,1))
                    drop-shadow(0 0 60px rgba(255,200,0,0.7))
                    drop-shadow(0 0 100px rgba(255,180,0,0.4));
            }
        }

        @keyframes logoGlow {
            0%, 100% {
                filter:
                    drop-shadow(0 0 20px rgba(255,215,0,0.25))
                    drop-shadow(0 0 40px rgba(255,190,0,0.1));
            }
            50% {
                filter:
                    drop-shadow(0 0 40px rgba(255,225,0,0.7))
                    drop-shadow(0 0 80px rgba(255,200,0,0.4))
                    drop-shadow(0 0 120px rgba(255,180,0,0.2));
            }
        }

        .hero-restaurant-text {
            font-family: 'Cinzel', serif;
            font-weight: 400;
            font-size: clamp(.75rem, 1.5vw, 0.95rem);
            letter-spacing: .25em;
            color: #C8A84B;
            text-transform: uppercase;
            display: block;
            text-align: center;
            margin-top: 6px;
            margin-bottom: 4px;
            text-shadow: 0 0 18px rgba(255,215,0,.3);
            word-spacing: 0.5em;
        }

        .hero-tagline {
            font-family: 'Lato', sans-serif;
            font-weight: 300;
            font-size: 0.82rem;
            letter-spacing: 0.3em;
            color: rgba(255,215,0,0.6);
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .hero-rule {
            width: 220px;
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(255,215,0,0.6), transparent);
            margin: 0 auto 28px;
        }

        .hero p {
            font-size: 0.9rem;
            letter-spacing: 0.15em;
            color: rgba(253,240,204,0.7);
            text-transform: uppercase;
            margin-bottom: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        .hero p i { color: var(--yellow); }

        .hero-buttons { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }

        .btn-gold {
            background: var(--yellow);
            color: var(--amber-dark);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 14px 32px;
            border: none;
            border-radius: 2px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, transform 0.15s;
            cursor: pointer;
        }
        .btn-gold:hover { background: var(--gold-pale); transform: translateY(-2px); }

        .btn-outline {
            background: transparent;
            color: var(--gold-pale);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 13px 32px;
            border: 2px solid var(--yellow);
            border-radius: 2px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s, color 0.2s, transform 0.15s;
        }
        .btn-outline:hover { background: var(--yellow); color: var(--amber-dark); transform: translateY(-2px); }

        .hero-scroll {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--gold);
            font-size: 1.3rem;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50%       { transform: translateX(-50%) translateY(8px); }
        }

        section { padding: 90px 20px; }
        .container { max-width: 1100px; margin: 0 auto; }

        .section-tag {
            display: inline-block;
            font-size: 0.72rem;
            letter-spacing: 0.3em;
            color: var(--yellow);
            text-transform: uppercase;
            border-left: 3px solid var(--yellow);
            padding-left: 10px;
            margin-bottom: 14px;
        }
        .section-heading {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: clamp(1.6rem, 4vw, 2.4rem);
            color: var(--gold-pale);
            margin-bottom: 14px;
        }
        .gold-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--yellow), var(--gold));
            margin: 0 auto 44px;
            border-radius: 2px;
        }
        .gold-divider.left { margin: 16px 0 36px; }

        .about-section { background: var(--amber-mid); }
        .about-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .about-img {
            width: 100%;
            border-radius: 4px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5);
            border: 2px solid var(--gold);
        }
        .about-text p {
            font-size: 0.95rem;
            line-height: 1.85;
            color: rgba(253,240,204,0.8);
            margin-bottom: 28px;
        }

        .featured-dishes { background: var(--amber-bg); }
        .dishes-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .dish-card {
            background: var(--amber-mid);
            border: 1px solid var(--divider);
            border-radius: 4px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .dish-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 36px rgba(0,0,0,0.4);
            border-color: var(--yellow);
        }
        .dish-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }
        .dish-content { padding: 20px; }
        .dish-content h4 {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            color: var(--gold-pale);
            margin-bottom: 8px;
        }
        .dish-content p { font-size: 0.85rem; color: rgba(253,240,204,0.65); line-height: 1.6; }
        .dish-price {
            display: inline-block;
            margin-top: 12px;
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--yellow);
        }

        .why-us { background: var(--amber-dark); }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .feature-box {
            background: var(--amber-mid);
            border: 1px solid var(--divider);
            border-top: 3px solid var(--yellow);
            border-radius: 3px;
            padding: 28px 20px;
            text-align: center;
            transition: transform 0.2s, border-color 0.2s;
        }
        .feature-box:hover { transform: translateY(-4px); border-top-color: var(--gold-pale); }
        .feature-box .feature-icon {
            font-size: 2rem;
            color: var(--yellow);
            margin-bottom: 14px;
        }
        .feature-box h4 {
            font-family: 'Cinzel', serif;
            font-size: 0.9rem;
            color: var(--gold-pale);
            margin-bottom: 10px;
            letter-spacing: 0.05em;
        }
        .feature-box p { font-size: 0.83rem; color: rgba(253,240,204,0.6); line-height: 1.6; }

        .chef-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,215,0,0.12);
            border: 1px solid rgba(255,215,0,0.35);
            border-radius: 20px;
            padding: 4px 12px;
            margin-top: 10px;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            color: var(--yellow);
            text-transform: uppercase;
        }
        .chef-badge i { font-size: 0.85rem; }

        .reservation-cta {
            padding: 0;
            overflow: hidden;
            border-top: 2px solid var(--yellow);
            border-bottom: 2px solid var(--yellow);
        }
        .cta-image-banner {
            position: relative;
            width: 100%;
            height: 360px;
            overflow: hidden;
        }
        .cta-image-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: brightness(0.38);
        }
        .cta-image-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(42,19,1,0.15) 0%, rgba(42,19,1,0.88) 100%);
        }
        .cta-image-banner-text {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            width: 90%;
        }
        .cta-image-banner-text .cta-tag {
            display: inline-block;
            font-size: 0.72rem;
            letter-spacing: 0.3em;
            color: var(--yellow);
            text-transform: uppercase;
            border-bottom: 1px solid var(--yellow);
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .cta-image-banner-text h2 {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: clamp(1.7rem, 4vw, 2.6rem);
            color: var(--gold-pale);
            text-shadow: 0 2px 20px rgba(0,0,0,0.6);
            margin-bottom: 12px;
        }
        .cta-image-banner-text p {
            font-size: 0.97rem;
            color: rgba(253,240,204,0.82);
            letter-spacing: 0.05em;
        }
        .cta-bottom {
            background: linear-gradient(135deg, #5C2E05 0%, #2A1301 100%);
            text-align: center;
            padding: 44px 20px;
        }
        .cta-info {
            display: flex;
            justify-content: center;
            gap: 36px;
            flex-wrap: wrap;
            margin-bottom: 36px;
        }
        .cta-info span {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: rgba(253,240,204,0.75);
        }
        .cta-info span i { color: var(--yellow); }

        .testimonials { background: var(--amber-mid); }
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }
        .testimonial-card {
            background: var(--amber-bg);
            border: 1px solid var(--divider);
            border-radius: 3px;
            padding: 28px 24px;
            position: relative;
        }
        .testimonial-card::before {
            content: '\201C';
            position: absolute;
            top: 12px;
            left: 20px;
            font-size: 4rem;
            color: var(--yellow);
            opacity: 0.25;
            font-family: Georgia, serif;
            line-height: 1;
        }
        .testimonial-card p {
            font-size: 0.9rem;
            line-height: 1.7;
            color: rgba(253,240,204,0.8);
            margin-bottom: 18px;
            padding-top: 10px;
        }
        .stars { color: var(--yellow); font-size: 0.9rem; letter-spacing: 2px; }

        .instagram-section {
            background: var(--amber-dark);
            text-align: center;
            padding: 60px 20px;
            border-top: 1px solid var(--divider);
        }
        .instagram-section .section-heading { margin-bottom: 6px; }
        .instagram-handle {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--yellow);
            font-size: 1.15rem;
            font-family: 'Cinzel', serif;
            letter-spacing: 0.1em;
            text-decoration: none;
            margin-top: 8px;
            transition: color 0.2s;
        }
        .instagram-handle:hover { color: var(--gold-pale); }
        .instagram-handle i { font-size: 1.4rem; }

        @media (max-width: 900px) {
            .about-row { grid-template-columns: 1fr; gap: 30px; }
            .dishes-grid { grid-template-columns: 1fr 1fr; }
            .features-grid { grid-template-columns: 1fr 1fr; }
            .testimonials-grid { grid-template-columns: 1fr; }
            .cta-image-banner { height: 300px; }
        }
        @media (max-width: 600px) {
            .hero-logo-img { width: clamp(220px, 85vw, 420px); }
            .murari-styled-text { font-size: clamp(2.2rem, 13vw, 4rem); }
            .dishes-grid, .features-grid { grid-template-columns: 1fr; }
            .cta-image-banner { height: 260px; }
            .cta-image-banner-text { bottom: 24px; }
        }
</style>

<!-- ══ HERO ══ -->
<section class="hero">
    <div class="hero-particles">
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>
    <div class="hero-content">
        <span class="hero-subtitle"><i class="fa-solid fa-star"></i> &nbsp;Welcome to Murari&nbsp; <i class="fa-solid fa-star"></i></span>

        <!-- LOGO IMAGE — hides itself on error and shows styled text fallback -->
        <img src="images/mu.png" alt="MURARI" class="hero-logo-img" id="hero-logo-img"
             onerror="this.style.display='none'; document.getElementById('murari-hero-text').style.display='block';">

        <!-- Styled MURARI text — shown if image fails to load -->
        <span class="murari-styled-text" id="murari-hero-text" style="display:none;">MURARI</span>

        <span class="hero-restaurant-text">Indian Village Restaurant</span>

        <div class="hero-rule"></div>
        <p class="hero-tagline">Where Every Flavour Tells a Story</p>

        <p style="margin-top:10px;">
            <i class="fa-solid fa-pepper-hot"></i> Authentic Indian Village Restaurant &nbsp; <i class="fa-solid fa-pepper-hot"></i>
        </p>
        <div class="hero-buttons">
            <a href="menu.php" class="btn-outline"><i class="fa-solid fa-utensils"></i> View Menu</a>
        </div>
    </div>
    <div class="hero-scroll"><i class="fa-solid fa-chevron-down"></i></div>
</section>

<!-- ══ ABOUT ══ -->
<section class="about-section">
    <div class="container">
        <div class="about-row">
            <div>
                <img src="images/logo.png" alt="Murari Restaurant" class="about-img">
            </div>
            <div class="about-text">
                <span class="section-tag"><i class="fa-solid fa-book-open"></i> &nbsp;Our Story</span>
                <h2 class="section-heading">Authentic Indian Village Flavours</h2>
                <div class="gold-divider left"></div>
                <p>At Murari Indian Village Restaurant, we bring traditional Indian recipes, rich spices, fresh ingredients and authentic village-style cooking together to create a memorable dining experience for every guest.</p>
                <p>Located in the heart of Coventry, our chefs craft every dish with passion, using time-honoured techniques passed down through generations.</p>
                <a href="about.php" class="btn-gold"><i class="fa-solid fa-arrow-right"></i> Read More</a>
            </div>
        </div>
    </div>
</section>

<!-- ══ FEATURED DISHES ══ -->
<section class="featured-dishes">
    <div class="container">
        <div style="text-align:center; margin-bottom:48px;">
            <span class="section-tag"><i class="fa-solid fa-crown"></i> &nbsp;Signature Menu</span>
            <h2 class="section-heading">Featured Dishes</h2>
            <div class="gold-divider"></div>
        </div>
        <div class="dishes-grid">
            <div class="dish-card">
                <img src="images/dish1.jpg" alt="Chicken 65 Biryani">
                <div class="dish-content">
                    <h4><i class="fa-solid fa-drumstick-bite" style="color:var(--yellow);margin-right:6px;"></i>Chicken 65 Biryani</h4>
                    <p>Signature Chicken 65 Biryani — crispy Chicken 65 meets aromatic biryani in a bold fusion of spice and flavor.</p>
            
                </div>
            </div>
            <div class="dish-card">
                <img src="images/dish2.jpg" alt="Chicken Joint Biryani">
                <div class="dish-content">
                    <h4><i class="fa-solid fa-seedling" style="color:var(--yellow);margin-right:6px;"></i>Chicken Joint Biryani</h4>
                    <p>Signature Chicken Joint Biryani — succulent chicken cooked in a rich, aromatic spiced sauce, layered with fragrant basmati rice and finished with our chef's special blend of spices.</p>
        
                </div>
            </div>
            <div class="dish-card">
                <img src="images/dish3.jpg" alt="ChickenMughlaiBiryani">
                <div class="dish-content">
                    <h4><i class="fa-solid fa-fire-flame-curved" style="color:var(--yellow);margin-right:6px;"></i>Chicken Mughlai Biryani</h4>
                    <p>Signature Chicken Mughlai Biryani — tender Chicken Mughlai Biryani slow-cooked in a rich, aromatic sauce, layered with fragrant basmati rice.</p>
                </div>
            </div>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="menu.php" class="btn-gold"><i class="fa-solid fa-utensils"></i> See Full Menu</a>
        </div>
    </div>
</section>

<!-- ══ WHY CHOOSE US ══ -->
<section class="why-us">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <span class="section-tag"><i class="fa-solid fa-trophy"></i> &nbsp;Why Us</span>
            <h2 class="section-heading">Why Choose Murari</h2>
            <div class="gold-divider"></div>
        </div>
        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-carrot"></i></div>
                <h4>Fresh Ingredients</h4>
                <p>Carefully selected premium ingredients sourced daily.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-book-open"></i></div>
                <h4>Authentic Recipes</h4>
                <p>Traditional Indian cooking methods passed down generations.</p>
            </div>
            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-hat-chef"></i></div>
                <h4>Experienced Chefs</h4>
                <p>Passionate culinary professionals with decades of expertise.</p>
                <div class="chef-badge">
                    <i class="fa-solid fa-hat-chef"></i> Master Chefs
                </div>
            </div>
            <div class="feature-box">
                <div class="feature-icon"><i class="fa-solid fa-gem"></i></div>
                <h4>Premium Experience</h4>
                <p>Warm, welcoming atmosphere for every occasion.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══ TESTIMONIALS ══ -->
<section class="testimonials">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <span class="section-tag"><i class="fa-solid fa-comment-dots"></i> &nbsp;Reviews</span>
            <h2 class="section-heading">What Customers Say</h2>
            <div class="gold-divider"></div>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <p>Amazing biryani and excellent service. The Chicken65Biryani is absolutely incredible — perfectly spiced and so fragrant.</p>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <p>Authentic Indian flavours and a lovely warm atmosphere. The Gongura dishes are like nothing else I've tasted in the UK.</p>
                <div class="stars">★★★★★</div>
            </div>
            <div class="testimonial-card">
                <p>Best Indian restaurant experience in Coventry. We come here for every special occasion — the food and hospitality are second to none.</p>
                <div class="stars">★★★★★</div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>