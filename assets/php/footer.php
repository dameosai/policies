<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Policies - Global Footer Partial (No Tailwind)
 * Same visual design as Dameosai footer, without cart, profile,
 * or checkout modals. Links use SITE_URL & POLICIES_SITE_URL.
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

    <!-- Footer Section -->
    <footer class="policies-footer" data-aos="fade-up">
        <div class="policies-footer-inner">
            <?php if ($footer_contact_address !== '' || $footer_contact_email !== '' || $footer_contact_phone !== ''): ?>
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

            <div class="policies-footer-grid">
                <!-- Branding -->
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

                <!-- Legal & Policies Links (Env-Driven) -->
                <div>
                    <h4 class="policies-footer-heading">Legal &amp; Policies</h4>
                    <ul class="policies-footer-list">
                        <?php foreach ($policy_links as $item): ?>
                            <li><a href="<?php echo h($item['url']); ?>"><?php echo h($item['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Main Site Links (Env-Driven) -->
                <div>
                    <h4 class="policies-footer-heading">Company</h4>
                    <ul class="policies-footer-list">
                        <li><a href="<?php echo h($main_url); ?>">Home</a></li>
                        <li><a href="<?php echo h(main_site_url('about')); ?>">About</a></li>
                        <li><a href="<?php echo h(main_site_url('services')); ?>">Services</a></li>
                        <li><a href="<?php echo h(main_site_url('contact')); ?>">Contact</a></li>
                    </ul>
                </div>

                <!-- Company Portals -->
                <div>
                    <h4 class="policies-footer-heading">Company Portals</h4>
                    <ul class="policies-footer-list">
                        <li><a href="https://lms.dameosai.com" target="_blank" rel="noopener noreferrer">DameosLMS</a></li>
                        <li><a href="https://mail.dameosai.com" target="_blank" rel="noopener noreferrer">Dameosmail</a></li>
                        <li><a href="https://pms.dameosai.com" target="_blank" rel="noopener noreferrer">DameosPMS</a></li>
                    </ul>
                </div>
            </div>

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
