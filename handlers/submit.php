<?php
/**
 * NBN – Nate By Nature · Form handler
 * ---------------------------------------------------------------------------
 * Handles: song requests (request), booking enquiries (booking) and general
 * contact messages (contact).
 *
 * Protection: CSRF token, honeypot field, minimum fill time (signed timestamp),
 * per-visitor rate limiting, link-spam filter, strict server-side validation.
 * Delivery: PHPMailer over authenticated SMTP (config/mail.php).
 *
 * Responds with JSON for JavaScript (fetch) submissions, or redirects back to
 * the page with a flash message when JavaScript is unavailable.
 */
declare(strict_types=1);

define('NBN_ROOT', dirname(__DIR__));
require NBN_ROOT . '/includes/bootstrap.php';
require NBN_ROOT . '/includes/mailer.php';

$wantsJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false
    || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

$forms = [
    'request' => ['anchor' => '#request-form', 'default_return' => 'request.php'],
    'booking' => ['anchor' => '#booking-form', 'default_return' => 'contact.php'],
    'contact' => ['anchor' => '#contact-form', 'default_return' => 'contact.php'],
];
$allowedReturn = ['index.php', 'request.php', 'contact.php', 'music.php', 'services.php'];

$formType = (string) ($_POST['form_type'] ?? '');
$return   = in_array($_POST['return_to'] ?? '', $allowedReturn, true)
    ? (string) $_POST['return_to']
    : ($forms[$formType]['default_return'] ?? 'contact.php');

/** Send the response (JSON or redirect + flash) and stop. */
function respond(bool $ok, string $message, array $errors = [], int $status = 200, array $extra = []): void
{
    global $wantsJson, $formType, $forms, $return;
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(array_merge(['ok' => $ok, 'message' => $message, 'errors' => (object) $errors], $extra), JSON_UNESCAPED_UNICODE);
        exit;
    }
    $old = $_POST;
    unset($old['csrf_token'], $old['form_ts'], $old['website']);
    flash_set($formType ?: 'contact', ['ok' => $ok, 'message' => $message, 'errors' => $errors, 'old' => $ok ? [] : $old]);
    $anchor = $forms[$formType]['anchor'] ?? '';
    header('Location: ../' . $return . ($ok ? (strpos($return, '?') === false ? '?sent=1' : '&sent=1') : '') . $anchor, true, 303);
    exit;
}

/* ---------------------------------------------------------------------------
   1. Request checks
   --------------------------------------------------------------------------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    if ($wantsJson) {
        respond(false, 'Method not allowed.', [], 405);
    }
    header('Location: ../contact.php', true, 303);
    exit;
}

if (!isset($forms[$formType])) {
    respond(false, 'Unknown form. Please refresh the page and try again.', [], 400);
}

$token = (string) ($_POST['csrf_token'] ?? '');
if ($token === '' || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    respond(false, 'Your session has expired. Please refresh the page and try again.', [], 419);
}

/* ---------------------------------------------------------------------------
   2. Bot protection
   --------------------------------------------------------------------------- */
[$mailCfg, $cfgError] = nbn_mail_config();
$minFill  = (int) ($mailCfg['min_fill_seconds'] ?? 3);
$rateMax  = (int) ($mailCfg['rate_limit_max'] ?? 5);
$rateMins = (int) ($mailCfg['rate_limit_minutes'] ?? 15);
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

// Honeypot filled → silently pretend success so the bot learns nothing.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    nbn_log("Spam blocked (honeypot) form=$formType ip=$ip");
    respond(true, 'Thank you. Your message has been sent.');
}

// Signed render timestamp: too fast = bot, too old = stale page.
$ts = explode('.', (string) ($_POST['form_ts'] ?? ''), 2);
if (count($ts) !== 2 || !hash_equals(hash_hmac('sha256', $ts[0], $_SESSION['csrf_token']), $ts[1])) {
    respond(false, 'Your session has expired. Please refresh the page and try again.', [], 419);
}
$elapsed = time() - (int) $ts[0];
if ($elapsed < $minFill) {
    nbn_log("Spam blocked (too fast: {$elapsed}s) form=$formType ip=$ip");
    respond(false, 'That was quick! Please take a moment to check your details, then submit again.', [], 429);
}
if ($elapsed > 60 * 60 * 12) {
    respond(false, 'This page has been open for a while. Please refresh and try again.', [], 419);
}

// Rate limiting (session + per-IP file store).
$now = time();
$window = $rateMins * 60;
$_SESSION['submits'] = array_values(array_filter($_SESSION['submits'] ?? [], fn($t) => $t > $now - $window));
$rateFile = NBN_ROOT . '/storage/ratelimit/' . hash('sha256', $ip) . '.json';
$ipHits = [];
if (is_file($rateFile)) {
    $ipHits = array_values(array_filter((array) json_decode((string) @file_get_contents($rateFile), true), fn($t) => is_int($t) && $t > $now - $window));
}
if (count($_SESSION['submits']) >= $rateMax || count($ipHits) >= $rateMax) {
    respond(false, "You've sent several messages in a short time. Please wait a few minutes and try again.", [], 429);
}

/* ---------------------------------------------------------------------------
   3. Validation
   --------------------------------------------------------------------------- */
/** Trimmed, single-line string (strips control characters / header injection). */
function clean_line(string $key, int $max = 200): string
{
    $v = (string) ($_POST[$key] ?? '');
    $v = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v) ?? '';
    return mb_substr(trim(preg_replace('/\s+/u', ' ', $v) ?? ''), 0, $max);
}
/** Trimmed multi-line text. */
function clean_text(string $key, int $max = 3000): string
{
    $v = str_replace(["\r\n", "\r"], "\n", (string) ($_POST[$key] ?? ''));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $v) ?? '';
    return trim(mb_substr($v, 0, $max + 1));
}
function link_count(string $s): int
{
    return preg_match_all('~(https?://|www\.)~i', $s);
}

$errors = [];
$name  = clean_line('name', 100);
$email = clean_line('email', 160);

if (mb_strlen($name) < 2) {
    $errors['name'] = 'Please enter your name.';
}
if ($email === '') {
    $errors['email'] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
}

$rows = [];
$subject = '';
$heading = '';
$freeText = '';
$genreIndex = array_column($DATA['genres'], null, 'id');
$trackIndex = array_column($DATA['tracks'], null, 'id');

switch ($formType) {
    /* ---------------- Song request ---------------- */
    case 'request':
        $genre = clean_line('genre', 40);
        $sub   = clean_line('subgenre', 60);
        $notes = clean_text('notes', 2000);
        if ($genre !== '' && !isset($genreIndex[$genre])) {
            $genre = '';
        }
        if ($sub !== '' && ($genre === '' || !in_array($sub, $genreIndex[$genre]['subgenres'], true))) {
            $sub = '';
        }
        $trackIds = array_slice(array_unique(array_filter((array) ($_POST['tracks'] ?? []), 'is_string')), 0, 60);
        $tracks = [];
        foreach ($trackIds as $id) {
            if (isset($trackIndex[$id])) {
                $t = $trackIndex[$id];
                $tracks[] = $t['title'] . ' — ' . $t['artist'] . ' (' . $genreIndex[$t['genre']]['name'] . ' / ' . $t['subgenre'] . ')';
            }
        }
        $custom = [];
        foreach (array_slice((array) ($_POST['custom'] ?? []), 0, 25) as $c) {
            if (!is_string($c)) { continue; }
            $c = mb_substr(trim(preg_replace('/\s+/u', ' ', preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $c) ?? '') ?? ''), 0, 120);
            if ($c !== '') { $custom[] = $c; }
        }
        if (!$tracks && !$custom) {
            $errors['tracks'] = 'Select at least one track or add a custom song request.';
        }
        if (mb_strlen($notes) > 2000) {
            $errors['notes'] = 'Please keep comments under 2,000 characters.';
        }
        $freeText = $notes . ' ' . implode(' ', $custom);
        $subject = 'New song request from ' . $name;
        $heading = 'New song request';
        $rows = [
            ['Name', $name],
            ['Email', $email],
            ['Genre', $genre !== '' ? $genreIndex[$genre]['name'] : 'Any'],
            ['Sub-genre', $sub !== '' ? $sub : 'Any'],
            ['Tracks from library (' . count($tracks) . ')', implode("\n", $tracks), true],
            ['Additional song requests (' . count($custom) . ')', implode("\n", $custom), true],
            ['Comments / special instructions', $notes, true],
        ];
        $summary = [
            ['Tracks from library', (string) count($tracks)],
            ['Custom requests', (string) count($custom)],
            ['Genre focus', $sub ?: ($genre !== '' ? $genreIndex[$genre]['name'] : 'Any')],
        ];
        break;

    /* ---------------- Booking enquiry ---------------- */
    case 'booking':
        $phone    = clean_line('phone', 30);
        $type     = clean_line('event_type', 60);
        $date     = clean_line('event_date', 10);
        $location = clean_line('location', 160);
        $details  = clean_text('details', 3000);
        if ($phone !== '' && !preg_match('/^[+()\d\s.\-]{6,20}$/', $phone)) {
            $errors['phone'] = 'Please enter a valid phone number, or leave it blank.';
        }
        if (!in_array($type, event_types(), true)) {
            $errors['event_type'] = 'Please choose an event type.';
        }
        $d = DateTime::createFromFormat('!Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $errors['event_date'] = 'Please choose a preferred date.';
        } elseif ($d < (new DateTime('today'))->modify('-1 day')) { // 1-day tolerance for time zones
            $errors['event_date'] = 'Please choose a date from today onwards.';
        }
        if (mb_strlen($location) < 2) {
            $errors['location'] = 'Please enter the event location.';
        }
        if (mb_strlen($details) > 3000) {
            $errors['details'] = 'Please keep details under 3,000 characters.';
        }
        $freeText = $details . ' ' . $location;
        $niceDate = $d ? $d->format('l j F Y') : $date;
        $subject = 'New booking enquiry: ' . $type . ' — ' . $name;
        $heading = 'New booking enquiry';
        $rows = [
            ['Name', $name],
            ['Email', $email],
            ['Phone', $phone],
            ['Event type', $type],
            ['Preferred date', $niceDate],
            ['Event location', $location],
            ['Additional details', $details, true],
        ];
        $summary = [
            ['Event type', $type],
            ['Preferred date', $d ? $d->format('j M Y') : $date],
            ['Location', $location],
        ];
        break;

    /* ---------------- General contact ---------------- */
    case 'contact':
    default:
        $topic   = clean_line('subject', 120);
        $message = clean_text('message', 3000);
        if (mb_strlen($message) < 10) {
            $errors['message'] = 'Please enter a message (at least 10 characters).';
        } elseif (mb_strlen($message) > 3000) {
            $errors['message'] = 'Please keep your message under 3,000 characters.';
        }
        $freeText = $message . ' ' . $topic;
        $subject = 'New message' . ($topic !== '' ? ': ' . $topic : '') . ' — ' . $name;
        $heading = 'New contact message';
        $rows = [
            ['Name', $name],
            ['Email', $email],
            ['Subject', $topic],
            ['Message', $message, true],
        ];
        $summary = [['Subject', $topic !== '' ? $topic : 'General enquiry']];
        break;
}

if (!isset($errors['message']) && link_count($freeText) > 3) {
    $errors[$formType === 'contact' ? 'message' : ($formType === 'booking' ? 'details' : 'notes')] = 'Please remove some links from your message.';
}

if ($errors) {
    respond(false, 'Please check the highlighted fields.', $errors, 422);
}

/* ---------------------------------------------------------------------------
   4. Send
   --------------------------------------------------------------------------- */
if ($mailCfg === null) {
    nbn_log("Mail not configured: $cfgError");
    respond(false, 'Sorry, your message could not be sent right now. Please email ' . $SITE['email'] . ' directly.', [], 503);
}

$prefix = trim((string) ($mailCfg['subject_prefix'] ?? '[NBN Website]'));
$meta = [
    ['Submitted', date('D j M Y, g:i a T')],
    ['Page', $return],
];
$intro = 'A new submission was received through the website. Reply to this email to respond to ' . $name . ' directly.';
$html = nbn_email_html($heading, $intro, array_merge($rows, $meta));
$text = nbn_email_text($heading, $intro, array_merge($rows, $meta));

[$sent, $err] = nbn_send_mail($mailCfg, trim($prefix . ' ' . $subject), $html, $text, $email, $name);
if (!$sent) {
    nbn_log("SEND FAILED form=$formType ip=$ip :: $err");
    respond(false, 'Sorry, your message could not be sent right now. Please try again shortly or email ' . $SITE['email'] . ' directly.', [], 502);
}

// Record for rate limiting.
$_SESSION['submits'][] = $now;
$ipHits[] = $now;
if (is_dir(dirname($rateFile)) && is_writable(dirname($rateFile))) {
    @file_put_contents($rateFile, json_encode($ipHits), LOCK_EX);
}
nbn_log("Sent form=$formType from=" . $email);

// Optional confirmation to the visitor.
if (!empty($mailCfg['send_confirmation'])) {
    $cHeading = 'Thanks, ' . strtok($name, ' ') . '!';
    $cIntro = "We've received your " . ($formType === 'request' ? 'song request' : ($formType === 'booking' ? 'booking enquiry' : 'message')) . " and will be in touch soon. Here's a copy for your records.";
    [$cOk, $cErr] = nbn_send_mail(
        $mailCfg,
        'We received your ' . ($formType === 'request' ? 'song request' : ($formType === 'booking' ? 'enquiry' : 'message')) . ' — NBN – Nate By Nature',
        nbn_email_html($cHeading, $cIntro, $rows, 'NBN – Nate By Nature · ' . $SITE['email']),
        nbn_email_text($cHeading, $cIntro, $rows),
        (string) $SITE['email'], 'NBN – Nate By Nature', $email, $name
    );
    if (!$cOk) {
        nbn_log("Confirmation failed to=$email :: $cErr");
    }
}

// Rotate the CSRF token after a successful send.
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$messages = [
    'request' => 'Your song request has been sent to Nate. Thanks for helping shape the soundtrack!',
    'booking' => "Your enquiry has been sent. Nate will be in touch about your event soon.",
    'contact' => "Your message has been sent. You'll hear back soon.",
];
respond(true, $messages[$formType], [], 200, [
    'summary'   => $summary,
    'csrfToken' => $_SESSION['csrf_token'],
    'formTs'    => form_time_token(),
]);
