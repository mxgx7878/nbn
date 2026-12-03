<?php
/**
 * NBN – Nate By Nature · SMTP / mail configuration TEMPLATE
 * -----------------------------------------------------------------
 * 1. Copy this file to config/mail.php (or, more securely, to a folder ABOVE
 *    your public web root — see INSTALL.md, "Moving the config outside public_html").
 * 2. Fill in your SMTP details below.
 * 3. Never commit or share config/mail.php.
 */
return [
    // ---- SMTP server -------------------------------------------------
    // Gmail:       smtp.gmail.com, port 587, 'tls'  (requires a Google App Password)
    // cPanel host: mail.yourdomain.com, port 465 'ssl' or 587 'tls'
    'host'       => 'smtp.gmail.com',
    'port'       => 587,
    'encryption' => 'tls',          // 'tls' (STARTTLS, port 587), 'ssl' (SMTPS, port 465) or '' (none — not recommended)
    'auth'       => true,           // SMTP authentication (keep true)
    'username'   => 'n8bynature@gmail.com',
    'password'   => 'YOUR_SMTP_OR_APP_PASSWORD',

    // ---- Sender ------------------------------------------------------
    // Most providers (including Gmail) require this to be the SMTP account itself or a verified alias.
    'from_email' => 'n8bynature@gmail.com',
    'from_name'  => 'NBN – Nate By Nature Website',

    // ---- Recipients --------------------------------------------------
    // Every form submission (song requests, booking enquiries, contact messages) is delivered here.
    'to_email'   => 'graphicslodge5@gmail.com',
    'to_name'    => 'NBN Website Enquiries',
    // Optional extra recipients (array of email addresses), e.g. ['n8bynature@gmail.com']
    'cc'         => [],
    'bcc'        => [],

    // ---- Behaviour ---------------------------------------------------
    // Send the visitor a short "we've received your message" confirmation email.
    'send_confirmation' => false,
    // Subject prefix added to every notification email.
    'subject_prefix'    => '[NBN Website]',
    // Rate limiting: maximum submissions per visitor (IP) within the window below.
    'rate_limit_max'     => 5,
    'rate_limit_minutes' => 15,
    // Minimum seconds between page load and submit (bots submit instantly).
    'min_fill_seconds'   => 3,
    // true = write detailed SMTP errors to storage/logs/mail.log (never shown to visitors).
    'debug_log'  => true,
    'timeout'    => 20,
];
