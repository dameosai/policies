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
 * 4. Dynamic Policy Navigation Links (From Root Policy Files)
 * ============================================================ */
if (!function_exists('policies_nav_links')) {
    /**
     * @return array<int, array{slug: string, label: string, url: string}>
     */
    function policies_nav_links(): array
    {
        $labels = [
            'privacy-policy'     => 'Privacy Policy',
            'term-and-condition' => 'Terms & Conditions',
            'refund-policy'      => 'Refund Policy',
            'cookies'            => 'Cookie Policy',
            'account-deletion'   => 'Account Deletion',
        ];

        $root  = dirname(__DIR__, 2);
        $items = [];

        foreach ($labels as $slug => $label) {
            if (is_file($root . DIRECTORY_SEPARATOR . $slug . '.php')) {
                $items[] = [
                    'slug'  => $slug,
                    'label' => $label,
                    'url'   => policies_base_url($slug),
                ];
            }
        }

        // Minor: Include any future policy *.php files added to policies/ automatically.
        $files = glob($root . DIRECTORY_SEPARATOR . '*.php') ?: [];
        sort($files);
        foreach ($files as $file) {
            $slug = strtolower(basename($file, '.php'));
            if ($slug === 'index' || isset($labels[$slug])) {
                continue;
            }
            $items[] = [
                'slug'  => $slug,
                'label' => ucwords(str_replace(['-', '_'], ' ', $slug)),
                'url'   => policies_base_url($slug),
            ];
        }

        return $items;
    }
}

/* ============================================================
 * 5. Optional Safe Read of Public Settings, Social Links & Footer Menus
 * ============================================================ */
$global_settings = [];
$social_links    = [];
$footer_services = [];
$footer_company  = [];

if (function_exists('get_db_connection')) {
    try {
        $adminPdo        = get_db_connection('admin');
        $global_settings = $adminPdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
    } catch (Throwable $e) {
        // Fail silently if admin DB is temporarily unavailable.
    }
    try {
        $pdo             = get_db_connection('dai');
        $social_links    = $pdo->query('SELECT name, url, icon FROM social_links ORDER BY sort_order ASC, id ASC')->fetchAll() ?: [];
        $footer_services = $pdo->query("SELECT label, url FROM navigation_menus WHERE position = 'footer_services' ORDER BY sort_order ASC, id ASC")->fetchAll() ?: [];
        $footer_company  = $pdo->query("SELECT label, url FROM navigation_menus WHERE position = 'footer_company' ORDER BY sort_order ASC, id ASC")->fetchAll() ?: [];
    } catch (Throwable $e) {
        // Fail silently on public policy pages if DB is temporarily unavailable.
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
