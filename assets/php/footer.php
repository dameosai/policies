<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Policies - Global Footer Partial
 * Same visual design as Dameosai footer, without cart/profile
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
    <footer class="mt-auto site-footer bg-[#f8fafc] text-[#0a0a0a] border-t border-[#e2e8f0] py-16 relative z-10 font-text">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if ($footer_contact_address !== '' || $footer_contact_email !== '' || $footer_contact_phone !== ''): ?>
            <!-- Business Contact Strip -->
            <div class="mb-12 pb-8 border-b border-[#e2e8f0] grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php if ($footer_contact_address !== ''): ?>
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#0066ff]/10 text-[#0066ff] flex items-center justify-center shrink-0">
                            <span class="iconify text-lg" data-icon="solar:map-point-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400">Address</span>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed mt-0.5"><?php echo h($footer_contact_address); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($footer_contact_email !== ''): ?>
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#0066ff]/10 text-[#0066ff] flex items-center justify-center shrink-0">
                            <span class="iconify text-lg" data-icon="solar:letter-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400">Email</span>
                            <a href="mailto:<?php echo h($footer_contact_email); ?>" class="text-xs sm:text-sm text-slate-700 hover:text-[#0066ff] transition-colors mt-0.5 block break-all"><?php echo h($footer_contact_email); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($footer_contact_phone !== ''): ?>
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#0066ff]/10 text-[#0066ff] flex items-center justify-center shrink-0">
                            <span class="iconify text-lg" data-icon="solar:phone-bold" aria-hidden="true"></span>
                        </span>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400">Phone</span>
                            <a href="tel:<?php echo h($footer_contact_phone); ?>" class="text-xs sm:text-sm text-slate-700 hover:text-[#0066ff] transition-colors mt-0.5 block"><?php echo h($footer_contact_phone); ?></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Branding -->
                <div class="space-y-4">
                    <h3 class="text-[#0a0a0a] font-display font-semibold text-lg tracking-wider"><?php echo h($site_name); ?></h3>
                    <?php if ($footer_desc !== ''): ?>
                    <p class="text-[14px] leading-relaxed text-slate-500">
                        <?php echo h($footer_desc); ?>
                    </p>
                    <?php endif; ?>
                    <?php if ($social_links !== []): ?>
                    <div class="flex flex-wrap gap-4 text-slate-500">
                        <?php foreach ($social_links as $social): ?>
                            <a href="<?php echo h((string) $social['url']); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-[#0066ff] transition-colors text-lg active-scale" title="<?php echo h((string) $social['name']); ?>">
                                <span class="iconify" data-icon="<?php echo h((string) $social['icon']); ?>"></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Policies Links (Env-Driven) -->
                <div>
                    <h4 class="text-[#0a0a0a] font-semibold text-sm uppercase tracking-wider mb-4">Legal &amp; Policies</h4>
                    <ul class="space-y-1.5 text-sm leading-relaxed text-slate-600">
                        <?php foreach ($policy_links as $item): ?>
                            <li><a href="<?php echo h($item['url']); ?>" class="hover:text-[#0066ff] transition-colors"><?php echo h($item['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Main Site Links (Env-Driven) -->
                <div>
                    <h4 class="text-[#0a0a0a] font-semibold text-sm uppercase tracking-wider mb-4">Company</h4>
                    <ul class="space-y-1.5 text-sm leading-relaxed text-slate-600">
                        <li><a href="<?php echo h($main_url); ?>" class="hover:text-[#0066ff] transition-colors">Home</a></li>
                        <li><a href="<?php echo h(main_site_url('about')); ?>" class="hover:text-[#0066ff] transition-colors">About</a></li>
                        <li><a href="<?php echo h(main_site_url('services')); ?>" class="hover:text-[#0066ff] transition-colors">Services</a></li>
                        <li><a href="<?php echo h(main_site_url('contact')); ?>" class="hover:text-[#0066ff] transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Company Portals -->
                <div>
                    <h4 class="text-[#0a0a0a] font-semibold text-sm uppercase tracking-wider mb-4">Company Portals</h4>
                    <ul class="space-y-1.5 text-sm leading-relaxed text-slate-600">
                        <li><a href="https://lms.dameosai.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#0066ff] transition-colors">DameosLMS</a></li>
                        <li><a href="https://mail.dameosai.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#0066ff] transition-colors">Dameosmail</a></li>
                        <li><a href="https://pms.dameosai.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#0066ff] transition-colors">DameosPMS</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-[#e2e8f0] text-center flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>
                    &copy; <?php echo date('Y'); ?>
                    <a href="<?php echo h($main_url); ?>" class="hover:text-[#0066ff] transition-colors"><?php echo h($site_name); ?></a>. All rights reserved.
                </p>
                <ul class="flex flex-wrap justify-center gap-x-4 gap-y-2">
                    <?php foreach ($policy_links as $item): ?>
                        <li><a href="<?php echo h($item['url']); ?>" class="hover:text-[#0066ff] transition-colors"><?php echo h($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <p>Owned by <a href="https://entracloud.net/" target="_blank" rel="noopener noreferrer" class="hover:text-[#0066ff] transition-colors">entracloud</a></p>
            </div>

            <div class="mt-10 pt-6 overflow-hidden text-center">
                <div class="mm-wordmark bg-gradient-to-b from-blue-700/25 via-slate-900/10 to-transparent bg-clip-text text-transparent tracking-tighter" aria-hidden="true">Dameosai</div>
            </div>
        </div>
    </footer>

    <script>
    (function() {
        var btn = document.querySelector('.mobile-menu-btn');
        var nav = document.getElementById('site-mobile-nav');
        if (!btn || !nav) return;
        btn.addEventListener('click', function() {
            var isHidden = nav.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', String(!isHidden));
        });
    })();
    </script>
</body>
</html>
