<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'contact', 'nav' => 'contact', 'file' => 'contact.php',
    'title' => 'Contact & Bookings',
    'description' => 'Book Nate By Nature or get in touch. Send a booking enquiry with your event date and location, or a general message.',
];
require __DIR__ . '/includes/header.php';
$tab = (($_GET['tab'] ?? '') === 'message' || !empty($_SESSION['flash']['contact'])) ? 'message' : 'booking';
$hero = [
    'crumb'   => 'Contact',
    'eyebrow' => 'Get in Touch',
    'title'   => 'Let\'s make it <span class="text-neon">happen.</span>',
    'text'    => 'Have an event in mind or want to find out more about Nate By Nature? Get in touch and let\'s talk music.',
    'image'   => 'assets/images/cta-banner.webp',
];
require __DIR__ . '/partials/page-hero.php';
$phone = contact_value('phone');
$area  = contact_value('service_area');
?>
    <section class="section relative" aria-label="Contact options">
      <div class="container-x grid gap-14 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-5">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>Contact Details</p>
          <h2 class="mt-5 font-display text-3xl font-bold uppercase tracking-tight sm:text-4xl reveal">Talk to Nate</h2>
          <p class="mt-4 text-white/70 reveal">Use the forms to send an enquiry, or reach out directly. Every message goes straight to Nate.</p>
          <ul class="contact-list mt-8 reveal">
            <li>
              <span class="contact-list__icon"><?= icon('mail', 'h-5 w-5') ?></span>
              <span class="min-w-0"><span class="contact-list__lbl">Email</span><a class="contact-list__val hover:text-neon break-all" href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></span>
            </li>
            <li>
              <span class="contact-list__icon"><?= icon('phone', 'h-5 w-5') ?></span>
              <span><span class="contact-list__lbl">Phone</span><?php if ($phone !== ''): ?><a class="contact-list__val hover:text-neon" href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a><?php else: ?><span class="contact-list__val is-placeholder">To be confirmed</span><?php endif; ?></span>
            </li>
            <li>
              <span class="contact-list__icon"><?= icon('map-pin', 'h-5 w-5') ?></span>
              <span><span class="contact-list__lbl">Service area</span><span class="contact-list__val<?= $area === '' ? ' is-placeholder' : '' ?>"><?= $area !== '' ? e($area) : 'To be confirmed' ?></span></span>
            </li>
          </ul>
          <div class="info-card mt-6 reveal">
            <?= icon('list-music', 'h-5 w-5 shrink-0 text-neon') ?>
            <p>Looking to send song requests? Use the <a href="request.php" class="text-neon hover:underline underline-offset-4">song request page</a> to pick tracks from the library.</p>
          </div>
          <div class="info-card mt-3 reveal">
            <?= icon('circle-help', 'h-5 w-5 shrink-0 text-neon') ?>
            <p>Have a quick question? The <a href="services.php#faq" class="text-neon hover:underline underline-offset-4">FAQs</a> might already have the answer.</p>
          </div>
        </div>

        <div class="lg:col-span-7">
          <div class="tabs reveal" role="tablist" aria-label="Choose a form">
            <button type="button" class="tabs__btn<?= $tab === 'booking' ? ' is-active' : '' ?>" role="tab" id="tab-booking" aria-controls="panel-booking" aria-selected="<?= $tab === 'booking' ? 'true' : 'false' ?>" data-tab="booking"><?= icon('calendar-check', 'h-4 w-4') ?>Booking enquiry</button>
            <button type="button" class="tabs__btn<?= $tab === 'message' ? ' is-active' : '' ?>" role="tab" id="tab-message" aria-controls="panel-message" aria-selected="<?= $tab === 'message' ? 'true' : 'false' ?>" data-tab="message"><?= icon('message-square', 'h-4 w-4') ?>General message</button>
          </div>
          <div id="panel-booking" class="tabs__panel mt-5" role="tabpanel" aria-labelledby="tab-booking"<?= $tab === 'booking' ? '' : ' hidden' ?>>
            <?php require __DIR__ . '/partials/booking-form.php'; ?>
          </div>
          <div id="panel-message" class="tabs__panel mt-5" role="tabpanel" aria-labelledby="tab-message"<?= $tab === 'message' ? '' : ' hidden' ?>>
            <?php require __DIR__ . '/partials/contact-form.php'; ?>
          </div>
        </div>
      </div>
    </section>
<?php
require __DIR__ . '/partials/brand-band.php';
require __DIR__ . '/includes/footer.php';
