<?php include 'includes/header.php'; ?>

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
    .ab-section { padding: 96px 20px; }
    .text-center { text-align: center; }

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
    .ab-body + .ab-body { margin-top: 16px; }

    /* ═══ HERO ═══ */
    .ab-hero {
        position: relative;
        height: 500px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .ab-hero-img {
        position: absolute;
        inset: 0; width: 100%; height: 100%;
        object-fit: cover; object-position: center 40%;
        filter: brightness(0.35) saturate(1.2);
        transform: scale(1.05);
        animation: heroZoom 14s ease-out forwards;
    }
    @keyframes heroZoom {
        from { transform: scale(1.05); }
        to   { transform: scale(1.00); }
    }
    .ab-hero-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(180deg, rgba(42,19,1,0.2) 0%, rgba(42,19,1,0.08) 40%, rgba(42,19,1,0.72) 100%);
    }
    .ab-hero-glow {
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 55%, rgba(255,215,0,0.09) 0%, transparent 65%);
    }
    .ab-hero-particles { position: absolute; inset: 0; pointer-events: none; }
    .ab-hero-particles span {
        position: absolute; bottom: -10px;
        width: 3px; height: 3px;
        background: var(--yellow); border-radius: 50%;
        opacity: 0; animation: particleRise 7s infinite;
    }
    .ab-hero-particles span:nth-child(1) { left:  8%; animation-delay: 0s;   animation-duration: 8s; }
    .ab-hero-particles span:nth-child(2) { left: 22%; animation-delay: 1.8s; animation-duration: 6s; }
    .ab-hero-particles span:nth-child(3) { left: 40%; animation-delay: 0.6s; animation-duration: 9s; }
    .ab-hero-particles span:nth-child(4) { left: 58%; animation-delay: 2.4s; animation-duration: 7s; }
    .ab-hero-particles span:nth-child(5) { left: 75%; animation-delay: 1.1s; animation-duration: 6s; }
    .ab-hero-particles span:nth-child(6) { left: 91%; animation-delay: 3s;   animation-duration: 8s; }
    @keyframes particleRise {
        0%   { transform: translateY(0) scale(0.5); opacity: 0; }
        20%  { opacity: 0.85; }
        100% { transform: translateY(-520px) scale(1.8); opacity: 0; }
    }
    .ab-hero-content { position: relative; z-index: 2; padding: 0 20px; }
    .ab-hero-eyebrow {
        display: inline-block;
        font-size: 0.72rem; letter-spacing: 0.42em; text-transform: uppercase;
        color: var(--yellow); border: 1px solid rgba(200,134,10,0.7);
        padding: 5px 20px; border-radius: 2px; margin-bottom: 22px;
    }
    .ab-hero-title {
        font-family: 'Cinzel', serif; font-weight: 900;
        font-size: clamp(2.6rem, 7vw, 5rem);
        color: var(--gold-pale); letter-spacing: 0.10em;
        line-height: 1.08; margin-bottom: 18px;
        text-shadow: 0 4px 40px rgba(0,0,0,0.6);
    }
    .ab-hero-rule {
        width: 180px; height: 1px;
        background: linear-gradient(to right, transparent, rgba(255,215,0,0.7), transparent);
        margin: 0 auto 18px;
    }
    .ab-hero-sub { font-size: 0.82rem; letter-spacing: 0.22em; text-transform: uppercase; color: rgba(253,240,204,0.6); }
    .ab-hero-sub a { color: var(--yellow); text-decoration: none; }
    .ab-hero-bottom {
        position: absolute; bottom: 0; left: 0; right: 0;
        height: 80px;
        background: linear-gradient(to top, var(--amber-bg), transparent);
    }

    /* ═══ DREAM BANNER ═══ */
    .dream-banner {
        background: linear-gradient(135deg, var(--amber-dark) 0%, var(--amber-mid) 50%, var(--amber-dark) 100%);
        border-top: 1px solid var(--divider);
        border-bottom: 1px solid var(--divider);
        padding: 72px 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .dream-banner::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 50%, rgba(255,215,0,0.08) 0%, transparent 65%);
    }
    .dream-banner-inner { position: relative; z-index: 1; max-width: 780px; margin: 0 auto; }
    .dream-tag {
        display: inline-flex; align-items: center; gap: 10px;
        font-size: 0.68rem; letter-spacing: 0.42em; text-transform: uppercase;
        color: var(--yellow);
        border: 1px solid rgba(200,134,10,0.5);
        padding: 6px 22px; border-radius: 2px;
        margin-bottom: 28px;
    }
    .dream-title {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.6rem, 4vw, 2.5rem);
        font-weight: 900;
        color: var(--gold-pale);
        letter-spacing: 0.08em;
        line-height: 1.15;
        margin-bottom: 10px;
        text-shadow: 0 0 40px rgba(255,215,0,0.15);
    }
    .dream-subtitle {
        font-family: 'Cinzel', serif;
        font-size: clamp(1rem, 2.5vw, 1.4rem);
        font-weight: 700;
        color: var(--yellow);
        letter-spacing: 0.12em;
        margin-bottom: 28px;
    }
    .dream-rule {
        width: 80px; height: 1px;
        background: linear-gradient(to right, transparent, var(--yellow), transparent);
        margin: 0 auto 28px;
    }
    .dream-body {
        font-size: 0.97rem;
        line-height: 2;
        color: rgba(253,240,204,0.72);
        max-width: 680px;
        margin: 0 auto;
    }
    .dream-body + .dream-body { margin-top: 16px; }

    /* ═══ STORY ═══ */
    .story-section { background: var(--amber-bg); }
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 64px;
        align-items: center;
    }
    .story-img-frame {
        position: relative; border-radius: 3px; overflow: hidden; line-height: 0;
    }
    .story-img-frame::before,
    .story-img-frame::after {
        content: ''; position: absolute;
        width: 36px; height: 36px;
        border-color: var(--yellow); border-style: solid;
        z-index: 3; pointer-events: none;
    }
    .story-img-frame::before { top: 14px; left: 14px; border-width: 2px 0 0 2px; }
    .story-img-frame::after  { bottom: 14px; right: 14px; border-width: 0 2px 2px 0; }
    .story-img-frame img {
        width: 100%; height: 500px;
        object-fit: cover; display: block;
        filter: brightness(0.85) saturate(1.15);
        transition: transform 0.7s ease, filter 0.7s ease;
    }
    .story-img-frame:hover img { transform: scale(1.04); filter: brightness(0.95) saturate(1.25); }
    .story-badge {
        position: absolute; bottom: 24px; right: 24px;
        background: var(--yellow); color: var(--amber-dark);
        font-family: 'Cinzel', serif; font-weight: 900;
        padding: 16px 24px; text-align: center;
        font-size: 0.7rem; letter-spacing: 0.12em; text-transform: uppercase;
        box-shadow: -6px 6px 28px rgba(0,0,0,0.45); z-index: 4; line-height: 1.4;
    }
    .story-badge strong { display: block; font-size: 2.4rem; line-height: 1; letter-spacing: 0; }
    .story-quote {
        margin-top: 36px; padding: 24px 28px;
        border-left: 3px solid var(--yellow);
        background: rgba(255,215,0,0.05); border-radius: 0 3px 3px 0;
    }
    .story-quote p {
        font-family: 'Cinzel', serif; font-size: 0.95rem;
        color: var(--gold-pale); line-height: 1.75; font-style: italic;
    }
    .story-quote cite {
        display: block; margin-top: 10px;
        font-size: 0.72rem; letter-spacing: 0.2em;
        text-transform: uppercase; color: var(--yellow); font-style: normal;
    }

    /* ═══ STATS ═══ */
    .stats-bar {
        background: linear-gradient(135deg, var(--yellow) 0%, #E8A825 100%);
        padding: 44px 20px; position: relative; overflow: hidden;
    }
    .stats-bar::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(255,255,255,0.18) 0%, transparent 60%);
    }
    .stat-wrap {
        display: flex; align-items: center; justify-content: center;
        flex-wrap: wrap; position: relative;
        max-width: 1140px; margin: 0 auto;
    }
    .stat-item { flex: 1 1 160px; text-align: center; padding: 12px 28px; position: relative; }
    .stat-item + .stat-item::before {
        content: ''; position: absolute;
        left: 0; top: 50%; transform: translateY(-50%);
        width: 1px; height: 48px; background: rgba(42,19,1,0.2);
    }
    .stat-number { font-family: 'Cinzel', serif; font-size: 2.5rem; font-weight: 900; color: var(--amber-dark); line-height: 1; display: block; }
    .stat-label  { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: var(--amber-mid); margin-top: 8px; display: block; }

    /* ═══ TIMELINE ═══ */
    .journey-section {
        background: var(--amber-dark);
        border-top: 1px solid var(--divider);
        border-bottom: 1px solid var(--divider);
    }
    .timeline { position: relative; margin-top: 60px; }
    .timeline::before {
        content: ''; position: absolute;
        left: 50%; top: 0; bottom: 0; width: 1px;
        background: linear-gradient(to bottom, transparent, var(--gold), transparent);
        transform: translateX(-50%);
    }
    .tl-item {
        display: grid;
        grid-template-columns: 1fr 60px 1fr;
        align-items: start;
        margin-bottom: 56px;
    }
    .tl-item:last-child { margin-bottom: 0; }
    .tl-left  { grid-column: 1; text-align: right; padding-right: 36px; padding-top: 4px; }
    .tl-mid   { grid-column: 2; display: flex; align-items: flex-start; justify-content: center; padding-top: 6px; }
    .tl-right { grid-column: 3; text-align: left;  padding-left: 36px;  padding-top: 4px; }
    .tl-dot {
        width: 16px; height: 16px; border-radius: 50%;
        background: var(--yellow); border: 3px solid var(--amber-dark);
        box-shadow: 0 0 0 2px var(--gold), 0 0 12px rgba(255,215,0,0.4);
        flex-shrink: 0;
    }
    .tl-year { font-family: 'Cinzel', serif; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.25em; color: var(--yellow); text-transform: uppercase; margin-bottom: 6px; }
    .tl-heading { font-family: 'Cinzel', serif; font-size: 1.05rem; font-weight: 700; color: var(--gold-pale); margin-bottom: 8px; line-height: 1.3; }
    .tl-body { font-size: 0.88rem; line-height: 1.85; color: rgba(253,240,204,0.58); }

    /* ═══ VALUES ═══ */
    .values-section { background: var(--amber-bg); }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        border: 1px solid var(--divider);
        border-radius: 4px; overflow: hidden;
        margin-top: 56px;
    }
    .value-card {
        padding: 48px 32px 44px;
        border-right: 1px solid var(--divider);
        transition: background 0.3s;
        position: relative; overflow: hidden;
    }
    .value-card::after {
        content: ''; position: absolute;
        bottom: 0; left: 0; right: 0; height: 2px;
        background: linear-gradient(90deg, var(--yellow), transparent);
        transform: scaleX(0); transform-origin: left;
        transition: transform 0.35s ease;
    }
    .value-card:hover::after { transform: scaleX(1); }
    .value-card:last-child { border-right: none; }
    .value-card:hover { background: rgba(255,215,0,0.05); }
    .value-icon {
        width: 50px; height: 50px;
        border: 1px solid var(--gold); border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        color: var(--yellow); font-size: 1.15rem; margin-bottom: 22px;
        transition: background 0.3s;
    }
    .value-card:hover .value-icon { background: rgba(255,215,0,0.08); }
    .value-card h4 {
        font-family: 'Cinzel', serif; font-size: 0.86rem; font-weight: 700;
        letter-spacing: 0.14em; text-transform: uppercase;
        color: var(--gold-pale); margin-bottom: 14px; line-height: 1.3;
    }
    .value-card p { font-size: 0.87rem; line-height: 1.88; color: rgba(253,240,204,0.57); margin: 0; }

    /* ═══ TEAM ═══ */
    .team-section { background: var(--amber-dark); border-top: 1px solid var(--divider); }
    .team-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        margin-top: 56px;
    }
    .team-card {
        border: 1px solid var(--divider); border-radius: 4px;
        overflow: hidden; display: flex; flex-direction: column;
        transition: border-color 0.3s, transform 0.3s, box-shadow 0.3s;
    }
    .team-card:hover {
        border-color: var(--gold); transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.35), 0 0 20px rgba(200,134,10,0.12);
    }
    .team-avatar {
        width: 100%; height: 260px;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        background: linear-gradient(145deg, var(--amber-mid) 0%, var(--amber-dark) 100%);
        border-bottom: 1px solid var(--divider);
        gap: 14px; position: relative; overflow: hidden;
    }
    .team-avatar::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 40%, rgba(255,215,0,0.06) 0%, transparent 65%);
    }
    .avatar-ring {
        width: 96px; height: 96px; border-radius: 50%;
        border: 2px solid var(--gold); background: rgba(200,134,10,0.15);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Cinzel', serif; font-size: 1.85rem; font-weight: 700;
        color: var(--gold-pale); position: relative; z-index: 1;
        transition: border-color 0.3s, background 0.3s;
    }
    .team-card:hover .avatar-ring { border-color: var(--yellow); background: rgba(200,134,10,0.28); }
    .avatar-label { font-size: 0.68rem; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(232,168,37,0.35); position: relative; z-index: 1; }
    .team-body { padding: 28px 30px 34px; flex: 1; display: flex; flex-direction: column; }
    .team-body h5 { font-family: 'Cinzel', serif; font-size: 1.05rem; color: var(--gold-pale); margin-bottom: 6px; line-height: 1.2; }
    .team-role { font-size: 0.7rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--yellow); margin-bottom: 16px; display: block; }
    .team-body p { font-size: 0.87rem; line-height: 1.82; color: rgba(253,240,204,0.58); margin: 0; }

    /* ═══ VISIT ═══ */
    .visit-section { background: var(--amber-bg); border-top: 1px solid var(--divider); }
    .visit-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        border: 1px solid var(--divider); border-radius: 4px;
        overflow: hidden; margin-top: 56px;
    }
    .visit-map iframe {
        width: 100%; height: 100%; min-height: 380px;
        border: none; display: block;
        filter: sepia(0.5) saturate(0.6) brightness(0.75);
    }
    .visit-details {
        padding: 52px 44px;
        background: var(--amber-dark);
        border-left: 1px solid var(--divider);
        display: flex; flex-direction: column; justify-content: center; gap: 28px;
    }
    .visit-row { display: flex; align-items: flex-start; gap: 18px; }
    .visit-icon {
        width: 40px; height: 40px; flex-shrink: 0;
        border: 1px solid var(--gold); border-radius: 3px;
        display: flex; align-items: center; justify-content: center;
        color: var(--yellow); font-size: 0.95rem; margin-top: 2px;
    }
    .visit-info label { display: block; font-size: 0.64rem; letter-spacing: 0.28em; text-transform: uppercase; color: var(--gold); margin-bottom: 5px; }
    .visit-info p,
    .visit-info a { font-size: 0.92rem; color: var(--text-light); line-height: 1.65; text-decoration: none; }
    .visit-info a:hover { color: var(--yellow); }

    /* ═══ CTA ═══ */
    .about-cta {
        background: linear-gradient(135deg, var(--amber-mid) 0%, var(--amber-dark) 100%);
        border-top: 1px solid var(--divider);
        padding: 100px 20px; text-align: center;
        position: relative; overflow: hidden;
    }
    .about-cta::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse at 50% 50%, rgba(255,215,0,0.07) 0%, transparent 65%);
    }
    .about-cta h2 {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.8rem, 4.5vw, 3rem);
        color: var(--gold-pale); margin-bottom: 18px;
        position: relative; z-index: 1; line-height: 1.15;
    }
    .about-cta p {
        font-size: 0.95rem; color: rgba(253,240,204,0.62);
        max-width: 460px; margin: 0 auto 44px; line-height: 1.9;
        position: relative; z-index: 1;
    }
    .cta-btns {
        display: flex; align-items: center; justify-content: center;
        gap: 16px; flex-wrap: wrap; position: relative; z-index: 1;
    }
    .btn-gold {
        background: var(--yellow); color: var(--amber-dark);
        font-family: 'Lato', sans-serif; font-weight: 700;
        font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase;
        padding: 15px 34px; border: none; border-radius: 2px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 9px;
        transition: background 0.2s, transform 0.15s; white-space: nowrap;
    }
    .btn-gold:hover { background: var(--gold-pale); transform: translateY(-2px); color: var(--amber-dark); }
    .btn-outline {
        background: transparent; color: var(--gold-pale);
        font-family: 'Lato', sans-serif; font-weight: 700;
        font-size: 0.78rem; letter-spacing: 0.14em; text-transform: uppercase;
        padding: 14px 34px; border: 2px solid var(--yellow); border-radius: 2px;
        text-decoration: none; display: inline-flex; align-items: center; gap: 9px;
        transition: background 0.2s, color 0.2s, transform 0.15s; white-space: nowrap;
    }
    .btn-outline:hover { background: var(--yellow); color: var(--amber-dark); transform: translateY(-2px); }

    /* ═══ INSTAGRAM / FOOTER ═══ */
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

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 991px) {
        .story-grid    { grid-template-columns: 1fr; gap: 40px; }
        .team-grid     { grid-template-columns: 1fr 1fr; }
        .values-grid   { grid-template-columns: 1fr 1fr; }
        .value-card:nth-child(2) { border-right: none; }
        .value-card:nth-child(1),
        .value-card:nth-child(2) { border-bottom: 1px solid var(--divider); }
        .visit-grid    { grid-template-columns: 1fr; }
        .visit-details { border-left: none; border-top: 1px solid var(--divider); padding: 40px 32px; }
        .timeline::before { left: 20px; transform: none; }
        .tl-item  { grid-template-columns: 40px 1fr; }
        .tl-left  { grid-column: 2; text-align: left; padding-right: 0; padding-left: 20px; }
        .tl-right { grid-column: 2; padding-left: 20px; }
        .tl-mid   { grid-column: 1; }
        .tl-empty { display: none; }
    }
    @media (max-width: 767px) {
        .ab-section  { padding: 68px 20px; }
        .ab-hero     { height: 380px; }
        .team-grid   { grid-template-columns: 1fr; }
        .story-img-frame img { height: 320px; }
        .stat-item   { flex: 1 1 120px; }
        .dream-banner { padding: 52px 20px; }
    }
    @media (max-width: 575px) {
        .ab-hero     { height: 320px; }
        .ab-section  { padding: 56px 20px; }
        .values-grid { grid-template-columns: 1fr; }
        .value-card  { border-right: none; border-bottom: 1px solid var(--divider); }
        .value-card:last-child { border-bottom: none; }
        .stat-item + .stat-item::before { display: none; }
    }
</style>

<!-- ══ HERO ══ -->
<section class="ab-hero">
    <img src="images/about.jpg" alt="Inside Murari Restaurant" class="ab-hero-img">
    <div class="ab-hero-overlay"></div>
    <div class="ab-hero-glow"></div>
    <div class="ab-hero-particles">
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>
    <div class="ab-hero-content">
        <span class="ab-hero-eyebrow">Who We Are</span>
        <h1 class="ab-hero-title">Our Story</h1>
        <div class="ab-hero-rule"></div>
        <p class="ab-hero-sub"><a href="index.php">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;About Us</p>
    </div>
    <div class="ab-hero-bottom"></div>
</section>

<!-- ══ DREAM BANNER ══ -->
<div class="dream-banner">
    <div class="dream-banner-inner">
        <div class="dream-tag">
            <i class="fa-solid fa-star"></i>
            A Dream Comes True
            <i class="fa-solid fa-star"></i>
        </div>
        <h2 class="dream-title">Murari Opens Its Doors</h2>
        <p class="dream-subtitle">Where a Dream Met Destiny</p>
        <div class="dream-rule"></div>
        <p class="dream-body">After years of hard work and perseverance, Surya finally achieved what once seemed impossible — opening his own restaurant. He named it Murari, after his beloved village, as a tribute to the place that shaped his values, inspired his cooking, and remained close to his heart throughout his journey.</p>
        <p class="dream-body">Murari was created with a simple vision: to bring authentic village flavours, family traditions, and genuine hospitality to every guest who walked through its doors.</p>
    </div>
</div>

<!-- ══ OUR STORY ══ -->
<section class="ab-section story-section">
    <div class="container">
        <div class="story-grid">

            <div class="story-img-frame">
                <img src="images/about.jpg" alt="Inside Murari Restaurant">
                <div class="story-badge">
                    <strong>2026</strong>
                    Est. in<br>Coventry
                </div>
            </div>

            <div>
                <span class="ab-eyebrow">Our Beginning</span>
                <h2 class="ab-title">A Kitchen Born<br>from Home</h2>
                <div class="ab-rule"></div>
                <p class="ab-body">Murari began with a single conviction: that the food cooked in Indian village homes — slow-simmered dals, hand-ground masalas, wood-fired breads — deserved a table far beyond its borders.</p>
                <p class="ab-body">Founded in Coventry in 2026, we named the restaurant after the warmth and spirit of rural Indian cooking. Every recipe in our kitchen has roots in a real household — passed down through generations, never written down, and now brought to 119 Gosford Street for you to taste.</p>
                <p class="ab-body">Murari serves the whole of Coventry and beyond, blending authentic technique with the finest local British produce — because great food is always about where you are <em>and</em> where you came from.</p>
                <div class="story-quote">
                    <p>"In our village, cooking was never a chore. It was how you said I love you."</p>
                    <cite>— Surya Murari, Founder</cite>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ══ STATS ══ -->
<div class="stats-bar">
    <div class="stat-wrap">
        <div class="stat-item"><span class="stat-number">2026</span><span class="stat-label">Year Founded</span></div>
        <div class="stat-item"><span class="stat-number">80+</span><span class="stat-label">Dishes on Menu</span></div>
        <div class="stat-item"><span class="stat-number">12 AM</span><span class="stat-label">Open Every Night</span></div>
        <div class="stat-item"><span class="stat-number">4.8&#9733;</span><span class="stat-label">Guest Rating</span></div>
        <div class="stat-item"><span class="stat-number">100%</span><span class="stat-label">Fresh Daily</span></div>
    </div>
</div>

<!-- ══ VISIT US ══ -->
<section class="ab-section visit-section">
    <div class="container">
        <div class="text-center">
            <span class="ab-eyebrow">Find Us</span>
            <h2 class="ab-title">Come Visit Murari</h2>
        </div>
        <div class="visit-grid">
            <div class="visit-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2430.4!2d-1.5068!3d52.4068!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4870ba!2s119+Gosford+Street+Coventry!5e0!3m2!1sen!2suk!4v1"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Murari Restaurant Location">
                </iframe>
            </div>
            <div class="visit-details">
                <div class="visit-row">
                    <div class="visit-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="visit-info">
                        <label>Address</label>
                        <p>119 Gosford Street, Coventry, CV1 5DL</p>
                    </div>
                </div>
                <div class="visit-row">
                    <div class="visit-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="visit-info">
                        <label>Opening Hours</label>
                        <p>Every Day &nbsp;·&nbsp; 12:30 PM – 12:00 AM</p>
                    </div>
                </div>
                <div class="visit-row">
                    <div class="visit-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="visit-info">
                        <label>Phone</label>
                        <a href="tel:+447526072242">+44 7526 072242</a>
                    </div>
                </div>
                <div class="visit-row">
                    <div class="visit-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="visit-info">
                        <label>Email</label>
                        <a href="mailto:murarikitchenofficial@gmail.com">murarikitchenofficial@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ CTA ══ -->
<section class="about-cta">
    <div class="container">
        <h2>Come Taste the Story</h2>
        <p>Every visit to Murari is a chapter in a long tradition. Walk in any day — we're open every day from 12:30 PM to midnight.</p>
        <div class="cta-btns">
            <a href="menu.php" class="btn-outline"><i class="fa-solid fa-utensils"></i> Explore the Menu</a>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.nav-links a').forEach(function(a) {
        if (a.getAttribute('href') === 'about.php' || a.getAttribute('href') === 'about1.php') {
            a.classList.add('active');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>