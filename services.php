<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'services', 'nav' => 'services', 'file' => 'services.php',
    'title' => 'Services',
    'description' => 'DJ entertainment, private events, parties and celebrations, custom music selection, personalised song requests and music experiences with Nate By Nature.',
];
require __DIR__ . '/includes/header.php';
$hero = [
    'crumb'   => 'Services',
    'eyebrow' => 'The Experience',
    'title'   => 'More than <span class="text-neon">just music.</span>',
    'text'    => 'From setting the atmosphere to keeping the energy flowing, discover the possibilities with Nate By Nature.',
    'image'   => 'assets/images/service-parties.webp',
    'actions' => '<a href="#service-list" class="btn btn-neon btn-lg justify-center"><span>Explore Services</span>' . icon('arrow-down', 'h-5 w-5') . '</a>'
               . '<a href="contact.php#booking-form" class="btn btn-ghost btn-lg justify-center"><span>Book Nate</span>' . icon('arrow-up-right', 'h-5 w-5') . '</a>',
];
require __DIR__ . '/partials/page-hero.php';
?>
    <section id="service-list" class="section" aria-labelledby="list-title">
      <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
          <div class="lg:col-span-7">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>What's on Offer</p>
            <h2 id="list-title" class="section-title mt-5 reveal">Built around <span class="text-outline">your vibe.</span></h2>
          </div>
          <p class="text-lg text-white/70 lg:col-span-5 reveal">Every event is different. Choose the experience that fits, or combine them. Tap Enquire and the booking form will be ready for you.</p>
        </div>
        <div class="mt-14 space-y-5">
<?php foreach ($DATA['services'] as $i => $s): ?>
          <article id="<?= e($s['id']) ?>" class="svc-row reveal">
            <div class="svc-row__media"><img src="<?= e($s['image']) ?>" alt="<?= e($s['alt']) ?>" loading="lazy" width="900" height="600" /></div>
            <div class="svc-row__body">
              <div class="flex items-center gap-4">
                <span class="service__icon service__icon--inline" aria-hidden="true"><?= icon($s['icon']) ?></span>
                <span class="svc-row__num"><?= two($i + 1) ?></span>
              </div>
              <h3 class="svc-row__title"><?= e($s['name']) ?></h3>
              <p class="mt-3 text-white/75 leading-relaxed"><?= e($s['detail']) ?></p>
              <p class="mt-6 text-xs uppercase tracking-[0.22em] text-mute">Ideal for</p>
              <ul class="ideal mt-3">
<?php foreach ($s['ideal'] as $idl): ?>
                <li><?= e($idl) ?></li>
<?php endforeach; ?>
              </ul>
            </div>
            <div class="svc-row__cta">
              <a href="contact.php?service=<?= rawurlencode($s['event_type']) ?>#booking-form" class="btn btn-neon w-full justify-center"><span>Enquire</span><?= icon('arrow-right', 'h-4 w-4') ?></a>
            </div>
          </article>
<?php endforeach; ?>
        </div>
        <p class="mt-8 flex items-center gap-2 text-xs text-mute reveal"><?= icon('info', 'h-3.5 w-3.5 shrink-0') ?>Pricing and availability are confirmed individually for each enquiry.</p>
      </div>
    </section>

    <section class="section bg-ink-2 relative overflow-hidden" aria-labelledby="process-title">
      <div class="section-glow" aria-hidden="true"></div>
      <div class="container-x relative">
        <div class="mx-auto max-w-3xl text-center">
          <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span>How It Works</p>
          <h2 id="process-title" class="section-title mt-5 reveal">From enquiry to <span class="text-neon">encore.</span></h2>
        </div>
        <ol class="process mt-14">
<?php foreach ($DATA['process'] as $i => $p): ?>
          <li class="process__step reveal" style="--d:<?= $i * 0.08 ?>s">
            <span class="process__icon"><?= icon($p['icon']) ?></span>
            <span class="process__num"><?= two($i + 1) ?></span>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['text']) ?></p>
          </li>
<?php endforeach; ?>
        </ol>
      </div>
    </section>

    <section id="faq" class="section" aria-labelledby="faq-title">
      <div class="container-x grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>FAQs</p>
          <h2 id="faq-title" class="section-title section-title--sm mt-5 reveal">Good <span class="text-outline">questions.</span></h2>
          <p class="mt-6 text-white/70 reveal">Can't find what you're looking for? <a href="contact.php?tab=message#contact-form" class="text-neon hover:underline underline-offset-4">Send a message</a>.</p>
        </div>
        <div class="lg:col-span-8">
          <div class="faq">
<?php foreach ($DATA['faqs'] as $i => $f): ?>
            <details class="faq__item reveal"<?= $i === 0 ? ' open' : '' ?>>
              <summary><span><?= e($f['q']) ?></span><span class="faq__icon" aria-hidden="true"><?= icon('plus') ?></span></summary>
              <div class="faq__a"><p><?= e($f['a']) ?></p></div>
            </details>
<?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
<?php
require __DIR__ . '/partials/cta.php';
require __DIR__ . '/includes/footer.php';
