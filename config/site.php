<?php
/**
 * NBN – Nate By Nature · Public site settings (safe to edit, contains no secrets).
 * SMTP credentials live in config/mail.php — never put passwords in this file.
 */
return [
    'name'          => 'NBN – Nate By Nature',
    'short_name'    => 'Nate By Nature',
    'tagline'       => 'Your Sound. Your Vibe. Your Experience.',

    // Full public URL of the site, no trailing slash (used for Open Graph / canonical tags).
    // Leave '' to auto-detect from the current request.
    'base_url'      => '',

    // Public contact details shown on the website.
    'email'         => 'n8bynature@gmail.com',
    'phone'         => '',   // e.g. '+61 400 000 000'  — '' shows "To be confirmed"
    'service_area'  => '',   // e.g. 'Based in Brisbane, QLD' — '' shows "To be confirmed"

    // Social profiles. Leave '#' until the real URL is supplied.
    'social' => [
        'instagram'  => '#',
        'facebook'   => '#',
        'tiktok'     => '#',
        'youtube'    => '#',
        'soundcloud' => '#',
    ],

    // While true, the music library is labelled as a sample library and each track shows a "Sample" tag.
    // Set to false once the tracks in includes/data.php are replaced with Nate's real library.
    'sample_library' => true,

    // Time zone used for email timestamps and date validation (PHP time zone name).
    'timezone'       => 'Australia/Sydney',

    'copyright_year' => '2026',
];
