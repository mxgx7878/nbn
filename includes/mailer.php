<?php
/**
 * NBN – Nate By Nature · Mail helpers (PHPMailer + SMTP authentication)
 */
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require_once NBN_ROOT . '/vendor/autoload.php';

/** Load and sanity-check the private mail config. Returns [config|null, error|null]. */
function nbn_mail_config(): array
{
    $path = nbn_mail_config_path();
    if ($path === null) {
        return [null, 'Mail config file not found (expected config/mail.php or ../nbn-config/mail.php).'];
    }
    $cfg = require $path;
    if (!is_array($cfg)) {
        return [null, 'Mail config did not return an array.'];
    }
    foreach (['host', 'port', 'username', 'password', 'from_email', 'to_email'] as $k) {
        if (empty($cfg[$k])) {
            return [null, "Mail config is missing '$k'."];
        }
    }
    if (stripos((string) $cfg['password'], 'YOUR_') === 0) {
        return [null, 'SMTP password is still the placeholder value — edit config/mail.php.'];
    }
    return [$cfg, null];
}

/** Append a line to storage/logs/mail.log (silently skipped if not writable). */
function nbn_log(string $message): void
{
    $dir = NBN_ROOT . '/storage/logs';
    if (!is_dir($dir) || !is_writable($dir)) {
        return;
    }
    $line = '[' . date('Y-m-d H:i:s') . '] ' . preg_replace('/\s+/', ' ', $message) . PHP_EOL;
    @file_put_contents($dir . '/mail.log', $line, FILE_APPEND | LOCK_EX);
}

/**
 * Send an email through SMTP.
 * @return array{0: bool, 1: string} [success, error message for the log]
 */
function nbn_send_mail(array $cfg, string $subject, string $html, string $text, ?string $replyEmail = null, ?string $replyName = null, ?string $toEmail = null, ?string $toName = null): array
{
    $mail = new PHPMailer(true);
    $debug = '';
    try {
        $mail->isSMTP();
        $mail->Host       = (string) $cfg['host'];
        $mail->Port       = (int) $cfg['port'];
        $mail->SMTPAuth   = (bool) ($cfg['auth'] ?? true);
        $mail->Username   = (string) $cfg['username'];
        $mail->Password   = (string) $cfg['password'];
        $enc = strtolower((string) ($cfg['encryption'] ?? 'tls'));
        if ($enc === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($enc === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        }
        $mail->Timeout  = (int) ($cfg['timeout'] ?? 20);
        $mail->CharSet  = PHPMailer::CHARSET_UTF8;
        $mail->Encoding = PHPMailer::ENCODING_BASE64;
        if (!empty($cfg['debug_log'])) {
            $mail->SMTPDebug   = 2;
            $mail->Debugoutput = static function ($str) use (&$debug) {
                // Never log the AUTH exchange.
                if (stripos($str, 'AUTH') === false && strlen($debug) < 4000) {
                    $debug .= trim($str) . ' | ';
                }
            };
        }

        $mail->setFrom((string) $cfg['from_email'], (string) ($cfg['from_name'] ?? 'Website'));
        $mail->addAddress($toEmail ?? (string) $cfg['to_email'], $toName ?? (string) ($cfg['to_name'] ?? ''));
        if ($toEmail === null) {
            foreach ((array) ($cfg['cc'] ?? []) as $cc)   { if (filter_var($cc, FILTER_VALIDATE_EMAIL)) { $mail->addCC($cc); } }
            foreach ((array) ($cfg['bcc'] ?? []) as $bcc) { if (filter_var($bcc, FILTER_VALIDATE_EMAIL)) { $mail->addBCC($bcc); } }
        }
        if ($replyEmail && filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($replyEmail, (string) $replyName);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = $text;
        $mail->send();
        return [true, ''];
    } catch (MailException $ex) {
        return [false, 'PHPMailer: ' . $mail->ErrorInfo . ($debug ? ' || SMTP: ' . $debug : '')];
    } catch (\Throwable $ex) {
        return [false, 'Error: ' . $ex->getMessage()];
    }
}

/** Branded HTML email body. $rows = [[label, value, isMultiline?], ...] */
function nbn_email_html(string $heading, string $intro, array $rows, string $footer = ''): string
{
    $rowsHtml = '';
    foreach ($rows as $r) {
        [$label, $value] = $r;
        $multi = $r[2] ?? false;
        $val = $value === '' ? '<span style="color:#8a8a8a">—</span>' : ($multi ? nl2br(e($value)) : e($value));
        $rowsHtml .= '<tr>'
            . '<td style="padding:12px 16px;border-bottom:1px solid #eeeeee;width:34%;vertical-align:top;font:600 12px/1.5 Arial,Helvetica,sans-serif;letter-spacing:.06em;text-transform:uppercase;color:#6b6b6b">' . e($label) . '</td>'
            . '<td style="padding:12px 16px;border-bottom:1px solid #eeeeee;vertical-align:top;font:15px/1.55 Arial,Helvetica,sans-serif;color:#111111">' . $val . '</td>'
            . '</tr>';
    }
    return '<!DOCTYPE html><html><body style="margin:0;padding:0;background:#f2f2f2">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f2f2;padding:24px 12px"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:14px;overflow:hidden">'
        . '<tr><td style="background:#050505;padding:26px 28px;border-bottom:4px solid #39FF14">'
        . '<div style="font:800 26px/1 Arial,Helvetica,sans-serif;letter-spacing:.04em;color:#ffffff">N<span style="color:#55FB0C">B</span>N</div>'
        . '<div style="margin-top:6px;font:600 11px/1 Arial,Helvetica,sans-serif;letter-spacing:.3em;color:#a1a1a1">NATE BY NATURE</div></td></tr>'
        . '<tr><td style="padding:28px 28px 8px"><h1 style="margin:0;font:700 22px/1.3 Arial,Helvetica,sans-serif;color:#111111">' . e($heading) . '</h1>'
        . '<p style="margin:10px 0 0;font:15px/1.6 Arial,Helvetica,sans-serif;color:#444444">' . e($intro) . '</p></td></tr>'
        . '<tr><td style="padding:16px 12px 8px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse">' . $rowsHtml . '</table></td></tr>'
        . '<tr><td style="padding:16px 28px 28px;font:12px/1.6 Arial,Helvetica,sans-serif;color:#8a8a8a">' . ($footer !== '' ? e($footer) : 'Sent from the NBN – Nate By Nature website contact system.') . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}

/** Plain-text alternative body. */
function nbn_email_text(string $heading, string $intro, array $rows): string
{
    $out = strtoupper($heading) . "\n" . str_repeat('=', 40) . "\n" . $intro . "\n\n";
    foreach ($rows as $r) {
        $out .= $r[0] . ":\n  " . ($r[1] === '' ? '-' : str_replace("\n", "\n  ", $r[1])) . "\n\n";
    }
    return $out . "--\nNBN – Nate By Nature website";
}
