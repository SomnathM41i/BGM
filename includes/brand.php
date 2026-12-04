<?php
/**
 * ============================================================
 *  BRAND CONFIGURATION — Bagwan Humsafar Matrimony
 * ============================================================
 *  The single place to change the site's name, contact details,
 *  domain, logo and colours. Every page loads this file through
 *  sys_dbconnection.php (or directly, for apis/).
 *
 *  >>> TODO before go-live: set BRAND_DOMAIN and the email/phone
 *      values below to your real details. Values marked
 *      "PLACEHOLDER" are temporary.
 * ============================================================
 */
if (defined('BRAND_NAME')) return;

// ---- Identity ------------------------------------------------
define('BRAND_NAME',       'Bagwan Humsafar Matrimony');
define('BRAND_SHORT',      'Bagwan Humsafar');
define('BRAND_TAGLINE',    'Trusted Matrimony for the Bagwan Community');
define('BRAND_TAGLINE_UR', 'हमसफ़र की तलाश, भरोसे के साथ');       // Hindi/Urdu tagline
define('BRAND_DESCRIPTION','Bagwan Humsafar Matrimony is a trusted matrimonial platform for the Bagwan and wider Muslim community — verified profiles, family values and privacy-first matchmaking.');
define('BRAND_KEYWORDS',   'Bagwan matrimony, Bagwan Humsafar, Muslim matrimony, Bagwan rishta, Muslim brides, Muslim grooms, nikah, Bagwan community marriage');

// ---- Domain & contact (PLACEHOLDER — update before go-live) --
define('BRAND_DOMAIN',        'bagwanhumsafar.com');               // PLACEHOLDER
define('BRAND_EMAIL',         'info@'    . BRAND_DOMAIN);          // PLACEHOLDER
define('BRAND_SUPPORT_EMAIL', 'support@' . BRAND_DOMAIN);          // PLACEHOLDER
define('BRAND_ADMIN_EMAIL',   'admin@'   . BRAND_DOMAIN);          // PLACEHOLDER
define('BRAND_NOREPLY_EMAIL', 'no-reply@'. BRAND_DOMAIN);          // PLACEHOLDER
define('BRAND_PHONE',         '+91 94035 50087');                  // kept from previous site — update if needed
define('BRAND_PHONE_RAW',     '+919403550087');
define('BRAND_WHATSAPP',      '919403550087');
define('BRAND_PHONE_2',       '+91 93093 94038');                  // kept from previous site — set '' to hide
define('BRAND_PHONE_2_RAW',   '+919309394038');
define('BRAND_ADDRESS',       'Maharashtra, India');               // PLACEHOLDER — full office address
define('BRAND_HOURS',         'Mon – Sat, 10 A.M. – 7 P.M.');

// ---- Social links (leave '' to hide) -------------------------
define('BRAND_FACEBOOK',  '');
define('BRAND_INSTAGRAM', '');
define('BRAND_YOUTUBE',   '');

// ---- Member ID prefix for NEW registrations -------------------
define('BRAND_ID_PREFIX', 'BH');

// ---- URLs ----------------------------------------------------
// Web path of the site root: "/" in production, "/BGM/public_html/" on localhost.
if (!defined('BRAND_BASE_PATH')) {
    $___root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $___doc  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $___base = ($___doc !== '' && stripos($___root, $___doc) === 0) ? substr($___root, strlen($___doc)) : '';
    define('BRAND_BASE_PATH', rtrim($___base, '/') . '/');
    unset($___root, $___doc, $___base);
}
// Absolute site URL (emails, payment callbacks, reset links, share links).
// Uses the host the site is actually being served from, so links keep working on
// whatever domain is live; BRAND_DOMAIN is only the fallback for CLI/cron runs.
if (!empty($_SERVER['HTTP_HOST']) && preg_match('/^[a-z0-9.\-]+(:\d+)?$/i', $_SERVER['HTTP_HOST'])) {
    $___https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
             || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    define('BRAND_URL', ($___https ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . BRAND_BASE_PATH);
    unset($___https);
} else {
    define('BRAND_URL', 'https://' . BRAND_DOMAIN . '/');
}

// ---- Logo & icons --------------------------------------------
define('BRAND_ASSET_DIR',   'css3/assets/brand/');
define('BRAND_LOGO',        BRAND_BASE_PATH . BRAND_ASSET_DIR . 'brand-logo.webp');     // 512px, site header
define('BRAND_LOGO_PNG',    BRAND_BASE_PATH . BRAND_ASSET_DIR . 'brand-logo.png');      // 512px PNG fallback
define('BRAND_LOGO_HIRES',  BRAND_BASE_PATH . BRAND_ASSET_DIR . 'brand-logo-4k.png');   // 4096px master
define('BRAND_LOGO_EMAIL',  BRAND_URL       . BRAND_ASSET_DIR . 'brand-logo-email.jpg');// absolute, for emails
define('BRAND_FAVICON',     BRAND_BASE_PATH . BRAND_ASSET_DIR . 'favicon-32.png');
define('BRAND_FAVICON_ICO', BRAND_BASE_PATH . BRAND_ASSET_DIR . 'favicon.ico');
define('BRAND_APPLE_ICON',  BRAND_BASE_PATH . BRAND_ASSET_DIR . 'favicon-180.png');

// ---- Colours (taken from the logo) ---------------------------
define('BRAND_COLOR_PRIMARY', '#0B3D35');   // deep emerald
define('BRAND_COLOR_ACCENT',  '#1F9578');   // jade green
define('BRAND_COLOR_GOLD',    '#C9A24A');   // gold
define('BRAND_COLOR_ROSE',    '#D9506A');   // rose (dupatta)

define('BRAND_COPYRIGHT', '© ' . date('Y') . ' ' . BRAND_NAME . '. All Rights Reserved.');

/** Standard <head> icon tags. */
function brand_head_icons(): string {
    return '<link rel="icon" type="image/png" sizes="32x32" href="' . BRAND_FAVICON . '">' . "\n"
         . '<link rel="shortcut icon" href="' . BRAND_FAVICON_ICO . '">' . "\n"
         . '<link rel="apple-touch-icon" href="' . BRAND_APPLE_ICON . '">' . "\n"
         . '<meta name="theme-color" content="' . BRAND_COLOR_PRIMARY . '">';
}
