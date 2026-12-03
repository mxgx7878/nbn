<?php
/** Full-width booking CTA. Optional $cta = ['title' (trusted HTML), 'text', 'label', 'href', 'eyebrow'] */
$cta = array_merge([
    'eyebrow' => 'Bring your vision to life',
    'title'   => 'Good music. <span class="text-outline-strong">Great energy.</span> <span class="text-neon">Unforgettable moments.</span>',
    'text'    => 'Bring your vision to life with a music experience built around your vibe.',
    'label'   => "Let's Talk Music",
    'href'    => 'contact.php#booking-form',
], $cta ?? []);
?>
<section class="cta relative isolate overflow-hidden" aria-labelledby="cta-title">
  <img src="assets/images/cta-banner.webp" alt="" class="cta__bg" loading="lazy" width="2000" height="1333" aria-hidden="true" />
  <div class="cta__overlay" aria-hidden="true"></div>
  <div class="container-x relative z-10 py-28 text-center sm:py-36 lg:py-44">
    <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span><?= e($cta['eyebrow']) ?></p>
    <h2 id="cta-title" class="cta__title mx-auto mt-6 max-w-5xl reveal"><?= $cta['title'] ?></h2>
    <p class="mx-auto mt-7 max-w-xl text-lg text-white/75 reveal"><?= e($cta['text']) ?></p>
    <a href="<?= e($cta['href']) ?>" class="btn btn-neon btn-lg mt-10 reveal"><span><?= e($cta['label']) ?></span><?= icon('arrow-right', 'h-5 w-5') ?></a>
  </div>
</section>
