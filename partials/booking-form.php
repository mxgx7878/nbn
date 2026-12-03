<?php
/** Booking enquiry form. */
$flash = flash_get('booking');
$preType = $flash['old']['event_type'] ?? (string) ($_GET['service'] ?? '');
?>
<form id="booking-form" class="panel js-ajax-form" action="handlers/submit.php" method="post" novalidate data-form="booking">
  <?= form_guard_fields('booking', 'contact.php') ?>
  <div class="panel__head">
    <div>
      <p class="text-xs uppercase tracking-[0.25em] text-mute">Booking enquiry</p>
      <h2 class="mt-1 font-display text-2xl font-semibold">Tell us about your event</h2>
    </div>
    <span class="demo-pill"><?= icon('shield-check', 'h-3.5 w-3.5') ?>Secure form</span>
  </div>
  <?php require __DIR__ . '/form-alert.php'; ?>
  <div class="grid gap-5 sm:grid-cols-2">
    <div class="field<?= field_error($flash, 'name') ? ' has-error' : '' ?>">
      <label for="bk-name">Full Name <span class="req">*</span></label>
      <input id="bk-name" name="name" type="text" autocomplete="name" required maxlength="100" placeholder="Your full name" value="<?= old($flash, 'name') ?>" />
      <p class="field__error" data-error-for="name" id="bk-name-error"><?= field_error($flash, 'name') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'email') ? ' has-error' : '' ?>">
      <label for="bk-email">Email Address <span class="req">*</span></label>
      <input id="bk-email" name="email" type="email" autocomplete="email" required maxlength="160" placeholder="you@example.com" value="<?= old($flash, 'email') ?>" />
      <p class="field__error" data-error-for="email" id="bk-email-error"><?= field_error($flash, 'email') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'phone') ? ' has-error' : '' ?>">
      <label for="bk-phone">Phone Number <span class="text-mute font-normal normal-case tracking-normal">(optional)</span></label>
      <input id="bk-phone" name="phone" type="tel" autocomplete="tel" maxlength="30" placeholder="Best number to reach you" value="<?= old($flash, 'phone') ?>" />
      <p class="field__error" data-error-for="phone" id="bk-phone-error"><?= field_error($flash, 'phone') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'event_type') ? ' has-error' : '' ?>">
      <label for="bk-type">Event Type <span class="req">*</span></label>
      <div class="select-wrap">
        <select id="bk-type" name="event_type" required>
          <option value="">Select event type</option>
<?php foreach (event_types() as $t): ?>
          <option value="<?= e($t) ?>"<?= $preType === $t ? ' selected' : '' ?>><?= e($t) ?></option>
<?php endforeach; ?>
        </select>
        <?= icon('chevron-down', 'select-wrap__icon') ?>
      </div>
      <p class="field__error" data-error-for="event_type" id="bk-type-error"><?= field_error($flash, 'event_type') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'event_date') ? ' has-error' : '' ?>">
      <label for="bk-date">Preferred Event Date <span class="req">*</span></label>
      <input id="bk-date" name="event_date" type="date" required min="<?= e(date('Y-m-d')) ?>" value="<?= old($flash, 'event_date') ?>" />
      <p class="field__error" data-error-for="event_date" id="bk-date-error"><?= field_error($flash, 'event_date') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'location') ? ' has-error' : '' ?>">
      <label for="bk-location">Event Location <span class="req">*</span></label>
      <input id="bk-location" name="location" type="text" autocomplete="address-level2" required maxlength="160" placeholder="Venue, suburb or city" value="<?= old($flash, 'location') ?>" />
      <p class="field__error" data-error-for="location" id="bk-location-error"><?= field_error($flash, 'location') ?></p>
    </div>
  </div>
  <div class="field mt-5<?= field_error($flash, 'details') ? ' has-error' : '' ?>">
    <label for="bk-details">Additional Details</label>
    <textarea id="bk-details" name="details" rows="4" maxlength="3000" placeholder="Guest numbers, timings, music style, anything that helps."><?= old($flash, 'details') ?></textarea>
    <p class="field__error" data-error-for="details" id="bk-details-error"><?= field_error($flash, 'details') ?></p>
  </div>
  <div class="mt-8 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-xs leading-relaxed text-mute sm:max-w-xs">Sending an enquiry doesn't confirm a booking. Nate will reply to confirm availability. <a href="privacy.php" class="underline underline-offset-2 hover:text-white">Privacy</a></p>
    <button type="submit" class="btn btn-neon btn-lg justify-center" data-submit>
      <span data-label>Send an Enquiry</span><?= icon('arrow-right', 'h-5 w-5') ?>
    </button>
  </div>
</form>
