<?php require_once __DIR__ . '/../includes/brand.php';
/**
 * VAPID keys for Web Push. Used when .env does not set them.
 * SECRET: keep this file off Git and out of chat. The webpush/.htaccess blocks web access,
 * and opening it directly would print nothing anyway.
 * Replacing these keys disconnects every device; members must turn notifications on again.
 */
return [
    'VAPID_PUBLIC_KEY'  => 'BOGva7ODbEZMN_PRd71WuiC3vo_r9l1l_-fQfGUqTKLBOZauCyEDZZmXBd6kwp8WlLdG4I4hOYBSZC5t_0fg_bk',
    'VAPID_PRIVATE_KEY' => '_cRqm8XRSHmB87a9ZU3Ew1Ztr7nzHUVhnVg7vGXAdQg',
    'VAPID_SUBJECT'     => 'mailto:' . BRAND_ADMIN_EMAIL . '',
];
