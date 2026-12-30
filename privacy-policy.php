<?php
$page_title = "Privacy Policy";
include 'assets/php/header.php';
?>

<!-- Banner -->
<section class="policy-hero" data-aos="fade-up">
    <div class="policy-hero-inner">
        <span class="policy-eyebrow">Security &amp; Integrity</span>
        <h1 class="policy-title">Privacy Policy</h1>
        <p class="policy-updated">Last Updated: June 23, 2026</p>
    </div>
</section>

<!-- Content Block -->
<section class="policy-section" data-aos="fade-up">
    <div class="policy-container">
        <div class="policy-card" data-aos="fade-up">
            <div class="policy-block">
                <h3>1. Information We Collect</h3>
                <p>
                    At Dameosai, we collect information when you register an account, make purchases, request project scoping, or send contact messages. This data includes your name, email address, phone number, payment details, and optional profile images.
                </p>
            </div>

            <div class="policy-block">
                <h3>2. How We Use Your Data</h3>
                <p>
                    We use your details to process orders, verify digital license logs, issue JWT credentials, lock out malicious login attempts (protecting against credential stuffing), coordinate developer mentorships, and improve our services list. We do not sell or trade your personal data to external third parties.
                </p>
            </div>

            <div class="policy-block">
                <h3>3. Cookies and Session Tokens</h3>
                <p>
                    We use secure, HttpOnly session cookies to manage user logins and handle cart operations. We also use browser localStorage to cache your wishlist/favorites when you browse our catalog in guest mode. Please refer to our Cookie Policy for more details.
                </p>
            </div>

            <div class="policy-block">
                <h3>4. Data Security &amp; Storage</h3>
                <p>
                    All user passwords are encrypted using state-of-the-art bcrypt hashing. Our MySQL databases utilize prepared statements to defend against SQL injections, and sensitive configuration environments are locked down using secure server headers.
                </p>
            </div>

            <div class="policy-block">
                <h3>5. Your Data Rights</h3>
                <p>
                    You have the right to inspect, edit, or delete your account credentials at any time from your settings page. You may also request a full copy of your registered cart transactions or submitted internship applications.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'assets/php/footer.php'; ?>
