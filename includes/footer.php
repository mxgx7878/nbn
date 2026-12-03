<?php
/**
 * Shared social strip + footer + global UI (selection bar, toasts, modal, lightbox) + scripts.
 */
$socials = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'soundcloud' => 'SoundCloud'];
?>
  </main>

<?php if (empty($page['hide_social'])): ?>
  <section class="social" aria-labelledby="social-title">
    <div class="container-x flex flex-col items-center justify-between gap-8 py-16 md:flex-row md:py-20">
      <div class="text-center md:text-left">
        <p class="eyebrow justify-center md:justify-start reveal"><span class="eyebrow-dot"></span>Follow the sound</p>
        <h2 id="social-title" class="mt-4 font-display text-4xl font-bold uppercase tracking-tight sm:text-5xl reveal">Stay connected.</h2>
      </div>
      <ul class="flex flex-wrap justify-center gap-3 reveal">
<?php foreach ($socials as $key => $label): $url = social_url($key); ?>
        <li><a class="social-btn" data-social="<?= e($key) ?>" href="<?= e($url) ?>"<?= $url !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="NBN on <?= e($label) ?><?= $url === '#' ? ' (link coming soon)' : '' ?>"><?= brand_icon($key) ?><span><?= e($label) ?></span></a></li>
<?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endif; ?>

  <footer class="footer">
    <div class="footer__rule" aria-hidden="true"></div>
    <img src="assets/images/nbn-brand-roots.webp" alt="" class="footer__roots" loading="lazy" width="1536" height="324" aria-hidden="true" />
    <div class="container-x relative py-16 lg:py-20">
      <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-4">
          <img src="assets/images/nbn-logo.svg" alt="NBN – Nate By Nature" class="h-16 w-auto" loading="lazy" width="190" height="64" />
          <p class="mt-6 max-w-sm text-white/60">DJ entertainment and music experiences built around energy, atmosphere and the moments that matter to you.</p>
          <a href="mailto:<?= e($SITE['email']) ?>" class="footer__mail mt-6"><?= icon('mail', 'h-4 w-4') ?><span><?= e($SITE['email']) ?></span></a>
          <p class="mt-6 font-display text-lg font-semibold uppercase tracking-wide text-neon"><?= e($SITE['tagline']) ?></p>
        </div>
        <div class="lg:col-span-2">
          <h2 class="footer__h">Explore</h2>
          <ul class="footer__list">
<?php foreach (nav_items() as $item): ?>
            <li><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
        <div class="lg:col-span-3">
          <h2 class="footer__h">Music Library</h2>
          <ul class="footer__list">
            <li><a href="music.php">Browse all genres</a></li>
<?php foreach (array_slice($DATA['genres'], 0, 6) as $g): ?>
            <li><a href="music.php?genre=<?= e($g['id']) ?>"><?= e($g['name']) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
        <div class="lg:col-span-3">
          <h2 class="footer__h">Get Involved</h2>
          <ul class="footer__list">
            <li><a href="request.php">Request a song</a></li>
            <li><a href="contact.php#booking-form">Booking enquiry</a></li>
            <li><a href="contact.php?tab=message#contact-form">Send a message</a></li>
            <li><a href="services.php#faq">FAQs</a></li>
            <li><a href="privacy.php">Privacy</a></li>
          </ul>
          <ul class="mt-8 flex flex-wrap gap-2">
<?php foreach ($socials as $key => $label): $url = social_url($key); ?>
            <li><a class="social-icon" data-social="<?= e($key) ?>" href="<?= e($url) ?>"<?= $url !== '#' ? ' target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="<?= e($label) ?><?= $url === '#' ? ' (link coming soon)' : '' ?>"><?= brand_icon($key) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="mt-16 flex flex-col gap-6 border-t border-line pt-8 text-sm text-mute sm:flex-row sm:items-center sm:justify-between">
        <p>© <?= e($SITE['copyright_year']) ?> NBN – Nate By Nature. All Rights Reserved.</p>
        <button type="button" class="back-top" data-back-top>
          <span>Back to top</span><span class="back-top__icon"><?= icon('arrow-up', 'h-4 w-4') ?></span>
        </button>
      </div>
    </div>
  </footer>

<?php if (($page['id'] ?? '') !== 'request'): ?>
  <div id="selection-bar" class="selection-bar" role="region" aria-label="Selected tracks" hidden>
    <div class="selection-bar__count"><span id="sel-count">0</span></div>
    <div class="selection-bar__body">
      <p class="selection-bar__title"><span id="sel-label">tracks selected</span></p>
      <p class="selection-bar__list" id="sel-list"></p>
    </div>
    <button type="button" class="selection-bar__clear" id="sel-clear"><?= icon('x', 'h-4 w-4') ?><span class="hidden sm:inline">Clear</span></button>
    <a href="request.php#request-form" class="btn btn-neon btn-sm" id="sel-request">
      <span class="hidden sm:inline">Request Selected Tracks</span><span class="sm:hidden">Request</span><?= icon('arrow-right', 'h-4 w-4') ?>
    </a>
  </div>
<?php endif; ?>

  <button type="button" class="fab-top" data-back-top aria-label="Back to top"><?= icon('arrow-up', 'h-5 w-5') ?></button>
  <div class="toasts" id="toasts" aria-live="polite" aria-atomic="false"></div>

  <div class="modal" id="success-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__card" tabindex="-1">
      <div class="modal__icon"><?= icon('check', 'h-7 w-7') ?></div>
      <h2 id="modal-title" class="mt-6 font-display text-3xl font-bold uppercase tracking-tight">Sent</h2>
      <p class="mt-3 text-white/70" id="modal-text"></p>
      <div class="modal__summary" id="modal-summary"></div>
      <button type="button" class="btn btn-neon mt-8 w-full justify-center" data-modal-close>Done</button>
    </div>
  </div>

<?php if (!empty($page['lightbox'])): ?>
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer" hidden>
    <button type="button" class="lightbox__btn lightbox__close" data-lb="close" aria-label="Close image viewer"><?= icon('x', 'h-6 w-6') ?></button>
    <button type="button" class="lightbox__btn lightbox__prev" data-lb="prev" aria-label="Previous image"><?= icon('chevron-left', 'h-7 w-7') ?></button>
    <figure class="lightbox__figure">
      <img id="lb-img" alt="" />
      <figcaption class="lightbox__cap"><span id="lb-cap"></span><span id="lb-count" class="text-mute"></span></figcaption>
    </figure>
    <button type="button" class="lightbox__btn lightbox__next" data-lb="next" aria-label="Next image"><?= icon('chevron-right', 'h-7 w-7') ?></button>
  </div>
<?php endif; ?>

  <script>window.NBN = <?= json_encode(js_payload(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
  <script src="<?= asset('assets/js/icons.js') ?>"></script>
  <script src="<?= asset('assets/js/main.js') ?>"></script>
</body>
</html>
