<?php
/**
 * Shared <head> + site header + mobile navigation.
 * Expects $page = ['id', 'nav', 'title', 'description', 'og_image'?, 'body_class'?]
 */
$page = $page ?? [];
$pageTitle = isset($page['title']) && $page['title'] !== ''
    ? $page['title'] . ' | ' . $SITE['name']
    : $SITE['name'] . ' | DJ Entertainment & Music Experiences';
$pageDesc = $page['description'] ?? 'NBN – Nate By Nature. DJ entertainment and music experiences built around energy, atmosphere and unforgettable moments.';
$activeNav = $page['nav'] ?? '';
$canonical = base_url() . '/' . ($page['file'] ?? 'index.php');
$ogImage = base_url() . '/' . ($page['og_image'] ?? 'assets/images/og-image.jpg');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
<?php if (!empty($page['base'])): ?>
  <base href="<?= e(rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/') ?>" />
<?php endif; ?>
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>" />
  <meta name="theme-color" content="#050505" />
  <link rel="canonical" href="<?= e($canonical) ?>" />

  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="<?= e($SITE['name']) ?>" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDesc) ?>" />
  <meta property="og:url" content="<?= e($canonical) ?>" />
  <meta property="og:image" content="<?= e($ogImage) ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta name="twitter:card" content="summary_large_image" />

  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml" />
  <link rel="icon" href="assets/icons/favicon-32.png" sizes="32x32" type="image/png" />
  <link rel="apple-touch-icon" href="assets/icons/apple-touch-icon.png" />
<?php if (!empty($page['preload'])): foreach ($page['preload'] as $pre): ?>
  <link rel="preload" as="image" href="<?= e($pre['href']) ?>"<?= isset($pre['media']) ? ' media="' . e($pre['media']) . '"' : '' ?> />
<?php endforeach; endif; ?>

  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>" />
  <link rel="stylesheet" href="<?= asset('assets/css/tailwind.css') ?>" />
</head>

<body class="bg-ink text-white font-body antialiased page-<?= e($page['id'] ?? 'home') ?>">
  <a href="#main" class="skip-link">Skip to content</a>

  <header id="site-header" class="site-header fixed inset-x-0 top-0 z-50<?= ($page['id'] ?? '') === 'home' ? '' : ' is-inner' ?>">
    <div class="container-x flex h-20 items-center justify-between gap-6 lg:h-24">
      <a href="index.php" class="logo-link shrink-0" aria-label="NBN – Nate By Nature, home">
        <img src="assets/images/nbn-logo.svg" alt="NBN – Nate By Nature" class="h-10 w-auto lg:h-12" width="142" height="48" />
      </a>

      <nav class="hidden xl:block" aria-label="Primary">
        <ul class="flex items-center gap-0.5 xl:gap-1.5">
<?php foreach (nav_items() as $key => $item): ?>
          <li><a href="<?= e($item['href']) ?>" class="nav-link<?= $activeNav === $key ? ' is-active' : '' ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>

      <div class="flex items-center gap-3">
        <a href="request.php" class="btn btn-neon btn-sm hidden md:inline-flex<?= $activeNav === 'request' ? ' is-current' : '' ?>">
          <?= icon('music-2', 'h-4 w-4') ?><span>Request a Track</span>
        </a>
        <button id="menu-toggle" class="menu-toggle xl:hidden" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <div id="mobile-menu" class="mobile-menu xl:hidden" aria-hidden="true">
    <div class="mobile-menu__inner container-x">
      <p class="eyebrow mb-8">Navigate</p>
      <nav aria-label="Mobile">
        <ul class="space-y-1">
<?php $i = 0; foreach (nav_items() as $key => $item): $i++; ?>
          <li><a href="<?= e($item['href']) ?>" class="mobile-link<?= $activeNav === $key ? ' is-active' : '' ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>><span class="mobile-link__num"><?= two($i) ?></span><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
      <div class="mobile-menu__foot">
        <a href="request.php" class="btn btn-neon w-full justify-center"><?= icon('music-2', 'h-4 w-4') ?><span>Request a Track</span></a>
        <a href="mailto:<?= e($SITE['email']) ?>" class="mt-4 flex items-center justify-center gap-2 text-sm text-white/70 hover:text-neon"><?= icon('mail', 'h-4 w-4') ?><?= e($SITE['email']) ?></a>
        <p class="mt-6 text-center text-xs uppercase tracking-[0.3em] text-mute">Your Sound · Your Vibe · Your Experience</p>
      </div>
    </div>
  </div>

  <main id="main">
