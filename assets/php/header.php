<?php
declare(strict_types=1);

/* ============================================================
 * Dameosai Policies - Global Header Partial (No Tailwind)
 * Same visual design as Dameosai header, without profile, cart,
 * or favorites. Navbar links come dynamically from policies/
 * using POLICIES_SITE_URL and SITE_URL from centralized .env.
 * ============================================================ */
require_once __DIR__ . '/helper.php';

$current_page = policies_current_slug();
$policy_links = policies_nav_links();
$site_name    = trim((string) ($global_settings['site_name'] ?? 'Dameosai'));
$logo_path    = trim((string) ($global_settings['logo_path'] ?? ''));
$favicon_path = trim((string) ($global_settings['favicon_path'] ?? ''));
$main_url     = main_site_url();
$policies_url = policies_base_url();

$seo_title = isset($page_title) && trim((string) $page_title) !== ''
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

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.cdnfonts.com/css/sreda" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Iconify Icons -->
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js" defer></script>

    <!-- AOS Animate On Scroll CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

    <!-- Standalone Policies Stylesheet (No Tailwind) -->
    <link rel="stylesheet" href="<?php echo h(policies_asset_url('assets/css/policies.css')); ?>" />

    <noscript><style>[data-aos]{opacity:1!important;transform:none!important}</style></noscript>
    <title><?php echo h($seo_title); ?></title>
</head>
<body class="policies-body">
    <a class="site-skip-link" href="#main-content">Skip to content</a>

    <!-- Global Nav (Policies Edition — No Profile, Cart, or Favorites) -->
    <header class="policies-header">
        <div class="policies-header-shell">
            <!-- Left: Brand Logo (Links to Main Site via SITE_URL) -->
            <a href="<?php echo h($main_url); ?>" aria-label="<?php echo h($site_name); ?> home" class="policies-brand">
                <?php if ($logo_path !== ''): ?>
                    <img src="<?php echo h(main_site_url($logo_path)); ?>" alt="<?php echo h($site_name); ?>" class="policies-brand-logo" />
                <?php else: ?>
                    <span class="policies-brand-mark">D</span>
                    <span><?php echo h($site_name); ?></span>
                <?php endif; ?>
            </a>

            <!-- Center: Policy Files Nav (Desktop, Env-Driven) -->
            <nav class="policies-nav-desktop" aria-label="Policies navigation">
                <a href="<?php echo h($main_url); ?>" class="policies-nav-link">Home</a>
                <?php foreach ($policy_links as $item): ?>
                    <a
                        href="<?php echo h($item['url']); ?>"
                        <?php echo $current_page === $item['slug'] ? 'aria-current="page"' : ''; ?>
                        class="policies-nav-link<?php echo $current_page === $item['slug'] ? ' is-active' : ''; ?>"
                    ><?php echo h($item['label']); ?></a>
                <?php endforeach; ?>
            </nav>

            <!-- Right: Mobile Menu Button -->
            <div class="policies-header-actions">
                <button class="policies-mobile-btn" aria-label="Open navigation menu" aria-expanded="false" aria-controls="site-mobile-nav" type="button">
                    <span class="iconify" data-icon="solar:hamburger-menu-linear" data-width="22" data-height="22" aria-hidden="true"></span>
                </button>
            </div>

            <!-- Mobile Navigation Dropdown -->
            <nav id="site-mobile-nav" aria-label="Mobile policies navigation" class="policies-nav-mobile" hidden>
                <a href="<?php echo h($main_url); ?>" class="policies-mobile-link">Home</a>
                <?php foreach ($policy_links as $item): ?>
                    <a
                        href="<?php echo h($item['url']); ?>"
                        <?php echo $current_page === $item['slug'] ? 'aria-current="page"' : ''; ?>
                        class="policies-mobile-link<?php echo $current_page === $item['slug'] ? ' is-active' : ''; ?>"
                    ><?php echo h($item['label']); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main id="main-content" class="policies-main">
