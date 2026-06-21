<?php
include 'includes/header.php';
?>

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --gold:        #C8860A;
        --gold-light:  #E8A825;
        --gold-pale:   #F5D580;
        --yellow:      #FFD700;
        --amber-bg:    #3B1F02;
        --amber-mid:   #5C2E05;
        --amber-dark:  #2A1301;
        --text-light:  #FDF0CC;
        --divider:     rgba(232,168,37,0.35);
    }

    html { scroll-behavior: smooth; }
    body { background: var(--amber-bg); color: var(--text-light); font-family: 'Lato', sans-serif; font-weight: 300; }

    .container { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
    .ct-section { padding: 96px 20px; }
    .text-center { text-align: center; }

    /* ─── SHARED TOKENS ─── */
    .ab-eyebrow {
        display: inline-block;
        font-size: 0.68rem;
        letter-spacing: 0.38em;
        text-transform: uppercase;
        color: var(--yellow);
        border-bottom: 1px solid rgba(200,134,10,0.6);
        padding-bottom: 5px;
        margin-bottom: 16px;
    }
    .ab-title {
        font-family: 'Cinzel', serif;
        font-weight: 700;
        font-size: clamp(1.7rem, 4vw, 2.6rem);
        color: var(--gold-pale);
        line-height: 1.18;
    }
    .ab-rule {
        width: 52px; height: 2px;
        background: linear-gradient(90deg, var(--yellow), transparent);
        margin: 26px 0;
    }
    .ab-rule.center { margin: 22px auto 0; }
    .ab-body {
        font-size: 0.96rem;
        line-height: 1.95;
        color: rgba(253,240,204,0.70);
    }

    /* ═══════════════════════════════════════
       HERO BANNER
    ═══════════════════════════════════════ */
    .ct-hero {
        position: relative;
        height: 440px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .ct-hero-img {
        position: absolute;
        inset: 0; width: 100%; height: 100%;
        object-fit: cover; object-position: center 45%;
        filter: brightness(0.35) saturate(1.2);
        transform: scale(1.05);
        animation: heroZoom 14s ease-out forwards;
    }
    @keyframes heroZoom {
        from { transform: scale(1.05); }
        to   { transform: scale(1.00); }
    }
    .ct-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(180deg, rgba(42,19,1,0.2) 0%, rgba(42,19,1,0.08) 40%, rgba(42,19,1,0.78) 100%);
    }
    .ct-hero-glow {
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 55%, rgba(255,215,0,0.09) 0%, transparent 65%);
    }
    .ct-hero-particles { position: absolute; inset: 0; pointer-events: none; }
    .ct-hero-particles span {
        position: absolute; bottom: -10px;
        width: 3px; height: 3px;
        background: var(--yellow); border-radius: 50%;
        opacity: 0; animation: particleRise 7s infinite;
    }
    .ct-hero-particles span:nth-child(1) { left:  8%; animation-delay: 0s;   animation-duration: 8s; }
    .ct-hero-particles span:nth-child(2) { left: 22%; animation-delay: 1.8s; animation-duration: 6s; }
    .ct-hero-particles span:nth-child(3) { left: 40%; animation-delay: 0.6s; animation-duration: 9s; }
    .ct-hero-particles span:nth-child(4) { left: 58%; animation-delay: 2.4s; animation-duration: 7s; }
    .ct-hero-particles span:nth-child(5) { left: 75%; animation-delay: 1.1s; animation-duration: 6s; }
    .ct-hero-particles span:nth-child(6) { left: 91%; animation-delay: 3s;   animation-duration: 8s; }
    @keyframes particleRise {
        0%   { transform: translateY(0) scale(0.5); opacity: 0; }
        20%  { opacity: 0.85; }
        100% { transform: translateY(-460px) scale(1.8); opacity: 0; }
    }
    .ct-hero-content { position: relative; z-index: 2; padding: 0 20px; }
    .ct-hero-eyebrow {
        display: inline-block;
        font-size: 0.72rem; letter-spacing: 0.42em; text-transform: uppercase;
        color: var(--yellow); border: 1px solid rgba(200,134,10,0.7);
        padding: 5px 20px; border-radius: 2px; margin-bottom: 22px;
    }
    .ct-hero-title {
        font-family: 'Cinzel', serif; font-weight: 900;
        font-size: clamp(2.6rem, 7vw, 5rem);
        color: var(--gold-pale); letter-spacing: 0.10em;
        line-height: 1.08; margin-bottom: 18px;
        text-shadow: 0 4px 40px rgba(0,0,0,0.6);
    }
    .ct-hero-rule {
        width: 180px; height: 1px;
        background: linear-gradient(to right, transparent, rgba(255,215,0,0.7), transparent);
        margin: 0 auto 18px;
    }
    .ct-hero-sub { font-size: 0.82rem; letter-spacing: 0.22em; text-transform: uppercase; color: rgba(253,240,204,0.6); }
    .ct-hero-sub a { color: var(--yellow); text-decoration: none; }
    .ct-hero-bottom {
        position: absolute; bottom: 0; left: 0; right: 0;
        height: 80px;
        background: linear-gradient(to top, var(--amber-bg), transparent);
    }

    /* ═══════════════════════════════════════
       QUICK CONTACT CARDS
    ═══════════════════════════════════════ */
    .quick-section { background: var(--amber-bg); padding-top: 80px; }
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 26px;
        margin-top: 12px;
    }
    .quick-card {
        background: linear-gradient(160deg, rgba(255,215,0,0.05), transparent);
        border: 1px solid var(--divider);
        border-radius: 6px;
        padding: 38px 28px;
        text-align: center;
        text-decoration: none;
        display: block;
        transition: border-color 0.3s, transform 0.3s, box-shadow 0.3s, background 0.3s;
    }
    .quick-card:hover {
        border-color: var(--gold);
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.35), 0 0 20px rgba(200,134,10,0.15);
        background: rgba(255,215,0,0.07);
    }
    .quick-icon {
        width: 58px; height: 58px; margin: 0 auto 20px;
        border: 1px solid var(--gold); border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: var(--yellow); font-size: 1.3rem;
        transition: background 0.3s, transform 0.3s;
    }
    .quick-card:hover .quick-icon { background: rgba(255,215,0,0.1); transform: scale(1.08); }
    .quick-card h4 {
        font-family: 'Cinzel', serif; font-size: 0.82rem; font-weight: 700;
        letter-spacing: 0.16em; text-transform: uppercase;
        color: var(--gold-pale); margin-bottom: 12px;
    }
    .quick-card p { font-size: 0.95rem; color: var(--text-light); margin: 0; word-break: break-word; }
    .quick-card span.note { display: block; font-size: 0.76rem; color: rgba(253,240,204,0.5); margin-top: 6px; letter-spacing: 0.03em; }


    /* ═══════════════════════════════════════
       FULL MAP
    ═══════════════════════════════════════ */
    .map-section { background: var(--amber-dark); border-top: 1px solid var(--divider); }
    .map-frame-full {
        margin-top: 48px; border-radius: 6px; overflow: hidden;
        border: 1px solid var(--divider); line-height: 0;
    }
    .map-frame-full iframe { width: 100%; height: 420px; border: 0; filter: grayscale(0.25) brightness(0.92); }

    /* ═══════════════════════════════════════
       FAQ
    ═══════════════════════════════════════ */
    .faq-section { background: var(--amber-bg); }
    .faq-grid { max-width: 760px; margin: 56px auto 0; display: flex; flex-direction: column; gap: 14px; }
    .faq-item {
        border: 1px solid var(--divider); border-radius: 5px;
        background: rgba(255,215,0,0.02);
        overflow: hidden;
    }
    .faq-question {
        padding: 20px 26px;
        display: flex; align-items: center; justify-content: space-between;
        cursor: pointer; user-select: none;
    }
    .faq-question h5 {
        font-family: 'Cinzel', serif; font-size: 0.92rem; font-weight: 700;
        color: var(--gold-pale); line-height: 1.4; padding-right: 20px;
    }
    .faq-question i { color: var(--yellow); font-size: 0.85rem; transition: transform 0.3s; flex-shrink: 0; }
    .faq-item.open .faq-question i { transform: rotate(45deg); }
    .faq-answer {
        max-height: 0; overflow: hidden;
        transition: max-height 0.35s ease;
    }
    .faq-answer-inner { padding: 0 26px 22px; font-size: 0.88rem; line-height: 1.85; color: rgba(253,240,204,0.62); }
    .faq-item.open .faq-answer { max-height: 240px; }

    /* ═══════════════════════════════════════
       CTA
    ═══════════════════════════════════════ */
    .contact-cta {
        background: linear-gradient(135deg, var(--yellow) 0%, #E8A825 100%);
        padding: 70px 20px; text-align: center; position: relative; overflow: hidden;
    }
    .contact-cta::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(255,255,255,0.18) 0%, transparent 60%);
    }
    .contact-cta h2 {
        font-family: 'Cinzel', serif; font-weight: 900;
        font-size: clamp(1.7rem, 4vw, 2.6rem); color: var(--amber-dark);
        margin-bottom: 14px; position: relative;
    }
    .contact-cta p {
        font-size: 0.96rem; color: rgba(42,19,1,0.75); max-width: 560px;
        margin: 0 auto 30px; line-height: 1.7; position: relative;
    }
    .cta-btns { display: flex; justify-content: center; gap: 18px; flex-wrap: wrap; position: relative; }
    .btn-dark {
        background: var(--amber-dark); color: var(--gold-pale);
        font-family: 'Lato', sans-serif; font-weight: 700;
        font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase;
        padding: 14px 34px; border-radius: 2px; text-decoration: none;
        display: inline-flex; align-items: center; gap: 9px;
        transition: background 0.2s, transform 0.15s; white-space: nowrap;
    }
    .btn-dark:hover { background: #1A0A00; transform: translateY(-2px); }
    .btn-dark-outline {
        background: transparent; color: var(--amber-dark);
        font-family: 'Lato', sans-serif; font-weight: 700;
        font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase;
        padding: 14px 34px; border: 2px solid var(--amber-dark); border-radius: 2px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 9px;
        transition: background 0.2s, color 0.2s, transform 0.15s; white-space: nowrap;
    }
    .btn-dark-outline:hover { background: var(--amber-dark); color: var(--gold-pale); transform: translateY(-2px); }

    /* ═══════════════════════════════════════
       FOOTER INSTAGRAM — required by footer.php
    ═══════════════════════════════════════ */
    .instagram-section {
        background: var(--amber-dark);
        text-align: center; padding: 64px 20px;
        border-top: 1px solid var(--divider);
    }
    .section-tag {
        display: inline-block; font-size: 0.72rem;
        letter-spacing: 0.3em; color: var(--yellow);
        text-transform: uppercase; border-left: 3px solid var(--yellow);
        padding-left: 10px; margin-bottom: 14px;
    }
    .section-heading {
        font-family: 'Cinzel', serif; font-weight: 700;
        font-size: clamp(1.6rem, 4vw, 2.4rem);
        color: var(--gold-pale); margin-bottom: 14px;
    }
    .instagram-section .section-heading { margin-bottom: 6px; }
    .instagram-handle {
        display: inline-flex; align-items: center; gap: 10px;
        color: var(--yellow); font-size: 1.15rem;
        font-family: 'Cinzel', serif; letter-spacing: 0.1em;
        text-decoration: none; margin-top: 8px;
        transition: color 0.2s, transform 0.2s;
    }
    .instagram-handle:hover { color: var(--gold-pale); transform: translateY(-2px); }
    .instagram-handle i { font-size: 1.4rem; }

    /* ═══════════════════════════════════════
       RESPONSIVE
    ═══════════════════════════════════════ */
    @media (max-width: 991px) {
        .quick-grid { grid-template-columns: 1fr; gap: 18px; }
    }
    @media (max-width: 767px) {
        .ct-section  { padding: 68px 20px; }
        .ct-hero     { height: 360px; }
        .quick-section { padding-top: 60px; }
    }
    @media (max-width: 575px) {
        .ct-hero     { height: 320px; }
        .ct-section  { padding: 56px 20px; }
        .cta-btns { flex-direction: column; align-items: center; }
    }
</style>

<!-- ══ HERO ══ -->
<section class="ct-hero">
    <img src="images/hero.jpg" alt="Murari Indian Village Restaurant" class="ct-hero-img">
    <div class="ct-hero-overlay"></div>
    <div class="ct-hero-glow"></div>
    <div class="ct-hero-particles">
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>
    <div class="ct-hero-content">
        <span class="ct-hero-eyebrow">We'd Love to Hear From You</span>
        <h1 class="ct-hero-title">Get in Touch</h1>
        <div class="ct-hero-rule"></div>
        <p class="ct-hero-sub"><a href="index.php">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;Contact Us</p>
    </div>
    <div class="ct-hero-bottom"></div>
</section>

<!-- ══ QUICK CONTACT CARDS ══ -->
<section class="ct-section quick-section">
    <div class="container">
        <div class="quick-grid">
            <a href="tel:+447526072242" class="quick-card">
                <div class="quick-icon"><i class="fa-solid fa-phone"></i></div>
                <h4>Call Us</h4>
                <p>+44 7526 072242</p>
                <span class="note">Open every day, 12:30 PM – 12:00 AM</span>
            </a>
            <a href="mailto:murarikitchenofficial@gmail.com" class="quick-card">
                <div class="quick-icon"><i class="fa-solid fa-envelope"></i></div>
                <h4>Email Us</h4>
                <p>murarikitchenofficial@gmail.com</p>
                <span class="note">We reply within 24 hours</span>
            </a>
            <a href="https://www.google.com/maps/search/?api=1&query=119+Gosford+Street+Coventry+CV1+5DL" target="_blank" class="quick-card">
                <div class="quick-icon"><i class="fa-solid fa-location-dot"></i></div>
                <h4>Visit Us</h4>
                <p>119 Gosford Street</p>
                <span class="note">Coventry, CV1 5DL</span>
            </a>
        </div>
    </div>
</section>



<!-- ══ FULL MAP ══ -->
<section class="ct-section map-section">
    <div class="container">
        <div class="text-center">
            <span class="ab-eyebrow">Find Us</span>
            <h2 class="ab-title">Right in the Heart of Coventry</h2>
            <div class="ab-rule center"></div>
        </div>
        <div class="map-frame-full">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2430.4!2d-1.5068!3d52.4068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4870ba!2s119+Gosford+Street+Coventry!5e0!3m2!1sen!2suk!4v1"
                allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Murari Restaurant Location Map">
            </iframe>
        </div>
    </div>
</section>

<!-- ══ FAQ ══ -->
<section class="ct-section faq-section">
    <div class="container">
        <div class="text-center">
            <span class="ab-eyebrow">Quick Answers</span>
            <h2 class="ab-title">Frequently Asked Questions</h2>
            <div class="ab-rule center"></div>
        </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h5>Do you offer takeaway or delivery?</h5>
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div class="faq-answer"><div class="faq-answer-inner">Yes — you can order takeaway directly through our menu page, or call us and we'll prepare your order for collection.</div></div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h5>Can you accommodate dietary requirements?</h5>
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div class="faq-answer"><div class="faq-answer-inner">Absolutely. We have a wide range of vegetarian and vegan dishes, and our kitchen is happy to adjust spice levels or ingredients — just mention it when booking or let your server know.</div></div>
            </div>
            <div class="faq-item">
                <div class="faq-question">
                    <h5>Do you cater for private events or large groups?</h5>
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div class="faq-answer"><div class="faq-answer-inner">Yes, we love hosting celebrations. Send us a message with your group size and date using the form above, or call us directly to discuss options.</div></div>
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.nav-links a').forEach(function(a) {
        if (a.getAttribute('href') === 'contact.php') {
            a.classList.add('active');
        }
    });

    // FAQ accordion
    document.querySelectorAll('.faq-item').forEach(function(item) {
        item.querySelector('.faq-question').addEventListener('click', function() {
            var wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(function(i) { i.classList.remove('open'); });
            if (!wasOpen) item.classList.add('open');
        });
    });
</script>

<?php include 'includes/footer.php'; ?>