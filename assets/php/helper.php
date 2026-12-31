<?php
declare(strict_types=1);

/* ============================================================
 * 1. Live Root & Centralized Components Path
 * ============================================================ */
$liveRoot    = '/home/sites/31a/f/ff536b85a5';
$centralRoot = is_file($liveRoot . '/.env') ? $liveRoot : dirname(__DIR__, 3);
$compRoot    = $centralRoot . DIRECTORY_SEPARATOR . 'components';

$dbModule = $compRoot . DIRECTORY_SEPARATOR . 'db' . DIRECTORY_SEPARATOR . 'db.php';
if (is_file($dbModule)) {
    require_once $dbModule;
}

/* ============================================================
 * 2. Load Centralized .env (No Demo/Hardcoded Secrets)
 * ============================================================ */
if (function_exists('dameos_load_env') && is_file($centralRoot . '/.env')) {
    dameos_load_env();
}

/* ============================================================
 * 3. URL & Escaping Helpers (Env-Driven)
 * ============================================================ */
if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('policies_env_url')) {
    function policies_env_url(string $key): string
    {
        return function_exists('dameos_env')
            ? rtrim(trim((string) (dameos_env($key, '') ?? '')), '/')
            : '';
    }
}

if (!function_exists('policies_base_url')) {
    function policies_base_url(string $path = ''): string
    {
        $base  = policies_env_url('POLICIES_SITE_URL');
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : $clean;
        }
        return $clean === '' ? $base . '/' : $base . '/' . $clean;
    }
}

if (!function_exists('main_site_url')) {
    function main_site_url(string $path = ''): string
    {
        $base  = policies_env_url('SITE_URL');
        $clean = ltrim($path, '/');
        if ($base === '') {
            return $clean === '' ? '/' : '/' . $clean;
        }
        return $clean === '' ? $base . '/' : $base . '/' . $clean;
    }
}

if (!function_exists('policies_asset_url')) {
    function policies_asset_url(string $relativePath): string
    {
        $clean    = ltrim($relativePath, '/');
        $diskPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
        $url      = $clean;
        if (is_file($diskPath)) {
            $ver = (int) @filemtime($diskPath);
            if ($ver > 0) {
                $url .= '?v=' . $ver;
            }
        }
        return $url;
    }
}

if (!function_exists('policies_current_slug')) {
    function policies_current_slug(): string
    {
        return strtolower(basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '.php'));
    }
}

/* ============================================================
 * 4. DB-Managed Policy Navigation Links (`admin_db.policies`)
 * ============================================================ */
if (!function_exists('policies_nav_links')) {
    /**
     * Loads navbar/footer policy links strictly from the `policies` table in admin DB.
     * @return array<int, array{slug: string, label: string, url: string}>
     */
    function policies_nav_links(): array
    {
        if (!function_exists('get_db_connection')) {
            return [];
        }

        try {
            $rows = get_db_connection('admin')
                ->query('SELECT slug, title FROM policies WHERE is_published = 1 AND show_in_nav = 1 ORDER BY sort_order ASC, id ASC')
                ->fetchAll(PDO::FETCH_ASSOC);

            $items = [];
            foreach ($rows as $row) {
                $slug  = trim((string) ($row['slug'] ?? ''));
                $title = trim((string) ($row['title'] ?? ''));
                if ($slug === '' || $title === '') {
                    continue;
                }
                $items[] = [
                    'slug'  => $slug,
                    'label' => $title,
                    'url'   => policies_base_url($slug),
                ];
            }
            return $items;
        } catch (Throwable $e) {
            return [];
        }
    }
}

/* ============================================================
 * 5. Safe Read of Public Settings, Social Links & Footer Menus (admin_db)
 * ============================================================ */
$global_settings = [];
$social_links    = [];
$footer_services = [];
$footer_company  = [];
$footer_portals  = [];

if (function_exists('get_db_connection')) {
    try {
        $adminPdo        = get_db_connection('admin');
        $global_settings = $adminPdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
        $social_links    = $adminPdo->query('SELECT name, url, icon FROM social_links ORDER BY sort_order ASC, id ASC')->fetchAll() ?: [];
        $footer_services = $adminPdo->query("SELECT label, url FROM navigation_menus WHERE position = 'footer_services' ORDER BY sort_order ASC, id ASC")->fetchAll() ?: [];
        $footer_company  = $adminPdo->query("SELECT label, url FROM navigation_menus WHERE position = 'footer_company' ORDER BY sort_order ASC, id ASC")->fetchAll() ?: [];
        $footer_portals  = $adminPdo->query("SELECT label, url FROM navigation_menus WHERE position = 'footer_portals' ORDER BY sort_order ASC, id ASC")->fetchAll() ?: [];
    } catch (Throwable $e) {
        // Fail silently on public policy pages if admin DB is temporarily unavailable.
    }
}

if (!function_exists('policies_resolve_menu_url')) {
    function policies_resolve_menu_url(string $url): string
    {
        $trimmed = trim($url);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }
        return main_site_url($trimmed);
    }
}
