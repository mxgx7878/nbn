<?php
/** General contact form. */
$flash = flash_get('contact');
?>
<form id="contact-form" class="panel js-ajax-form" action="handlers/submit.php" method="post" novalidate data-form="contact">
  <?= form_guard_fields('contact', 'contact.php') ?>
  <div class="panel__head">
    <div>
      <p class="text-xs uppercase tracking-[0.25em] text-mute">General message</p>
      <h2 class="mt-1 font-display text-2xl font-semibold">Send a message</h2>
    </div>
    <span class="demo-pill"><?= icon('shield-check', 'h-3.5 w-3.5') ?>Secure form</span>
  </div>
  <?php require __DIR__ . '/form-alert.php'; ?>
  <div class="grid gap-5 sm:grid-cols-2">
    <div class="field<?= field_error($flash, 'name') ? ' has-error' : '' ?>">
      <label for="ct-name">Your Name <span class="req">*</span></label>
      <input id="ct-name" name="name" type="text" autocomplete="name" required maxlength="100" placeholder="Your name" value="<?= old($flash, 'name') ?>" />
      <p class="field__error" data-error-for="name" id="ct-name-error"><?= field_error($flash, 'name') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'email') ? ' has-error' : '' ?>">
      <label for="ct-email">Email Address <span class="req">*</span></label>
      <input id="ct-email" name="email" type="email" autocomplete="email" required maxlength="160" placeholder="you@example.com" value="<?= old($flash, 'email') ?>" />
      <p class="field__error" data-error-for="email" id="ct-email-error"><?= field_error($flash, 'email') ?></p>
    </div>
  </div>
  <div class="field mt-5">
    <label for="ct-subject">Subject</label>
    <input id="ct-subject" name="subject" type="text" maxlength="120" placeholder="What's it about?" value="<?= old($flash, 'subject') ?>" />
  </div>
  <div class="field mt-5<?= field_error($flash, 'message') ? ' has-error' : '' ?>">
    <label for="ct-message">Message <span class="req">*</span></label>
    <textarea id="ct-message" name="message" rows="6" required maxlength="3000" placeholder="Write your message…"><?= old($flash, 'message') ?></textarea>
    <p class="field__error" data-error-for="message" id="ct-message-error"><?= field_error($flash, 'message') ?></p>
  </div>
  <div class="mt-8 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-xs leading-relaxed text-mute sm:max-w-xs">Your details are only used to reply to your message. <a href="privacy.php" class="underline underline-offset-2 hover:text-white">Privacy</a></p>
    <button type="submit" class="btn btn-neon btn-lg justify-center" data-submit>
      <span data-label>Send Message</span><?= icon('send', 'h-5 w-5') ?>
    </button>
  </div>
</form>
