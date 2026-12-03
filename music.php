<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'music', 'nav' => 'music', 'file' => 'music.php',
    'title' => 'Music Library',
    'description' => 'Explore the NBN music library by genre and sub-genre, preview tracks and build your song request for Nate By Nature.',
];
require __DIR__ . '/includes/header.php';
$hero = [
    'crumb'   => 'Music',
    'eyebrow' => 'Explore the Sound',
    'title'   => 'Find your <span class="text-neon">vibe.</span>',
    'text'    => 'Explore different sounds, discover your favourite genres and let Nate know what you want to hear.',
    'image'   => 'assets/images/genre-techno.webp',
    'actions' => '<a href="#library-section" class="btn btn-neon btn-lg justify-center">' . icon('search', 'h-5 w-5') . '<span>Browse the Library</span></a>'
               . '<a href="request.php" class="btn btn-ghost btn-lg justify-center"><span>Request a Track</span>' . icon('arrow-right', 'h-5 w-5') . '</a>',
];
require __DIR__ . '/partials/page-hero.php';
?>
    <section id="library-section" class="section bg-ink-2 relative" aria-labelledby="library-title">
      <div class="section-glow" aria-hidden="true"></div>
      <div class="container-x relative">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
          <div class="max-w-2xl">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Library</p>
            <h2 id="library-title" class="section-title mt-5 reveal">Pick your <span class="text-outline">tracks.</span></h2>
            <p class="mt-6 text-lg text-white/70 reveal">Choose a genre, narrow it down by sub-genre or search for something specific. Tap <b class="text-white">Add</b> on any track and it's saved to your request.</p>
          </div>
<?php if ($SITE['sample_library']): ?>
          <p class="demo-pill reveal"><?= icon('flask-conical', 'h-3.5 w-3.5') ?>Sample library · final tracklist coming soon</p>
<?php endif; ?>
        </div>
        <div class="mt-12"><?php require __DIR__ . '/partials/library.php'; ?></div>
      </div>
    </section>

    <section class="section relative" aria-labelledby="how-title">
      <div class="container-x">
        <div class="mx-auto max-w-3xl text-center">
          <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span>How Requests Work</p>
          <h2 id="how-title" class="section-title mt-5 reveal">Three steps to <span class="text-neon">your soundtrack.</span></h2>
        </div>
        <div class="approach mt-14">
          <article class="approach__card reveal"><span class="approach__num">01</span><?= icon('mouse-pointer-click', 'approach__icon') ?><h3>Add tracks</h3><p>Browse by genre and add the tracks you love. Your selection is saved as you go.</p></article>
          <article class="approach__card reveal" style="--d:.08s"><span class="approach__num">02</span><?= icon('pen-line', 'approach__icon') ?><h3>Add your extras</h3><p>Can't find a song? Add it as a custom request, along with notes on when to play it.</p></article>
          <article class="approach__card reveal" style="--d:.16s"><span class="approach__num">03</span><?= icon('send', 'approach__icon') ?><h3>Send to Nate</h3><p>Submit your request and it goes straight to Nate's inbox, ready for the right moment.</p></article>
        </div>
        <div class="mt-12 flex justify-center reveal"><a href="request.php" class="btn btn-neon btn-lg"><?= icon('music-2', 'h-5 w-5') ?><span>Go to Song Request</span></a></div>
      </div>
    </section>

<?php
require __DIR__ . '/partials/brand-band.php';
require __DIR__ . '/includes/footer.php';
