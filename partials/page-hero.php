<?php
/**
 * Inner-page hero.
 * $hero = ['eyebrow', 'title' (trusted HTML), 'text', 'image', 'crumb', 'brand' => bool (show NBN tree artwork), 'actions' => trusted HTML]
 */
$hero = $hero ?? [];
?>
<section class="page-hero relative isolate overflow-hidden<?= !empty($hero['brand']) ? ' page-hero--brand' : '' ?>" aria-labelledby="page-title">
<?php if (!empty($hero['image'])): ?>
  <img src="<?= e($hero['image']) ?>" alt="" class="page-hero__bg" width="1600" height="1000" fetchpriority="high" aria-hidden="true" />
<?php endif; ?>
  <div class="page-hero__overlay" aria-hidden="true"></div>
  <div class="hero__grain" aria-hidden="true"></div>
<?php if (!empty($hero['brand'])): ?>
  <div class="page-hero__art" aria-hidden="true">
    <img src="assets/images/nbn-brand-emblem.webp" alt="" width="1000" height="948" fetchpriority="high" />
  </div>
<?php endif; ?>
  <div class="container-x relative z-10 pb-16 pt-36 sm:pb-20 lg:pb-24 lg:pt-44">
    <nav aria-label="Breadcrumb" class="crumbs hero-in" style="--d:.05s">
      <a href="index.php">Home</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($hero['crumb'] ?? '') ?></span>
    </nav>
    <div class="max-w-3xl">
      <p class="eyebrow mt-8 hero-in" style="--d:.15s"><span class="eyebrow-dot"></span><?= e($hero['eyebrow'] ?? '') ?></p>
      <h1 id="page-title" class="page-hero__title mt-5 hero-in" style="--d:.28s"><?= $hero['title'] ?? '' ?></h1>
<?php if (!empty($hero['text'])): ?>
      <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/75 hero-in" style="--d:.42s"><?= e($hero['text']) ?></p>
<?php endif; ?>
<?php if (!empty($hero['actions'])): ?>
      <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center hero-in" style="--d:.55s"><?= $hero['actions'] ?></div>
<?php endif; ?>
    </div>
  </div>
  <div class="page-hero__wave" aria-hidden="true"><div class="wave-bars wave-bars--sm" data-wave></div></div>
</section>
