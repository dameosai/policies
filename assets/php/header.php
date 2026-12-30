<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Policies - Global Header Partial
 * Same design as Dameosai header, without profile/cart/favorites.
 * Navbar links are generated dynamically from policies/ files
 * using POLICIES_SITE_URL and SITE_URL from centralized .env.
 * ============================================================ */
require_once __DIR__ . '/helper.php';

$current_page    = policies_current_slug();
$policy_links    = policies_nav_links();
$site_name       = trim((string) ($global_settings['site_name'] ?? 'Dameosai'));
$logo_path       = trim((string) ($global_settings['logo_path'] ?? ''));
$favicon_path    = trim((string) ($global_settings['favicon_path'] ?? ''));
$main_url        = main_site_url();
$policies_url    = policies_base_url();

$seo_title       = isset($page_title) && trim((string) $page_title) !== ''
    ? trim((string) $page_title) . ' - ' . $site_name
    : 'Legal & Policies - ' . $site_name;
$seo_description = trim((string) ($page_description ?? 'Official legal policies, privacy, terms, refund, and cookie documentation for ' . $site_name . '.'));
$seo_keywords    = trim((string) ($page_keywords ?? 'Dameosai, privacy policy, terms and conditions, refund policy, cookie policy'));
$seo_robots      = trim((string) ($page_robots ?? 'index, follow'));
$canonical_url   = $current_page !== '' && $current_page !== 'index' ? policies_base_url($current_page) : $policies_url;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#ffffff" />
    <meta name="title" content="<?php echo h($seo_title); ?>" />
    <meta name="description" content="<?php echo h($seo_description); ?>" />
    <meta name="keywords" content="<?php echo h($seo_keywords); ?>" />
    <meta name="author" content="<?php echo h($site_name); ?>" />
    <meta name="robots" content="<?php echo h($seo_robots); ?>" />
    <meta name="googlebot" content="<?php echo h($seo_robots); ?>" />
    <link rel="canonical" href="<?php echo h($canonical_url); ?>" />

    <!-- Open Graph / Social Media Metadata -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?php echo h($site_name); ?>" />
    <meta property="og:title" content="<?php echo h($seo_title); ?>" />
    <meta property="og:description" content="<?php echo h($seo_description); ?>" />
    <meta property="og:url" content="<?php echo h($canonical_url); ?>" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="<?php echo h($seo_title); ?>" />
    <meta name="twitter:description" content="<?php echo h($seo_description); ?>" />

    <?php if ($favicon_path !== ''): ?>
    <link rel="icon" type="image/png" href="<?php echo h(main_site_url($favicon_path)); ?>" />
    <?php endif; ?>

    <!-- Sreda Font (CDNFonts) & Google Fonts Fallback -->
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['Sreda', 'Roboto Slab', 'Inter', 'sans-serif'],
              display: ['Sreda', 'Roboto Slab', 'Inter', 'sans-serif'],
              text: ['Sreda', 'Roboto Slab', 'Inter', 'sans-serif'],
            }
          }
        }
      };
    </script>

    <!-- Custom CSS (Same Dameosai Design System) -->
    <link rel="stylesheet" href="<?php echo h(policies_asset_url('assets/css/style.css')); ?>" />

    <!-- Iconify Icons -->
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

    <!-- AOS Motion -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script defer src="<?php echo h(policies_asset_url('assets/js/page-motion.js')); ?>"></script>
    <noscript><style>.site-loading-skeleton{display:none!important}[data-aos]{opacity:1!important;transform:none!important}</style></noscript>

    <title><?php echo h($seo_title); ?></title>
</head>
<body class="bg-white text-[#0a0a0a] font-sans min-h-screen flex flex-col">
    <div class="site-loading-skeleton" aria-hidden="true"><span></span></div>
    <a class="site-skip-link" href="#main-content">Skip to content</a>

    <!-- Global Nav (Clean Light-First SaaS Header — Policies Edition) -->
    <header class="site-global-header sticky top-3 z-50 text-slate-700 flex items-center px-4 sm:px-6 lg:px-8">
        <div class="site-header-shell max-w-7xl mx-auto w-full px-5 sm:px-7 lg:px-8 flex items-center justify-between">
            <!-- Left: Brand Logo (Links to Main Site via SITE_URL) -->
            <a href="<?php echo h($main_url); ?>" aria-label="<?php echo h($site_name); ?> home" class="flex items-center gap-2 font-display text-base font-extrabold text-[#0a0a0a] tracking-tight active-scale">
                <?php if ($logo_path !== ''): ?>
                    <img src="<?php echo h(main_site_url($logo_path)); ?>" alt="<?php echo h($site_name); ?>" class="h-8 w-auto object-contain" />
                <?php else: ?>
                    <span class="w-7 h-7 rounded-lg bg-[#0066ff] text-white flex items-center justify-center text-xs font-black shadow-sm">D</span>
                    <span><?php echo h($site_name); ?></span>
                <?php endif; ?>
            </a>

            <!-- Center: Policy Files Nav (Desktop, Env-Driven) -->
            <nav class="desktop-site-nav hidden md:flex items-center space-x-6 text-[13px] font-medium text-slate-600 px-6 py-2" aria-label="Policies navigation">
                <a href="<?php echo h($main_url); ?>" class="hover:text-[#0066ff] transition-colors">Home</a>
                <?php foreach ($policy_links as $item): ?>
                    <a
                        href="<?php echo h($item['url']); ?>"
                        <?php echo $current_page === $item['slug'] ? 'aria-current="page"' : ''; ?>
                        class="hover:text-[#0066ff] transition-colors <?php echo $current_page === $item['slug'] ? 'text-[#0066ff] font-semibold' : ''; ?>"
                    ><?php echo h($item['label']); ?></a>
                <?php endforeach; ?>
            </nav>

            <!-- Right: Mobile Menu Toggle (No Profile / Cart / Favorites) -->
            <div class="flex items-center gap-3">
                <button class="md:hidden hover:text-[#0066ff] transition-colors mobile-menu-btn active-scale cursor-pointer" aria-label="Open navigation menu" aria-expanded="false" aria-controls="site-mobile-nav" type="button">
                    <span class="iconify text-xl" data-icon="solar:hamburger-menu-linear"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <nav id="site-mobile-nav" aria-label="Mobile policies navigation" class="md:hidden nav-menu hidden border-b border-slate-200 bg-white/95 backdrop-blur-md px-4 py-3 space-y-2 z-30 absolute inset-x-0 top-full rounded-2xl shadow-lg">
            <a href="<?php echo h($main_url); ?>" class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 text-slate-700">Home</a>
            <?php foreach ($policy_links as $item): ?>
                <a
                    href="<?php echo h($item['url']); ?>"
                    <?php echo $current_page === $item['slug'] ? 'aria-current="page"' : ''; ?>
                    class="block px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 <?php echo $current_page === $item['slug'] ? 'text-[#0066ff] font-semibold bg-[#eff6ff]' : 'text-slate-700'; ?>"
                ><?php echo h($item['label']); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main id="main-content" class="flex-grow">
