<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'gallery', 'nav' => 'gallery', 'file' => 'gallery.php',
    'title' => 'Gallery',
    'description' => 'The NBN atmosphere: performances, equipment and the lights and energy behind the music of Nate By Nature.',
    'lightbox' => true,
];
require __DIR__ . '/includes/header.php';
$hero = [
    'crumb'   => 'Gallery',
    'eyebrow' => 'The NBN Atmosphere',
    'title'   => 'Let the music <span class="text-outline">speak.</span>',
    'text'    => 'Moments, lights and the gear behind them. Tap any image to view it full-screen.',
    'image'   => 'assets/images/gallery-02.webp',
];
require __DIR__ . '/partials/page-hero.php';
?>
    <section class="section bg-ink-2" aria-label="Photo gallery">
      <div class="container-x">
        <?php $galleryItems = $DATA['gallery']; $galleryFilter = true; require __DIR__ . '/partials/gallery-grid.php'; ?>
        <p class="mt-8 flex items-center gap-2 text-xs text-mute reveal"><?= icon('info', 'h-3.5 w-3.5 shrink-0') ?>Atmosphere imagery. Event photography from Nate's own sets will be added over time.</p>
      </div>
    </section>
<?php
require __DIR__ . '/partials/brand-band.php';
require __DIR__ . '/partials/cta.php';
require __DIR__ . '/includes/footer.php';
