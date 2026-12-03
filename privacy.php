<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'privacy', 'nav' => '', 'file' => 'privacy.php',
    'title' => 'Privacy',
    'description' => 'How NBN – Nate By Nature handles the information you send through this website.',
];
require __DIR__ . '/includes/header.php';
$hero = ['crumb' => 'Privacy', 'eyebrow' => 'Your Information', 'title' => 'Privacy <span class="text-outline">notice.</span>', 'text' => 'A plain-English summary of how information sent through this website is handled.', 'image' => 'assets/images/gallery-09.webp'];
require __DIR__ . '/partials/page-hero.php';
?>
    <section class="section" aria-label="Privacy notice">
      <div class="container-x">
        <div class="prose-nbn prose-nbn--doc mx-auto max-w-3xl">
          <h2>What we collect</h2>
          <p>When you use the song request, booking enquiry or contact forms, we collect the details you choose to provide, such as your name, email address, phone number (optional), event details, song selections and message.</p>
          <h2>How it is used</h2>
          <p>Your details are used only to respond to your request or enquiry and to plan your event. Form submissions are delivered by email; this website does not store them in a database.</p>
          <h2>Sharing</h2>
          <p>We do not sell or share your personal information with third parties for marketing. Information is only shared where needed to respond to you or where required by law.</p>
          <h2>Cookies</h2>
          <p>This website uses a single essential session cookie to keep forms secure (preventing spam and forged submissions). Your track selection is saved in your own browser so it carries between pages. No advertising or tracking cookies are used.</p>
          <h2>Your choices</h2>
          <p>To ask about, update or delete information you have sent, email <a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a>.</p>
          <p class="text-sm text-mute">Last updated: <?= e(date('F Y')) ?></p>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
