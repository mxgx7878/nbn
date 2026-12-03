<?php
/**
 * NBN – Nate By Nature · Bootstrap
 * Loaded at the top of every page and the form handler.
 */
declare(strict_types=1);

if (!defined('NBN_ROOT')) {
    define('NBN_ROOT', dirname(__DIR__));
}

/* ---------- Session (used for CSRF protection, rate limiting and flash messages) ---------- */
if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    session_name('nbn_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ---------- Basic security headers ---------- */
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

/* ---------- Config + content ---------- */
$SITE  = require NBN_ROOT . '/config/site.php';
$DATA  = require NBN_ROOT . '/includes/data.php';
$ICONS = require NBN_ROOT . '/includes/icons.php';
@date_default_timezone_set((string) ($SITE['timezone'] ?? 'UTC')) || date_default_timezone_set('UTC');

/**
 * Locate the private mail config. Checked in order:
 *  1. NBN_MAIL_CONFIG environment variable (absolute path)
 *  2. ../nbn-config/mail.php  (one level ABOVE the site folder — recommended)
 *  3. config/mail.php         (inside the site, protected by .htaccess)
 */
function nbn_mail_config_path(): ?string
{
    $candidates = array_filter([
        getenv('NBN_MAIL_CONFIG') ?: null,
        dirname(NBN_ROOT) . '/nbn-config/mail.php',
        NBN_ROOT . '/config/mail.php',
    ]);
    foreach ($candidates as $path) {
        if (is_file($path) && is_readable($path)) {
            return $path;
        }
    }
    return null;
}

/* ======================================================================
   Helpers
   ====================================================================== */

/** HTML-escape. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Inline Lucide icon (ISC licence). */
function icon(string $name, string $class = ''): string
{
    global $ICONS;
    $svg = $ICONS['lucide'][$name] ?? '';
    if ($svg === '') {
        return '';
    }
    return str_replace('<svg', '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"', $svg);
}

/** Inline brand icon (Simple Icons, CC0). */
function brand_icon(string $name, string $class = ''): string
{
    global $ICONS;
    $svg = $ICONS['brands'][$name] ?? '';
    return $svg === '' ? '' : str_replace('<svg', '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"', $svg);
}

/** Asset URL with cache-busting version. */
function asset(string $path): string
{
    $file = NBN_ROOT . '/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return e($path) . '?v=' . $v;
}

/** Absolute base URL (for Open Graph / canonical). */
function base_url(): string
{
    global $SITE;
    if (!empty($SITE['base_url'])) {
        return rtrim($SITE['base_url'], '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host  = preg_replace('/[^a-z0-9.\-:\[\]]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    if (substr($dir, -9) === '/handlers') {
        $dir = substr($dir, 0, -9);
    }
    return ($https ? 'https' : 'http') . '://' . $host . $dir;
}

function two(int $n): string
{
    return str_pad((string) $n, 2, '0', STR_PAD_LEFT);
}

/** Contact detail or a placeholder. */
function contact_value(string $key): string
{
    global $SITE;
    return trim((string) ($SITE[$key] ?? ''));
}

/** Social URL (returns '#' when not yet supplied). */
function social_url(string $key): string
{
    global $SITE;
    return (string) ($SITE['social'][$key] ?? '#');
}

/** Event types for the booking form. */
function event_types(): array
{
    global $DATA;
    return array_merge(array_column($DATA['services'], 'event_type'), $DATA['event_types_extra']);
}

/* ---------- CSRF + bot protection ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Signed render timestamp used for the "too fast" bot check. */
function form_time_token(): string
{
    $t = (string) time();
    return $t . '.' . hash_hmac('sha256', $t, csrf_token());
}

/** Hidden security fields to include in every form. */
function form_guard_fields(string $formType, string $returnPage): string
{
    return
        '<input type="hidden" name="form_type" value="' . e($formType) . '" />' .
        '<input type="hidden" name="return_to" value="' . e($returnPage) . '" />' .
        '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '" />' .
        '<input type="hidden" name="form_ts" value="' . e(form_time_token()) . '" />' .
        // Honeypot: hidden from people, irresistible to bots. Must stay empty.
        '<div class="hp-field" aria-hidden="true"><label for="hp-' . e($formType) . '">Leave this field empty</label>' .
        '<input type="text" id="hp-' . e($formType) . '" name="website" value="" tabindex="-1" autocomplete="off" /></div>';
}

/* ---------- Flash messages (no-JavaScript fallback for forms) ---------- */
function flash_set(string $form, array $payload): void
{
    $_SESSION['flash'][$form] = $payload;
}

function flash_get(string $form): ?array
{
    $f = $_SESSION['flash'][$form] ?? null;
    unset($_SESSION['flash'][$form]);
    return $f;
}

/** Old input value after a failed non-JS submission. */
function old(?array $flash, string $key, string $default = ''): string
{
    return e($flash['old'][$key] ?? $default);
}

function field_error(?array $flash, string $key): string
{
    return e($flash['errors'][$key] ?? '');
}

/* ---------- Navigation ---------- */
function nav_items(): array
{
    return [
        'home'      => ['label' => 'Home',       'href' => 'index.php'],
        'about'     => ['label' => 'About Nate', 'href' => 'about.php'],
        'music'     => ['label' => 'Music',      'href' => 'music.php'],
        'equipment' => ['label' => 'Equipment',  'href' => 'equipment.php'],
        'services'  => ['label' => 'Services',   'href' => 'services.php'],
        'gallery'   => ['label' => 'Gallery',    'href' => 'gallery.php'],
        'contact'   => ['label' => 'Contact',    'href' => 'contact.php'],
    ];
}

/** Data passed to JavaScript (music library etc.). */
function js_payload(): array
{
    global $DATA, $SITE;
    return [
        'genres'        => $DATA['genres'],
        'tracks'        => $DATA['tracks'],
        'sampleLibrary' => (bool) $SITE['sample_library'],
        'endpoint'      => 'handlers/submit.php',
    ];
}
