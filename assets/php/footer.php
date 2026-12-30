<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Policies - Global Footer Partial (No Tailwind)
 * Matches Dameosai's exact 5-column footer layout (contact strip,
 * services, company, portals, subscribe form, policy links,
 * ownership credit, and faded wordmark) using env-driven URLs.
 * ============================================================ */
require_once __DIR__ . '/helper.php';

$main_url               = main_site_url();
$policy_links           = policies_nav_links();
$site_name              = trim((string) ($global_settings['site_name'] ?? 'Dameosai'));
$footer_desc            = trim((string) ($global_settings['site_footer_description'] ?? ''));
$footer_contact_address = trim((string) ($global_settings['contact_address'] ?? ''));
$footer_contact_email   = trim((string) ($global_settings['contact_email'] ?? ''));
$footer_contact_phone   = trim((string) ($global_settings['contact_phone'] ?? ''));
?>
    </main>

    <!-- Footer Section (Exact Dameosai Layout) -->
    <footer class="policies-footer" data-aos="fade-up">
        <div class="policies-footer-inner">
            <?php if ($footer_contact_address !== '' || $footer_contact_email !== '' || $footer_contact_phone !== ''): ?>
            <!-- Business Contact Strip -->
            <div class="policies-contact-strip">
                <?php if ($footer_contact_address !== ''): ?>
                    <div class="policies-contact-item">
                        <span class="policies-contact-icon">
                            <span class="iconify" data-icon="solar:map-point-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="policies-contact-label">Address</span>
                            <p class="policies-contact-value"><?php echo h($footer_contact_address); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($footer_contact_email !== ''): ?>
                    <div class="policies-contact-item">
                        <span class="policies-contact-icon">
                            <span class="iconify" data-icon="solar:letter-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="policies-contact-label">Email</span>
                            <a href="mailto:<?php echo h($footer_contact_email); ?>" class="policies-contact-value"><?php echo h($footer_contact_email); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($footer_contact_phone !== ''): ?>
                    <div class="policies-contact-item">
                        <span class="policies-contact-icon">
                            <span class="iconify" data-icon="solar:phone-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="policies-contact-label">Phone</span>
                            <a href="tel:<?php echo h($footer_contact_phone); ?>" class="policies-contact-value"><?php echo h($footer_contact_phone); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- 5-Column Footer Grid -->
            <div class="policies-footer-grid">
                <!-- 1. Branding & Social Links -->
                <div class="policies-footer-brand">
                    <h3 class="policies-footer-title"><?php echo h($site_name); ?></h3>
                    <?php if ($footer_desc !== ''): ?>
                    <p class="policies-footer-desc"><?php echo h($footer_desc); ?></p>
                    <?php endif; ?>
                    <?php if ($social_links !== []): ?>
                    <div class="policies-social-row">
                        <?php foreach ($social_links as $social): ?>
                            <a href="<?php echo h((string) $social['url']); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo h((string) $social['name']); ?>">
                                <span class="iconify" data-icon="<?php echo h((string) $social['icon']); ?>" aria-hidden="true"></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- 2. Our Services (From DB navigation_menus) -->
                <div>
                    <h4 class="policies-footer-heading">Our Services</h4>
                    <ul class="policies-footer-list">
                        <?php foreach ($footer_services as $menu): ?>
                            <li><a href="<?php echo h(policies_resolve_menu_url((string) $menu['url'])); ?>"><?php echo h((string) $menu['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- 3. Company (From DB navigation_menus) -->
                <div>
                    <h4 class="policies-footer-heading">Company</h4>
                    <ul class="policies-footer-list">
                        <?php foreach ($footer_company as $menu): ?>
                            <li><a href="<?php echo h(policies_resolve_menu_url((string) $menu['url'])); ?>"><?php echo h((string) $menu['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- 4. Company Portals -->
                <div>
                    <h4 class="policies-footer-heading">Company Portals</h4>
                    <ul class="policies-footer-list">
                        <li><a href="https://lms.dameosai.com" target="_blank" rel="noopener noreferrer">DameosLMS</a></li>
                        <li><a href="https://mail.dameosai.com" target="_blank" rel="noopener noreferrer">Dameosmail</a></li>
                        <li><a href="https://pms.dameosai.com" target="_blank" rel="noopener noreferrer">DameosPMS</a></li>
                    </ul>
                </div>

                <!-- 5. Subscribe Form (Posts to Main Site /subscribe) -->
                <div>
                    <h4 class="policies-footer-heading">Subscribe</h4>
                    <p class="policies-subscribe-desc">Stay updated with our latest news and offers.</p>
                    <form id="footer-subscribe-form" action="<?php echo h(main_site_url('subscribe')); ?>" method="POST" class="policies-subscribe-form">
                        <input type="email" name="email" placeholder="Your email address" class="policies-subscribe-input" required />
                        <button type="submit" class="policies-subscribe-btn">Subscribe</button>
                    </form>
                </div>
            </div>

            <!-- Bottom Legal & Copyright Row -->
            <div class="policies-footer-bottom">
                <p>
                    &copy; <span id="policies-year"><?php echo date('Y'); ?></span>
                    <a href="<?php echo h($main_url); ?>"><?php echo h($site_name); ?></a>. All rights reserved.
                </p>
                <ul class="policies-bottom-links">
                    <?php foreach ($policy_links as $item): ?>
                        <li><a href="<?php echo h($item['url']); ?>"><?php echo h($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <p>Owned by <a href="https://entracloud.net/" target="_blank" rel="noopener noreferrer">entracloud</a></p>
            </div>

            <div class="policies-wordmark-wrap">
                <div class="policies-wordmark" aria-hidden="true">Dameosai</div>
            </div>
        </div>
    </footer>

    <!-- AOS Script & Policies JS (Initializes AOS + Mobile Menu) -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js" defer></script>
    <script src="<?php echo h(policies_asset_url('assets/js/policies.js')); ?>" defer></script>
</body>
</html>
