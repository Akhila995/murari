<?php include 'includes/header.php'; ?>

<style>
    /* ══════════════════════════════════════════
       ROOT & RESETS
    ══════════════════════════════════════════ */
    :root {
        --gold:        #C8860A;
        --gold-light:  #E8A825;
        --gold-pale:   #F5D580;
        --yellow:      #FFD700;
        --amber-dark:  #2A1301;
        --amber-mid:   #5C2E05;
        --amber-bg:    #1A0A00;
        --divider:     rgba(232,168,37,0.35);
        --text-bright: #FDF0CC;
        --text-muted:  rgba(253,240,204,0.6);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: var(--amber-bg);
        color: var(--text-bright);
        font-family: 'Lato', sans-serif;
        overflow-x: hidden;
    }

    /* ══════════════════════════════════════════
       HERO BANNER
    ══════════════════════════════════════════ */
    .gallery-hero {
        position: relative;
        height: 480px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #0D0500;
    }

    .gallery-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 60% at 50% 40%, rgba(200,134,10,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 40% 40% at 20% 80%, rgba(255,215,0,0.07) 0%, transparent 60%),
            radial-gradient(ellipse 40% 40% at 80% 20%, rgba(255,215,0,0.05) 0%, transparent 60%);
        animation: heroGlow 6s ease-in-out infinite alternate;
    }

    @keyframes heroGlow {
        from { opacity: 0.7; }
        to   { opacity: 1;   }
    }

    .hero-particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .hero-particles span {
        position: absolute;
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: var(--yellow);
        opacity: 0;
        animation: floatUp var(--dur, 8s) var(--delay, 0s) ease-in infinite;
    }

    @keyframes floatUp {
        0%   { opacity: 0;   transform: translateY(100px) scale(0.5); }
        15%  { opacity: 0.8; }
        85%  { opacity: 0.4; }
        100% { opacity: 0;   transform: translateY(-400px) scale(0.2); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 0 20px;
    }

    .hero-eyebrow {
        font-family: 'Lato', sans-serif;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.32em;
        text-transform: uppercase;
        color: var(--gold-light);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-bottom: 22px;
        opacity: 0;
        animation: fadeUp 0.8s 0.2s forwards;
    }

    .hero-eyebrow::before,
    .hero-eyebrow::after {
        content: '';
        display: block;
        width: 48px;
        height: 1px;
        background: linear-gradient(to right, transparent, var(--gold));
    }
    .hero-eyebrow::after {
        background: linear-gradient(to left, transparent, var(--gold));
    }

    .hero-title {
        font-family: 'Cinzel', serif;
        font-size: clamp(2.4rem, 6vw, 4.2rem);
        font-weight: 900;
        letter-spacing: 0.06em;
        line-height: 1.1;
        background: linear-gradient(135deg, var(--gold-pale) 0%, var(--yellow) 40%, var(--gold-light) 70%, var(--gold-pale) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 18px;
        opacity: 0;
        animation: fadeUp 0.8s 0.4s forwards;
        filter: drop-shadow(0 0 28px rgba(255,215,0,0.35));
    }

    .hero-subtitle {
        font-family: 'Lato', sans-serif;
        font-size: 1rem;
        font-style: italic;
        color: var(--text-muted);
        letter-spacing: 0.06em;
        margin-bottom: 36px;
        opacity: 0;
        animation: fadeUp 0.8s 0.6s forwards;
    }

    .hero-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        opacity: 0;
        animation: fadeUp 0.8s 0.8s forwards;
    }

    .hero-divider::before,
    .hero-divider::after {
        content: '';
        display: block;
        width: 80px;
        height: 1px;
        background: linear-gradient(to right, transparent, var(--gold));
    }
    .hero-divider::after {
        background: linear-gradient(to left, transparent, var(--gold));
    }

    .hero-divider-icon {
        color: var(--yellow);
        font-size: 1.1rem;
    }

    .gallery-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 120px;
        background: linear-gradient(transparent, var(--amber-bg));
        pointer-events: none;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0);    }
    }

    /* ══════════════════════════════════════════
       FILTER TABS
    ══════════════════════════════════════════ */
    .filter-bar {
        position: sticky;
        top: 72px;
        z-index: 100;
        background: rgba(26,10,0,0.97);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--divider);
        padding: 0 20px;
    }

    .filter-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 14px 0;
        flex-wrap: wrap;
    }

    .filter-btn {
        font-family: 'Lato', sans-serif;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--text-muted);
        background: transparent;
        border: 1px solid transparent;
        border-radius: 2px;
        padding: 8px 20px;
        cursor: pointer;
        transition: all 0.25s;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .filter-btn i { font-size: 0.75rem; }

    .filter-btn:hover {
        color: var(--yellow);
        border-color: var(--divider);
        background: rgba(255,215,0,0.05);
    }

    .filter-btn.active {
        color: var(--amber-dark);
        background: var(--yellow);
        border-color: var(--yellow);
    }

    /* ══════════════════════════════════════════
       GALLERY SECTION
    ══════════════════════════════════════════ */
    .gallery-section {
        max-width: 1280px;
        margin: 0 auto;
        padding: 60px 24px 100px;
    }

    .gallery-stats {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 48px;
        padding: 32px 0 52px;
        border-bottom: 1px solid var(--divider);
        margin-bottom: 52px;
        flex-wrap: wrap;
    }

    .stat-item { text-align: center; }

    .stat-number {
        font-family: 'Cinzel', serif;
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--yellow);
        display: block;
        line-height: 1;
        filter: drop-shadow(0 0 8px rgba(255,215,0,0.4));
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--text-muted);
        display: block;
        margin-top: 6px;
    }

    .stat-sep {
        width: 1px;
        height: 48px;
        background: var(--divider);
    }

    /* ══════════════════════════════════════════
       MASONRY GRID
    ══════════════════════════════════════════ */
    .gallery-grid {
        columns: 4;
        column-gap: 16px;
    }

    .gallery-item {
        break-inside: avoid;
        margin-bottom: 16px;
        position: relative;
        overflow: hidden;
        border-radius: 3px;
        cursor: pointer;
        border: 1px solid rgba(200,134,10,0.2);
        transition: border-color 0.3s, transform 0.3s;
        display: block;
    }

    .gallery-item:hover {
        border-color: var(--gold-light);
        transform: translateY(-4px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,215,0,0.3);
        z-index: 2;
    }

    .gallery-item img {
        width: 100%;
        display: block;
        transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .gallery-item:hover img { transform: scale(1.08); }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(26,4,0,0.95) 0%,
            rgba(26,4,0,0.5) 40%,
            rgba(200,134,10,0.1) 100%
        );
        opacity: 0;
        transition: opacity 0.35s;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 22px 18px;
    }

    .gallery-item:hover .gallery-overlay { opacity: 1; }

    .overlay-category {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--yellow);
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
        transform: translateY(8px);
        transition: transform 0.35s 0.05s;
    }

    .gallery-item:hover .overlay-category { transform: translateY(0); }

    .overlay-title {
        font-family: 'Cinzel', serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gold-pale);
        line-height: 1.3;
        transform: translateY(10px);
        transition: transform 0.35s 0.08s;
    }

    .gallery-item:hover .overlay-title { transform: translateY(0); }

    .overlay-zoom {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.6);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: 2px solid var(--yellow);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--yellow);
        font-size: 1rem;
        opacity: 0;
        transition: opacity 0.3s, transform 0.3s;
        background: rgba(26,4,0,0.6);
    }

    .gallery-item:hover .overlay-zoom {
        opacity: 1;
        transform: translate(-50%, -50%) scale(1);
    }

    .gallery-item::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 0 32px 32px 0;
        border-color: transparent var(--gold) transparent transparent;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: 3;
    }

    .gallery-item:hover::before { opacity: 0.7; }

    .gallery-item.tall img   { height: 420px; object-fit: cover; }
    .gallery-item.medium img { height: 280px; object-fit: cover; }
    .gallery-item.short img  { height: 200px; object-fit: cover; }

    /* ══════════════════════════════════════════
       FEATURED ROW
    ══════════════════════════════════════════ */
    .featured-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }

    .featured-row .gallery-item img { height: 460px; object-fit: cover; }

    /* ══════════════════════════════════════════
       CATEGORY STRIPS
    ══════════════════════════════════════════ */
    .category-strip {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 52px 0 28px;
    }

    .category-strip h3 {
        font-family: 'Cinzel', serif;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--gold-pale);
        white-space: nowrap;
    }

    .category-strip::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--divider);
    }

    .category-strip .strip-icon {
        color: var(--yellow);
        font-size: 0.9rem;
    }

    /* ══════════════════════════════════════════
       EVENTS CARDS (illustrated placeholders)
    ══════════════════════════════════════════ */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 8px;
    }

    .event-card {
        position: relative;
        overflow: hidden;
        border-radius: 3px;
        border: 1px solid rgba(200,134,10,0.25);
        cursor: pointer;
        transition: border-color 0.3s, transform 0.3s, box-shadow 0.3s;
        background: var(--amber-dark);
    }

    .event-card:hover {
        border-color: var(--gold-light);
        transform: translateY(-4px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,215,0,0.3);
    }

    .event-visual {
        height: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    /* Each event gets a unique illustrated gradient bg */
    .event-card:nth-child(1) .event-visual {
        background: radial-gradient(ellipse at 30% 60%, #3d1a00 0%, #1a0700 60%),
                    linear-gradient(135deg, #2a0e00 0%, #0d0400 100%);
    }
    .event-card:nth-child(2) .event-visual {
        background: radial-gradient(ellipse at 70% 40%, #2a1500 0%, #1a0700 60%),
                    linear-gradient(135deg, #200c00 0%, #0d0400 100%);
    }
    .event-card:nth-child(3) .event-visual {
        background: radial-gradient(ellipse at 50% 70%, #331200 0%, #1a0700 60%),
                    linear-gradient(135deg, #251000 0%, #0d0400 100%);
    }

    .event-icon-wrap {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 2px solid rgba(255,215,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(200,134,10,0.12);
        position: relative;
        z-index: 2;
        transition: border-color 0.3s, background 0.3s;
    }

    .event-card:hover .event-icon-wrap {
        border-color: var(--yellow);
        background: rgba(200,134,10,0.22);
    }

    .event-icon-wrap i {
        font-size: 2.2rem;
        color: var(--yellow);
        filter: drop-shadow(0 0 12px rgba(255,215,0,0.5));
    }

    /* Decorative rings */
    .event-visual::before,
    .event-visual::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(255,215,0,0.08);
    }
    .event-visual::before { width: 180px; height: 180px; }
    .event-visual::after  { width: 260px; height: 260px; }

    .event-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: var(--yellow);
        color: var(--amber-dark);
        font-size: 0.6rem;
        font-weight: 900;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 2px;
        z-index: 3;
    }

    .event-body {
        padding: 22px 20px 24px;
        border-top: 1px solid var(--divider);
    }

    .event-tag {
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--gold-light);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .event-title {
        font-family: 'Cinzel', serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gold-pale);
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .event-desc {
        font-size: 0.82rem;
        color: var(--text-muted);
        line-height: 1.65;
        margin-bottom: 18px;
    }

    .event-meta {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
    }

    .event-meta span {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .event-meta i { color: var(--gold); }

    /* ══════════════════════════════════════════
       LIGHTBOX
    ══════════════════════════════════════════ */
    .lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(10,3,0,0.96);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.35s;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .lightbox.open {
        opacity: 1;
        pointer-events: all;
    }

    .lightbox-inner {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        transform: scale(0.92);
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .lightbox.open .lightbox-inner { transform: scale(1); }

    .lightbox-img {
        max-width: 90vw;
        max-height: 78vh;
        object-fit: contain;
        border-radius: 3px;
        border: 1px solid rgba(200,134,10,0.5);
        box-shadow: 0 0 0 1px rgba(255,215,0,0.15), 0 40px 100px rgba(0,0,0,0.8);
        display: block;
    }

    .lightbox-caption {
        margin-top: 20px;
        text-align: center;
    }

    .lightbox-caption .lb-cat {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: var(--yellow);
        margin-bottom: 4px;
        display: block;
    }

    .lightbox-caption .lb-title {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--gold-pale);
    }

    .lb-close {
        position: absolute;
        top: -16px;
        right: -16px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(40,12,0,0.95);
        border: 1px solid var(--divider);
        color: var(--yellow);
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
        z-index: 10;
    }

    .lb-close:hover {
        background: var(--yellow);
        color: var(--amber-dark);
        transform: rotate(90deg);
    }

    .lb-nav {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(26,8,0,0.9);
        border: 1px solid var(--divider);
        color: var(--gold-light);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s;
    }

    .lb-nav:hover {
        background: var(--yellow);
        color: var(--amber-dark);
        border-color: var(--yellow);
        transform: translateY(-50%) scale(1.08);
    }

    .lb-prev { left: 24px; }
    .lb-next { right: 24px; }

    .lb-counter {
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: var(--text-muted);
        background: rgba(26,8,0,0.85);
        border: 1px solid var(--divider);
        padding: 6px 18px;
        border-radius: 20px;
    }

    /* ══════════════════════════════════════════
       CTA STRIP
    ══════════════════════════════════════════ */
    .gallery-cta {
        text-align: center;
        padding: 72px 20px;
        background: radial-gradient(ellipse 80% 60% at 50% 50%, rgba(200,134,10,0.12) 0%, transparent 70%);
        border-top: 1px solid var(--divider);
        border-bottom: 1px solid var(--divider);
        margin: 60px 0 0;
        position: relative;
        overflow: hidden;
    }

    .gallery-cta::before {
        content: '';
        position: absolute;
        top: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
        height: 2px;
        background: linear-gradient(to right, transparent, var(--yellow), transparent);
    }

    .cta-eyebrow {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--gold-light);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .cta-eyebrow::before, .cta-eyebrow::after {
        content: '';
        display: block;
        width: 40px;
        height: 1px;
        background: var(--gold);
    }

    .gallery-cta h2 {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.6rem, 4vw, 2.8rem);
        font-weight: 700;
        color: var(--gold-pale);
        margin-bottom: 14px;
    }

    .gallery-cta p {
        font-size: 0.95rem;
        color: var(--text-muted);
        max-width: 520px;
        margin: 0 auto 36px;
        line-height: 1.7;
    }

    .cta-buttons {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-gold {
        font-family: 'Lato', sans-serif;
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        background: var(--yellow);
        color: var(--amber-dark);
        text-decoration: none;
        padding: 14px 32px;
        border-radius: 2px;
        transition: all 0.25s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-gold:hover {
        background: var(--gold-pale);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255,215,0,0.3);
    }

    .btn-outline {
        font-family: 'Lato', sans-serif;
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        background: transparent;
        color: var(--gold-light);
        text-decoration: none;
        padding: 13px 32px;
        border: 1px solid var(--gold);
        border-radius: 2px;
        transition: all 0.25s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-outline:hover {
        background: rgba(255,215,0,0.08);
        border-color: var(--yellow);
        color: var(--yellow);
        transform: translateY(-2px);
    }

    /* ══════════════════════════════════════════
       ENTRANCE ANIMATION
    ══════════════════════════════════════════ */
    .gallery-item {
        opacity: 0;
        transform: translateY(28px);
        transition:
            opacity 0.55s ease,
            transform 0.55s ease,
            border-color 0.3s,
            box-shadow 0.3s;
    }

    .gallery-item.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .event-card {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.55s ease, transform 0.55s ease, border-color 0.3s, box-shadow 0.3s;
    }

    .event-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ══════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════ */
    @media (max-width: 1100px) {
        .gallery-grid { columns: 3; }
        .events-grid  { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 760px) {
        .gallery-grid { columns: 2; }
        .featured-row { grid-template-columns: 1fr; }
        .featured-row .gallery-item img { height: 280px; }
        .gallery-hero { height: 360px; }
        .stat-sep { display: none; }
        .gallery-stats { gap: 28px; }
        .events-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
        .gallery-grid { columns: 1; }
        .filter-inner { gap: 4px; }
        .filter-btn { font-size: 0.65rem; padding: 6px 12px; }
        .lb-nav { width: 40px; height: 40px; font-size: 0.9rem; }
        .lb-prev { left: 8px; }
        .lb-next { right: 8px; }
    }

    .section-tag {
        display: inline-block;
        font-size: 0.72rem;
        letter-spacing: 0.3em;
        color: var(--yellow);
        text-transform: uppercase;
        border-left: 3px solid var(--yellow);
        padding-left: 10px;
        margin-bottom: 14px;
        font-family: 'Lato', sans-serif;
        font-weight: 700;
    }

    .section-heading {
        font-family: 'Cinzel', serif;
        font-weight: 700;
        font-size: clamp(1.6rem, 4vw, 2.4rem);
        color: var(--gold-pale);
        margin-bottom: 14px;
    }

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

    @media (prefers-reduced-motion: reduce) {
        .gallery-item, .gallery-hero::before, .hero-particles span,
        .gallery-overlay, .gallery-overlay *, .overlay-zoom,
        .event-card { animation: none !important; transition: none !important; }
    }
</style>

<!-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ -->
<section class="gallery-hero">
    <div class="hero-particles">
        <span style="left:8%;  --dur:10s; --delay:0s;  width:4px;height:4px;"></span>
        <span style="left:18%; --dur:14s; --delay:2s;"></span>
        <span style="left:30%; --dur:9s;  --delay:1s;  width:5px;height:5px;"></span>
        <span style="left:42%; --dur:12s; --delay:3.5s;"></span>
        <span style="left:55%; --dur:11s; --delay:0.8s;width:4px;height:4px;"></span>
        <span style="left:67%; --dur:13s; --delay:2.2s;"></span>
        <span style="left:78%; --dur:9s;  --delay:1.5s;width:3px;height:3px;"></span>
        <span style="left:88%; --dur:15s; --delay:4s;"></span>
        <span style="left:24%; --dur:11s; --delay:5s;  width:5px;height:5px;"></span>
        <span style="left:62%; --dur:10s; --delay:6s;  width:4px;height:4px;"></span>
    </div>

    <div class="hero-content">
        <div class="hero-eyebrow">
            <i class="fa-solid fa-camera-retro"></i>
            Our Visual Story
        </div>
        <h1 class="hero-title">The Gallery</h1>
        <p class="hero-subtitle">Colours of India, Captured in Every Frame</p>
        <div class="hero-divider">
            <span class="hero-divider-icon"><i class="fa-solid fa-dharmachakra"></i></span>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════
     FILTER BAR  (Food + Events only)
══════════════════════════════════════════ -->
<div class="filter-bar">
    <div class="filter-inner">
        <button class="filter-btn active" data-filter="all">
            <i class="fa-solid fa-border-all"></i> All
        </button>
        <button class="filter-btn" data-filter="food">
            <i class="fa-solid fa-bowl-food"></i> Food
        </button>
        <button class="filter-btn" data-filter="events">
            <i class="fa-solid fa-champagne-glasses"></i> Events
        </button>
    </div>
</div>

<!-- ══════════════════════════════════════════
     GALLERY SECTION
══════════════════════════════════════════ -->
<section class="gallery-section">

    <!-- Stats -->
    <div class="gallery-stats">
        <div class="stat-item">
            <span class="stat-number">28+</span>
            <span class="stat-label">Signature Dishes</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
            <span class="stat-number">5★</span>
            <span class="stat-label">Google Rating</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
            <span class="stat-number">4K+</span>
            <span class="stat-label">Happy Guests</span>
        </div>
        <div class="stat-sep"></div>
        <div class="stat-item">
            <span class="stat-number">10+</span>
            <span class="stat-label">Years of Craft</span>
        </div>
    </div>

    <!-- ─── FOOD SECTION ─── -->
    <div class="category-strip" data-cat-strip="food">
        <span class="strip-icon"><i class="fa-solid fa-bowl-food"></i></span>
        <h3>Our Cuisine</h3>
    </div>

    <!-- Featured duo -->
    <div class="featured-row">
        <div class="gallery-item tall" data-cat="food" data-title="Spread of Murari Delights">
            <img src="images/Murari_Hero_01.jpg.jpeg" alt="Spread of Murari Delights" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> House Favourites</span>
                <div class="overlay-title">Spread of Murari Delights</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>
        <div class="gallery-item" data-cat="food" data-title="Murari Feast Table">
            <img src="images/Murari_Hero_02.jpg.jpeg" alt="Murari Feast Table" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Feast Spread</span>
                <div class="overlay-title">Murari Feast Table</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>
    </div>

    <!-- Masonry grid -->
    <div class="gallery-grid" style="margin-top: 16px;" id="gallery-container">

        <div class="gallery-item medium" data-cat="food" data-title="Chicken Biryani">
            <img src="images/Murari_ChickenBiryani.jpg.jpeg" alt="Chicken Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Biryani</span>
                <div class="overlay-title">Chicken Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="Chicken Ghee Roast">
            <img src="images/Murari_ChickenGheeRoast.jpg.jpeg" alt="Chicken Ghee Roast" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Signature Roast</span>
                <div class="overlay-title">Chicken Ghee Roast</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Chicken Lollipop">
            <img src="images/Murari_ChickenLolipop.jpeg" alt="Chicken Lollipop" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Starters</span>
                <div class="overlay-title">Chicken Lollipop</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Chicken Manchurian">
            <img src="images/Murari_ChickenManchurian.jpg.jpeg" alt="Chicken Manchurian" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Indo-Chinese</span>
                <div class="overlay-title">Chicken Manchurian</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Chicken Pakora">
            <img src="images/Murari_ChickenPakora.jpg.jpeg" alt="Chicken Pakora" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Starters</span>
                <div class="overlay-title">Chicken Pakora</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="Chilli Chicken">
            <img src="images/Murari_ChilliChicken.jpg.jpeg" alt="Chilli Chicken" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Crowd Favourite</span>
                <div class="overlay-title">Chilli Chicken</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Fish Pakora">
            <img src="images/Murari_FishPakora.jpg.jpeg" alt="Fish Pakora" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Seafood</span>
                <div class="overlay-title">Fish Pakora</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Fried Chicken Biryani">
            <img src="images/Murari_FriedChickenBiryani.jpg.jpeg" alt="Fried Chicken Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Biryani</span>
                <div class="overlay-title">Fried Chicken Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Gonjura Chicken Biryani">
            <img src="images/Murari_GonjuraChickenBiryani.jpg.jpeg" alt="Gonjura Chicken Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Chef's Special</span>
                <div class="overlay-title">Gonjura Chicken Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="Kaju Chicken Pakora">
            <img src="images/Murari_KajuChickenPakora.jpg.jpeg" alt="Kaju Chicken Pakora" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Premium Starter</span>
                <div class="overlay-title">Kaju Chicken Pakora</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Kaju Paneer Biryani">
            <img src="images/Murari_KajuPaneerBiryani.jpg.jpeg" alt="Kaju Paneer Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Vegetarian</span>
                <div class="overlay-title">Kaju Paneer Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Lamb Biryani">
            <img src="images/Murari_LambBiryani.jpg.jpeg" alt="Lamb Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> House Speciality</span>
                <div class="overlay-title">Lamb Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Chicken 65">
            <img src="images/Murari_Chicken65.jpg" alt="Chicken 65" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Classic</span>
                <div class="overlay-title">Chicken 65</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="65 Biryani">
            <img src="images/Murari_65Biryani.jpg.jpeg" alt="65 Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Signature Biryani</span>
                <div class="overlay-title">65 Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Chicken Join Biryani">
            <img src="images/Murari_ChickenJoinBiryani.jpg.jpeg" alt="Chicken Join Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Biryani</span>
                <div class="overlay-title">Chicken Join Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Malai Paneer Biryani">
            <img src="images/Murari_MalaiPaneerBiryani.jpg.jpeg" alt="Malai Paneer Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Vegetarian</span>
                <div class="overlay-title">Malai Paneer Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="Mughlai Biryani">
            <img src="images/Murari_MughlaiBIryani.jpg.jpeg" alt="Mughlai Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Chef's Special</span>
                <div class="overlay-title">Mughlai Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Plain Rice">
            <img src="images/Murari_PlainRice.jpg.jpeg" alt="Plain Rice" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Accompaniment</span>
                <div class="overlay-title">Plain Rice</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Raita">
            <img src="images/Murari_Raita.jpg.jpeg" alt="Raita" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Accompaniment</span>
                <div class="overlay-title">Raita</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Rassam">
            <img src="images/Murari_Rassam.jpg.jpeg" alt="Rassam" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> South Indian</span>
                <div class="overlay-title">Rassam</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item tall" data-cat="food" data-title="Sambar Rice">
            <img src="images/Murari_SambarRice.jpg.jpeg" alt="Sambar Rice" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> South Indian</span>
                <div class="overlay-title">Sambar Rice</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item medium" data-cat="food" data-title="Veg Dum Biryani">
            <img src="images/Murari_VegDumBiryani.jpg.jpeg" alt="Veg Dum Biryani" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Vegetarian</span>
                <div class="overlay-title">Veg Dum Biryani</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

        <div class="gallery-item short" data-cat="food" data-title="Veg Manchurian">
            <img src="images/Murari_VegManchurian.jpg.jpeg" alt="Veg Manchurian" loading="lazy">
            <div class="gallery-overlay">
                <span class="overlay-category"><i class="fa-solid fa-bowl-food"></i> Indo-Chinese</span>
                <div class="overlay-title">Veg Manchurian</div>
            </div>
            <div class="overlay-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
        </div>

    </div><!-- /.gallery-grid -->

    <!-- ─── EVENTS SECTION ─── -->
    <div class="category-strip" data-cat-strip="events" style="margin-top: 64px;">
        <span class="strip-icon"><i class="fa-solid fa-champagne-glasses"></i></span>
        <h3>Events & Celebrations</h3>
    </div>

    <div class="events-grid">

        <!-- Event 1: Private Dining -->
        <div class="event-card" data-cat="events">
            <div class="event-visual">
                <div class="event-icon-wrap">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <span class="event-badge">Book Now</span>
            </div>
            <div class="event-body">
                <div class="event-tag"><i class="fa-solid fa-champagne-glasses"></i> Private Dining</div>
                <div class="event-title">Intimate Dining Experiences</div>
                <p class="event-desc">Reserve our private dining alcove for up to 20 guests. A curated menu, personalised service, and the warm amber glow of Murari — made entirely yours for the evening.</p>
                <div class="event-meta">
                    <span><i class="fa-solid fa-users"></i> Up to 20 Guests</span>
                    <span><i class="fa-solid fa-clock"></i> 2–4 Hours</span>
                </div>
            </div>
        </div>

        <!-- Event 2: Birthday Celebrations -->
        <div class="event-card" data-cat="events">
            <div class="event-visual">
                <div class="event-icon-wrap">
                    <i class="fa-solid fa-cake-candles"></i>
                </div>
                <span class="event-badge">Popular</span>
            </div>
            <div class="event-body">
                <div class="event-tag"><i class="fa-solid fa-cake-candles"></i> Birthday Parties</div>
                <div class="event-title">Celebrate Your Special Day</div>
                <p class="event-desc">Let Murari be the backdrop to your birthday memories. We handle the décor, the feast, and the occasion — you just bring the people who matter most.</p>
                <div class="event-meta">
                    <span><i class="fa-solid fa-users"></i> 10–50 Guests</span>
                    <span><i class="fa-solid fa-gift"></i> Custom Décor</span>
                </div>
            </div>
        </div>

        <!-- Event 3: Corporate Lunches -->
        <div class="event-card" data-cat="events">
            <div class="event-visual">
                <div class="event-icon-wrap">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
            </div>
            <div class="event-body">
                <div class="event-tag"><i class="fa-solid fa-briefcase"></i> Corporate Events</div>
                <div class="event-title">Corporate Lunches & Gatherings</div>
                <p class="event-desc">Impress your team or clients with a Murari spread. From working lunches to end-of-quarter celebrations, we cater to your schedule with pre-set menus and priority seating.</p>
                <div class="event-meta">
                    <span><i class="fa-solid fa-users"></i> 15–80 Guests</span>
                    <span><i class="fa-solid fa-file-invoice"></i> GST Invoice</span>
                </div>
            </div>
        </div>

    </div><!-- /.events-grid -->

</section><!-- /.gallery-section -->

<!-- ══════════════════════════════════════════
     CTA STRIP
══════════════════════════════════════════ -->
<div class="gallery-cta">
    <div class="cta-eyebrow">
        <i class="fa-solid fa-calendar-check"></i> Experience It In Person
    </div>
    <h2>Dine With Us Tonight</h2>
    <p>
        Every photograph tells only half the story. Reserve a table and let the aromas,
        flavours, and warmth of Murari tell you the rest.
    </p>
    <div class="cta-buttons">
        <a href="menu.php" class="btn-outline">
            <i class="fa-solid fa-utensils"></i> Explore Menu
        </a>
    </div>
</div>

<!-- ══════════════════════════════════════════
     LIGHTBOX
══════════════════════════════════════════ -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer">
    <div class="lightbox-inner">
        <button class="lb-close" id="lb-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        <img class="lightbox-img" id="lb-img" src="" alt="">
        <div class="lightbox-caption">
            <span class="lb-cat" id="lb-cat"></span>
            <div class="lb-title" id="lb-title"></div>
        </div>
    </div>
    <button class="lb-nav lb-prev" id="lb-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="lb-nav lb-next" id="lb-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
    <div class="lb-counter" id="lb-counter"></div>
</div>

<!-- ══════════════════════════════════════════
     JAVASCRIPT
══════════════════════════════════════════ -->
<script>
(function () {

    /* ── FILTER ── */
    const filterBtns  = document.querySelectorAll('.filter-btn');
    const items       = Array.from(document.querySelectorAll('.gallery-item'));
    const eventCards  = Array.from(document.querySelectorAll('.event-card'));
    const catStrips   = document.querySelectorAll('[data-cat-strip]');

    function applyFilter(filter) {
        // Food items
        items.forEach(item => {
            const match = filter === 'all' || item.dataset.cat === filter;
            item.style.display = match ? '' : 'none';
            if (match) {
                item.classList.remove('visible');
                requestAnimationFrame(() => setTimeout(() => item.classList.add('visible'), 30));
            }
        });

        // Event cards
        const showEvents = filter === 'all' || filter === 'events';
        eventCards.forEach(card => {
            card.style.display = showEvents ? '' : 'none';
            if (showEvents) {
                card.classList.remove('visible');
                requestAnimationFrame(() => setTimeout(() => card.classList.add('visible'), 30));
            }
        });

        // Category strip headers
        catStrips.forEach(strip => {
            const stripCat = strip.dataset.catStrip;
            if (filter === 'all') {
                strip.style.display = '';
            } else {
                strip.style.display = stripCat === filter ? '' : 'none';
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter(btn.dataset.filter);
        });
    });

    /* ── SCROLL ENTRANCE ── */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 60);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    items.forEach(item => observer.observe(item));
    eventCards.forEach(card => observer.observe(card));

    /* ── LIGHTBOX ── */
    const lb        = document.getElementById('lightbox');
    const lbImg     = document.getElementById('lb-img');
    const lbCat     = document.getElementById('lb-cat');
    const lbTitle   = document.getElementById('lb-title');
    const lbClose   = document.getElementById('lb-close');
    const lbPrev    = document.getElementById('lb-prev');
    const lbNext    = document.getElementById('lb-next');
    const lbCounter = document.getElementById('lb-counter');

    let currentIdx   = 0;
    let visibleItems = [];

    function buildVisible() {
        visibleItems = items.filter(i => i.style.display !== 'none');
    }

    function openLightbox(item) {
        buildVisible();
        currentIdx = visibleItems.indexOf(item);
        showSlide(currentIdx);
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
        lbClose.focus();
    }

    function showSlide(idx) {
        const item  = visibleItems[idx];
        const img   = item.querySelector('img');
        const cat   = item.querySelector('.overlay-category')?.textContent?.trim() || '';
        const title = item.querySelector('.overlay-title')?.textContent?.trim() || '';

        lbImg.src            = img.src;
        lbImg.alt            = img.alt;
        lbCat.textContent    = cat;
        lbTitle.textContent  = title;
        lbCounter.textContent = `${idx + 1} / ${visibleItems.length}`;
        lbPrev.style.display = idx === 0 ? 'none' : '';
        lbNext.style.display = idx === visibleItems.length - 1 ? 'none' : '';
    }

    function closeLightbox() {
        lb.classList.remove('open');
        document.body.style.overflow = '';
    }

    items.forEach(item => item.addEventListener('click', () => openLightbox(item)));

    lbClose.addEventListener('click', closeLightbox);
    lb.addEventListener('click', e => { if (e.target === lb) closeLightbox(); });

    lbPrev.addEventListener('click', () => { if (currentIdx > 0) showSlide(--currentIdx); });
    lbNext.addEventListener('click', () => { if (currentIdx < visibleItems.length - 1) showSlide(++currentIdx); });

    document.addEventListener('keydown', e => {
        if (!lb.classList.contains('open')) return;
        if (e.key === 'Escape')     closeLightbox();
        if (e.key === 'ArrowLeft'  && currentIdx > 0)                       showSlide(--currentIdx);
        if (e.key === 'ArrowRight' && currentIdx < visibleItems.length - 1) showSlide(++currentIdx);
    });

    let touchStartX = 0;
    lb.addEventListener('touchstart', e => { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', e => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 50) {
            if (dx < 0 && currentIdx < visibleItems.length - 1) showSlide(++currentIdx);
            if (dx > 0 && currentIdx > 0)                       showSlide(--currentIdx);
        }
    }, { passive: true });

})();
</script>

<?php include 'includes/footer.php'; ?>