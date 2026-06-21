<!-- ══ INSTAGRAM ══ -->
<section class="instagram-section">
    <div class="container">
        <span class="section-tag" style="display:block;text-align:center;border-left:none;width:fit-content;margin:0 auto 12px;">
            <i class="fa-brands fa-instagram"></i> &nbsp;Follow Us
        </span>
        <h2 class="section-heading" style="text-align:center;">Stay Connected</h2>
        <div style="text-align:center;margin-top:12px;">
            <a href="https://instagram.com/murarikitchenofficial" target="_blank" class="instagram-handle">
                <i class="fa-brands fa-instagram"></i> Murari_official_uk
            </a>
        </div>
    </div>
</section>

<!-- ══ FOOTER ══ -->
<style>
    .footer-murari-img {
        height: 70px;
        width: auto;
        display: block;
        filter:
            drop-shadow(0 0 12px rgba(255,215,0,0.85))
            drop-shadow(0 0 28px rgba(255,190,0,0.45));
        animation: footerLogoGlow 3s ease-in-out infinite;
    }
    @keyframes footerLogoGlow {
        0%, 100% {
            filter:
                drop-shadow(0 0 8px rgba(255,215,0,0.65))
                drop-shadow(0 0 18px rgba(255,190,0,0.3));
        }
        50% {
            filter:
                drop-shadow(0 0 20px rgba(255,230,0,1))
                drop-shadow(0 0 44px rgba(255,200,0,0.75))
                drop-shadow(0 0 72px rgba(255,180,0,0.4));
        }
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
</style>

<footer style="background:#1A0A00;border-top:2px solid #C8860A;padding:50px 20px 28px;text-align:center;">

    <!-- Logo badge + MURARI image + tagline -->
    <div style="display:flex;align-items:center;justify-content:center;gap:18px;margin-bottom:16px;">

        <!-- Circular badge -->
        <div style="
            width:62px;height:62px;border-radius:50%;
            border:2px solid #FFD700;
            box-shadow:0 0 0 3px rgba(200,134,10,0.35),0 0 18px rgba(255,215,0,0.2);
            overflow:hidden;background:#2A1301;flex-shrink:0;">
            <img src="images/logo.png" alt="Murari Logo"
                 style="width:100%;height:100%;object-fit:cover;object-position:center;display:block;">
        </div>

        <!-- MURARI logo image + tagline stacked -->
        <div style="display:flex;flex-direction:column;align-items:flex-start;">
            <img src="images/mu.png" alt="MURARI" class="footer-murari-img">
            <div style="width:100%;height:1px;background:linear-gradient(to right,rgba(200,134,10,0.8),rgba(245,213,128,0.4),transparent);margin:5px 0;"></div>
            <span class="footer-tagline">Where Every Flavour Tells a Story</span>
        </div>
    </div>

    <!-- Thin gold rule -->
    <div style="width:80px;height:1px;background:linear-gradient(to right,transparent,#C8860A,transparent);margin:20px auto;"></div>

    <!-- Contact Row -->
    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px;margin-bottom:14px;">
        <a href="tel:+447526072242"
           style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;letter-spacing:0.04em;">
            <i class="fa-solid fa-phone" style="color:#FFD700;"></i> +44 7526 072242
        </a>
        <a href="mailto:murarikitchenofficial@gmail.com"
           style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;letter-spacing:0.04em;">
            <i class="fa-solid fa-envelope" style="color:#FFD700;"></i> murarikitchenofficial@gmail.com
        </a>
        <a href="https://instagram.com/murarikitchenofficial" target="_blank"
           style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;letter-spacing:0.04em;">
            <i class="fa-brands fa-instagram" style="color:#FFD700;"></i>Murari_official_uk
        </a>
    </div>

    <!-- Address -->
    <p style="font-size:0.8rem;color:rgba(253,240,204,0.4);letter-spacing:0.05em;display:flex;align-items:center;justify-content:center;gap:7px;margin-bottom:18px;">
        <i class="fa-solid fa-location-dot" style="color:#FFD700;"></i> 119 Gosford Street, Coventry, CV1 5DL
    </p>

    <!-- Thin gold rule -->
    <div style="width:80px;height:1px;background:linear-gradient(to right,transparent,#C8860A,transparent);margin:0 auto 20px;"></div>

    <!-- Nav Links -->
    <div style="display:flex;justify-content:center;flex-wrap:wrap;gap:24px;margin-bottom:18px;">
        <a href="index.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-house" style="color:#FFD700;"></i> Home
        </a>
        <a href="menu.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-utensils" style="color:#FFD700;"></i> Menu
        </a>
        <a href="about.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-info-circle" style="color:#FFD700;"></i> About
        </a>
        <a href="contact.php" style="color:#E8A825;text-decoration:none;font-size:0.82rem;display:flex;align-items:center;gap:7px;">
            <i class="fa-solid fa-phone" style="color:#FFD700;"></i> Contact
        </a>
    </div>

    <!-- Copyright -->
    <p style="font-size:0.75rem;color:rgba(253,240,204,0.25);margin-top:14px;letter-spacing:0.04em;">
        &copy; <?php echo date('Y'); ?> Murari Indian Village Restaurant. All rights reserved.
    </p>

</footer>

</body>
</html>