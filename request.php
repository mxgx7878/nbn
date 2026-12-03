<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'request', 'nav' => 'request', 'file' => 'request.php',
    'title' => 'Request a Track',
    'description' => 'Got a track in mind? Send your song requests to Nate By Nature. Pick tracks from the library, add your own and leave notes for special moments.',
];
require __DIR__ . '/includes/header.php';
$hero = [
    'crumb'   => 'Request a Track',
    'eyebrow' => 'Make It Yours',
    'title'   => 'Your music.<br /><span class="text-neon">Your choice.</span>',
    'text'    => "Got a track in mind? Let Nate know what you'd love to hear.",
    'image'   => 'assets/images/service-song-requests.webp',
];
require __DIR__ . '/partials/page-hero.php';
?>
    <section class="section relative overflow-hidden" aria-label="Song request form">
      <div class="container-x grid gap-14 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-5">
          <?php require __DIR__ . '/partials/request-visual.php'; ?>
          <ol class="steps mt-10 reveal">
            <li><span>01</span>Pick tracks from the library or add your own</li>
            <li><span>02</span>Add any notes or special moments</li>
            <li><span>03</span>Send it straight to Nate</li>
          </ol>
          <div class="info-card mt-6 reveal">
            <?= icon('lightbulb', 'h-5 w-5 shrink-0 text-neon') ?>
            <p>Want to browse first? Open the <a href="music.php" class="text-neon hover:underline underline-offset-4">music library</a> to preview tracks by genre. Anything you add there appears here automatically.</p>
          </div>
          <div class="info-card mt-3 reveal">
            <?= icon('calendar-check', 'h-5 w-5 shrink-0 text-neon') ?>
            <p>Planning an event? Send a <a href="contact.php#booking-form" class="text-neon hover:underline underline-offset-4">booking enquiry</a> too, so Nate has all the details.</p>
          </div>
        </div>
        <div class="lg:col-span-7">
          <?php require __DIR__ . '/partials/request-form.php'; ?>
        </div>
      </div>
    </section>
<?php
$cta = ['eyebrow' => 'Planning an event?', 'title' => 'Let\'s talk <span class="text-neon">music.</span>', 'text' => 'Share your date, location and vision, and Nate will be in touch.', 'label' => 'Send a Booking Enquiry'];
require __DIR__ . '/partials/cta.php';
require __DIR__ . '/includes/footer.php';
