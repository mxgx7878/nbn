<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'home', 'nav' => 'home', 'file' => '',
    'title' => '',
    'description' => 'NBN – Nate By Nature. Feel the music, own the moment. Explore the music, request your tracks and book DJ entertainment built around energy, atmosphere and unforgettable moments.',
    'preload' => [
        ['href' => 'assets/images/hero-dj-performance.webp', 'media' => '(min-width: 768px)'],
        ['href' => 'assets/images/hero-dj-performance-mobile.webp', 'media' => '(max-width: 767px)'],
    ],
    'lightbox' => true,
];
require __DIR__ . '/includes/header.php';
$trackCount = fn($id) => count(array_filter($DATA['tracks'], fn($t) => $t['genre'] === $id));
?>
    <!-- HERO -->
    <section id="home" class="hero relative isolate flex min-h-[100svh] items-end overflow-hidden lg:items-center" aria-labelledby="hero-title">
      <picture class="hero__media" aria-hidden="true">
        <source media="(max-width: 767px)" srcset="assets/images/hero-dj-performance-mobile.webp" />
        <img src="assets/images/hero-dj-performance.webp" alt="" fetchpriority="high" width="2400" height="1200" />
      </picture>
      <div class="hero__overlay" aria-hidden="true"></div>
      <div class="hero__grain" aria-hidden="true"></div>
      <div class="hero__freq hidden xl:flex" aria-hidden="true">
        <span>20Hz</span><i></i><span>200Hz</span><i></i><span>2kHz</span><i></i><span>20kHz</span>
      </div>

      <div class="container-x relative z-10 w-full pb-36 pt-32 sm:pb-40 lg:pb-24 lg:pt-28">
        <div class="max-w-3xl">
          <p class="eyebrow hero-in" style="--d:.1s"><span class="eyebrow-dot"></span>NBN — Nate By Nature</p>
          <h1 id="hero-title" class="hero-title mt-6">
            <span class="block hero-in" style="--d:.25s">Feel the music.</span>
            <span class="block hero-in text-neon hero-title__accent" style="--d:.42s">Own the moment.</span>
          </h1>
          <p class="hero-in mt-7 max-w-xl text-base leading-relaxed text-white/75 sm:text-lg" style="--d:.6s">
            Welcome to Nate By Nature. Discover the sound, explore the music and experience a DJ journey built around energy, atmosphere and unforgettable moments.
          </p>
          <div class="hero-in mt-10 flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4" style="--d:.75s">
            <a href="music.php" class="btn btn-neon btn-lg justify-center"><?= icon('headphones', 'h-5 w-5') ?><span>Explore the Music</span></a>
            <a href="contact.php#booking-form" class="btn btn-ghost btn-lg justify-center"><span>Book Nate</span><?= icon('arrow-up-right', 'h-5 w-5') ?></a>
          </div>
        </div>
      </div>

      <div class="hero__badge hidden md:block" aria-hidden="true">
        <svg viewBox="0 0 200 200" class="hero__badge-ring">
          <defs><path id="badge-circle" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0" /></defs>
          <text><textPath href="#badge-circle" startOffset="0">NATE BY NATURE • YOUR SOUND • YOUR VIBE • </textPath></text>
        </svg>
        <img src="assets/images/nbn-logo-mark.svg" alt="" class="hero__badge-logo" width="90" height="24" />
      </div>
      <div class="hero__wave" aria-hidden="true"><div class="wave-bars" data-wave></div></div>
      <a href="#about" class="scroll-cue" aria-label="Scroll to About Nate"><span class="scroll-cue__line"></span><span class="scroll-cue__label">Scroll</span></a>
    </section>

    <!-- GENRE STRIP -->
    <div class="strip" aria-label="Genres: House, Techno, Hip-Hop, R&amp;B, Pop, EDM, Classics, Dance">
      <div class="strip__track" aria-hidden="true"><div class="strip__group" data-strip></div><div class="strip__group" data-strip></div></div>
    </div>

    <!-- ABOUT TEASER -->
    <section id="about" class="section relative overflow-hidden" aria-labelledby="about-title">
      <div class="container-x grid items-center gap-14 lg:grid-cols-12 lg:gap-10">
        <div class="relative lg:col-span-6 reveal">
          <figure class="about-media">
            <img src="assets/images/about-dj-atmosphere.webp" alt="DJ performing under green club lighting" loading="lazy" width="1229" height="1280" />
          </figure>
          <div class="about-media__frame" aria-hidden="true"></div>
          <div class="about-media__tag" aria-hidden="true"><span class="eq-mini"><i></i><i></i><i></i><i></i></span><span>The NBN Sound</span></div>
        </div>
        <div class="lg:col-span-6 lg:pl-10 xl:pl-16">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Person Behind the Music</p>
          <h2 id="about-title" class="section-title mt-5 reveal">Meet <span class="text-outline">Nate.</span></h2>
          <div class="mt-8 space-y-5 text-lg leading-relaxed text-white/75 reveal">
            <p class="text-xl text-white sm:text-2xl leading-snug font-display font-medium">Music is more than just sound. It's about creating an atmosphere, connecting people and bringing every moment to life.</p>
            <p>Nate By Nature represents a passion for music, an appreciation for different sounds and a commitment to delivering an experience that people remember.</p>
          </div>
          <ul class="mt-10 grid gap-3 sm:grid-cols-3">
            <li class="highlight reveal" style="--d:.05s"><?= icon('audio-waveform', 'highlight__icon') ?><span class="highlight__title">Music &amp; Passion</span><span class="highlight__text">Driven by a love of sound in all its forms.</span></li>
            <li class="highlight reveal" style="--d:.15s"><?= icon('sliders-horizontal', 'highlight__icon') ?><span class="highlight__title">Professional Setup</span><span class="highlight__text">Equipment chosen for clarity and control.</span></li>
            <li class="highlight reveal" style="--d:.25s"><?= icon('sparkles', 'highlight__icon') ?><span class="highlight__title">Your Experience</span><span class="highlight__text">Music shaped around you and your moment.</span></li>
          </ul>
          <a href="about.php" class="btn btn-ghost mt-10 reveal"><span>More about Nate</span><?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
      </div>
    </section>

    <!-- BRAND / LOGO ARTWORK -->
    <?php require __DIR__ . '/partials/brand-band.php'; ?>

    <!-- MUSIC TEASER -->
    <section id="music" class="section bg-ink-2 relative" aria-labelledby="music-title">
      <div class="section-glow" aria-hidden="true"></div>
      <div class="container-x relative">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
          <div class="max-w-2xl">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>Explore the Sound</p>
            <h2 id="music-title" class="section-title mt-5 reveal">Find your <span class="text-neon">vibe.</span></h2>
            <p class="mt-6 text-lg text-white/70 reveal">Explore different sounds, discover your favourite genres and let Nate know what you want to hear.</p>
          </div>
          <a href="music.php" class="btn btn-ghost self-start reveal"><span>Open the full library</span><?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="genre-rail mt-12 reveal">
          <a href="music.php" class="genre-card genre-card--all">
            <span class="genre-card__waves" aria-hidden="true"><?php for ($w = 0; $w < 14; $w++): ?><i style="height:<?= 20 + (($w * 29) % 80) ?>%"></i><?php endfor; ?></span>
            <span class="genre-card__top"><span>00</span><span class="genre-card__state"><?= icon('arrow-up-right') ?></span></span>
            <span><span class="genre-card__name block">All</span><span class="genre-card__meta block"><?= count($DATA['tracks']) ?> tracks</span></span>
          </a>
<?php foreach ($DATA['genres'] as $g): ?>
          <a href="music.php?genre=<?= e($g['id']) ?>" class="genre-card">
            <img class="genre-card__img" src="<?= e($g['image']) ?>" alt="" loading="lazy" width="900" height="600" />
            <span class="genre-card__top"><span><?= e($g['index']) ?></span><span class="genre-card__state"><?= icon('arrow-up-right') ?></span></span>
            <span><span class="genre-card__name block"><?= e($g['name']) ?></span><span class="genre-card__meta block"><?= e($g['tagline']) ?> · <?= $trackCount($g['id']) ?></span></span>
          </a>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- REQUEST TEASER -->
    <section id="request" class="section relative overflow-hidden" aria-labelledby="request-title">
      <div class="container-x grid items-center gap-14 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-6 order-2 lg:order-1">
          <?php $visualCount = false; require __DIR__ . '/partials/request-visual.php'; ?>
        </div>
        <div class="lg:col-span-6 order-1 lg:order-2">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>Make It Yours</p>
          <h2 id="request-title" class="section-title mt-5 reveal">Your music.<br /><span class="text-neon">Your choice.</span></h2>
          <p class="mt-6 text-lg text-white/70 reveal">Got a track in mind? Let Nate know what you'd love to hear.</p>
          <ol class="steps mt-10 reveal">
            <li><span>01</span>Pick tracks from the library or add your own</li>
            <li><span>02</span>Add any notes or special moments</li>
            <li><span>03</span>Send it straight to Nate</li>
          </ol>
          <div class="mt-10 flex flex-col gap-3 sm:flex-row reveal">
            <a href="request.php" class="btn btn-neon btn-lg justify-center"><?= icon('music-2', 'h-5 w-5') ?><span>Request a Track</span></a>
            <a href="music.php" class="btn btn-ghost btn-lg justify-center"><span>Browse the Library</span></a>
          </div>
        </div>
      </div>
    </section>

    <!-- EQUIPMENT -->
    <section id="equipment" class="section bg-ink-2 relative" aria-labelledby="equipment-title">
      <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
          <div class="lg:col-span-7">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Setup</p>
            <h2 id="equipment-title" class="section-title mt-5 reveal">Built for <span class="text-outline">the sound.</span></h2>
          </div>
          <div class="lg:col-span-5">
            <p class="text-lg text-white/70 reveal">Every great experience starts with the right setup. Explore the equipment and technology behind the music.</p>
          </div>
        </div>
        <div class="mt-14"><?php $bentoLinks = true; require __DIR__ . '/partials/equipment-bento.php'; ?></div>
        <div class="mt-10 flex justify-center reveal"><a href="equipment.php" class="btn btn-ghost"><span>Explore the setup</span><?= icon('arrow-right', 'h-4 w-4') ?></a></div>
      </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="section relative" aria-labelledby="services-title">
      <div class="container-x">
        <div class="mx-auto max-w-3xl text-center">
          <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span>The Experience</p>
          <h2 id="services-title" class="section-title mt-5 reveal">More than <span class="text-neon">just music.</span></h2>
          <p class="mt-6 text-lg text-white/70 reveal">From setting the atmosphere to keeping the energy flowing, discover the possibilities with Nate By Nature.</p>
        </div>
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach (array_slice($DATA['services'], 0, 3) as $i => $s) { require __DIR__ . '/partials/service-card.php'; } ?>
        </div>
        <div class="mt-10 flex justify-center reveal"><a href="services.php" class="btn btn-ghost"><span>View all services</span><?= icon('arrow-right', 'h-4 w-4') ?></a></div>
      </div>
    </section>

    <!-- GALLERY PREVIEW -->
    <section id="gallery" class="section bg-ink-2" aria-labelledby="gallery-title">
      <div class="container-x">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
          <div>
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The NBN Atmosphere</p>
            <h2 id="gallery-title" class="section-title mt-5 reveal">Let the music <span class="text-outline">speak.</span></h2>
          </div>
          <a href="gallery.php" class="btn btn-ghost self-start md:self-end reveal"><span>View full gallery</span><?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="mt-14"><?php $galleryItems = array_slice($DATA['gallery'], 0, 9); $galleryFilter = false; require __DIR__ . '/partials/gallery-grid.php'; ?></div>
      </div>
    </section>

    <?php require __DIR__ . '/partials/cta.php'; ?>

    <!-- CONTACT TEASER -->
    <section class="section" aria-labelledby="contact-title">
      <div class="container-x">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
          <div class="lg:col-span-6">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>Get in Touch</p>
            <h2 id="contact-title" class="section-title mt-5 reveal">Let's make it <span class="text-neon">happen.</span></h2>
          </div>
          <p class="text-lg text-white/70 lg:col-span-6 reveal">Have an event in mind or want to find out more about Nate By Nature? Get in touch and let's talk music.</p>
        </div>
        <div class="quick-links mt-12">
          <a href="contact.php#booking-form" class="quick-link reveal"><?= icon('calendar-check', 'quick-link__icon') ?><span class="quick-link__title">Booking enquiry</span><span class="quick-link__text">Tell us about your event, date and location.</span><?= icon('arrow-up-right', 'quick-link__arrow') ?></a>
          <a href="request.php" class="quick-link reveal" style="--d:.08s"><?= icon('list-music', 'quick-link__icon') ?><span class="quick-link__title">Song request</span><span class="quick-link__text">Pick the tracks you want to hear.</span><?= icon('arrow-up-right', 'quick-link__arrow') ?></a>
          <a href="mailto:<?= e($SITE['email']) ?>" class="quick-link reveal" style="--d:.16s"><?= icon('mail', 'quick-link__icon') ?><span class="quick-link__title">Email Nate</span><span class="quick-link__text"><?= e($SITE['email']) ?></span><?= icon('arrow-up-right', 'quick-link__arrow') ?></a>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
