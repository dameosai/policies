<?php
$page_title = "Cookie Policy";
include 'assets/php/header.php';
?>

<!-- Banner -->
<section class="policy-hero" data-aos="fade-up">
    <div class="policy-hero-inner">
        <span class="policy-eyebrow">Tracking Consent</span>
        <h1 class="policy-title">Cookie Policy</h1>
        <p class="policy-updated">Last Updated: June 23, 2026</p>
    </div>
</section>

<!-- Content Block -->
<section class="policy-section" data-aos="fade-up">
    <div class="policy-container">
        <div class="policy-card" data-aos="fade-up">
            <div class="policy-block">
                <h3>1. What Are Cookies?</h3>
                <p>
                    Cookies are tiny text files saved on your computer or mobile device when you visit websites. They help the site identify your active session, keep you signed in, remember your cart products, and optimize loading speeds.
                </p>
            </div>

            <div class="policy-block">
                <h3>2. Essential Cookies We Use</h3>
                <p>
                    We only use essential first-party cookies necessary to support the basic e-commerce functionalities of Dameosai:
                </p>
                <ul class="policy-list">
                    <li><strong>dameosai_jwt</strong>: Stored as a secure, HttpOnly cookie containing your encrypted JWT authentication token. It verifies your identity on every page.</li>
                    <li><strong>PHPSESSID</strong>: Standard PHP session identifier tracking cart updates and flash message alerts.</li>
                </ul>
            </div>

            <div class="policy-block">
                <h3>3. LocalStorage Preferences</h3>
                <p>
                    In addition to cookies, we utilize your browser's localStorage to cache the following preferences locally:
                </p>
                <ul class="policy-list">
                    <li><strong>dameosai_theme</strong>: Caches your preferred light or dark UI mode.</li>
                    <li><strong>dameosai_cart</strong>: Stores added services in guest mode, which syncs to the MySQL database on login.</li>
                    <li><strong>dameosai_wishlist</strong>: Caches favorited templates for guest accounts.</li>
                </ul>
            </div>

            <div class="policy-block">
                <h3>4. Managing Cookies</h3>
                <p>
                    You can restrict or block cookies through your browser privacy settings. However, disabling all cookies will prevent you from signing in or checking out licenses on our marketplace.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'assets/php/footer.php'; ?>
