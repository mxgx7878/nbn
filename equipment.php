<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'equipment', 'nav' => 'equipment', 'file' => 'equipment.php',
    'title' => 'Equipment',
    'description' => 'Every great experience starts with the right setup. Explore the DJ controllers, mixers, speakers, headphones, lighting and accessories behind the NBN sound.',
];
require __DIR__ . '/includes/header.php';
$hero = [
    'crumb'   => 'Equipment',
    'eyebrow' => 'The Setup',
    'title'   => 'Built for <span class="text-outline">the sound.</span>',
    'text'    => 'Every great experience starts with the right setup. Explore the equipment and technology behind the music.',
    'image'   => 'assets/images/equip-lighting.webp',
];
require __DIR__ . '/partials/page-hero.php';
?>
    <section class="section bg-ink-2" aria-labelledby="overview-title">
      <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
          <div class="lg:col-span-7">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>At a Glance</p>
            <h2 id="overview-title" class="section-title mt-5 reveal">Six parts. <span class="text-neon">One sound.</span></h2>
          </div>
          <p class="text-lg text-white/70 lg:col-span-5 reveal">From the controller under Nate's hands to the lighting above the floor, every piece plays its part. Select a category to learn more.</p>
        </div>
        <div class="mt-14"><?php $bentoLinks = true; require __DIR__ . '/partials/equipment-bento.php'; ?></div>
      </div>
    </section>

    <section class="section" aria-label="Equipment details">
      <div class="container-x space-y-24 lg:space-y-32">
<?php foreach ($DATA['equipment'] as $i => $it): $flip = $i % 2 === 1; ?>
        <article id="gear-<?= e($it['id']) ?>" class="feature-row<?= $flip ? ' feature-row--flip' : '' ?>">
          <div class="feature-row__media reveal">
            <img src="<?= e($it['image']) ?>" alt="<?= e($it['alt']) ?>" loading="lazy" />
            <span class="feature-row__idx"><?= e($it['index']) ?></span>
          </div>
          <div class="feature-row__body">
            <span class="feature-row__icon reveal"><?= icon($it['icon']) ?></span>
            <h2 class="feature-row__title reveal"><?= e($it['name']) ?></h2>
            <p class="mt-5 text-lg leading-relaxed text-white/75 reveal"><?= e($it['detail']) ?></p>
            <ul class="check-list mt-8 reveal">
<?php foreach ($it['points'] as $pt): ?>
              <li><?= icon('check', 'h-4 w-4') ?><span><?= e($pt) ?></span></li>
<?php endforeach; ?>
            </ul>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </section>

    <section class="section bg-ink-2 relative overflow-hidden" aria-labelledby="tailored-title">
      <div class="section-glow" aria-hidden="true"></div>
      <div class="container-x relative">
        <div class="mx-auto max-w-3xl text-center">
          <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span>Made to Fit</p>
          <h2 id="tailored-title" class="section-title mt-5 reveal">A setup shaped <span class="text-neon">around your venue.</span></h2>
          <p class="mt-6 text-lg text-white/70 reveal">No two spaces sound the same. Equipment needs are discussed for every event so the setup suits the room, the crowd and the moment.</p>
        </div>
        <div class="approach mt-14">
          <article class="approach__card reveal"><span class="approach__num">01</span><?= icon('map-pin', 'approach__icon') ?><h3>The space</h3><p>Room size, layout and power are considered so the setup fits safely and looks clean.</p></article>
          <article class="approach__card reveal" style="--d:.08s"><span class="approach__num">02</span><?= icon('volume-2', 'approach__icon') ?><h3>The sound</h3><p>Levels balanced for dancing and for conversation, with clear sound across the room.</p></article>
          <article class="approach__card reveal" style="--d:.16s"><span class="approach__num">03</span><?= icon('lamp-ceiling', 'approach__icon') ?><h3>The mood</h3><p>Lighting styled to match the event, from relaxed ambience to full dance-floor energy.</p></article>
        </div>
        <p class="mt-10 flex items-center justify-center gap-2 text-center text-xs text-mute reveal"><?= icon('info', 'h-3.5 w-3.5 shrink-0') ?>Equipment categories shown are illustrative. Specific gear is confirmed for each event.</p>
      </div>
    </section>
<?php
$cta = ['eyebrow' => 'Have specific requirements?', 'title' => 'Let\'s get the <span class="text-neon">setup right.</span>', 'text' => 'Share your venue and event details, and the setup can be planned around them.'];
require __DIR__ . '/partials/cta.php';
require __DIR__ . '/includes/footer.php';
