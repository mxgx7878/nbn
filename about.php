<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'id' => 'about', 'nav' => 'about', 'file' => 'about.php',
    'title' => 'About Nate',
    'description' => 'Meet Nate, the person behind NBN – Nate By Nature. A passion for music, an appreciation for different sounds and a commitment to experiences people remember.',
];
require __DIR__ . '/includes/header.php';

$hero = [
    'crumb'   => 'About Nate',
    'eyebrow' => 'The Person Behind the Music',
    'title'   => 'Meet <span class="text-outline">Nate.</span>',
    'text'    => 'Music is more than just sound. It\'s about creating an atmosphere, connecting people and bringing every moment to life.',
    'image'   => 'assets/images/about-dj-atmosphere.webp',
    'brand'   => true,
    'actions' => '<a href="music.php" class="btn btn-neon btn-lg justify-center">' . icon('headphones', 'h-5 w-5') . '<span>Explore the Music</span></a>'
               . '<a href="contact.php#booking-form" class="btn btn-ghost btn-lg justify-center"><span>Book Nate</span>' . icon('arrow-up-right', 'h-5 w-5') . '</a>',
];
require __DIR__ . '/partials/page-hero.php';
?>

    <!-- STORY -->
    <section class="section relative overflow-hidden" aria-labelledby="story-title">
      <div class="container-x grid items-center gap-14 lg:grid-cols-12 lg:gap-10">
        <div class="relative lg:col-span-5 reveal">
          <figure class="about-media">
            <img src="assets/images/about-dj-atmosphere.webp" alt="DJ performing under green club lighting" loading="lazy" width="1229" height="1280" />
          </figure>
          <div class="about-media__frame" aria-hidden="true"></div>
          <div class="about-media__tag" aria-hidden="true"><span class="eq-mini"><i></i><i></i><i></i><i></i></span><span>Nate By Nature</span></div>
        </div>
        <div class="lg:col-span-7 lg:pl-10 xl:pl-16">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Story</p>
          <h2 id="story-title" class="section-title mt-5 reveal">Music that comes <span class="text-neon">naturally.</span></h2>
          <div class="prose-nbn mt-8 reveal">
            <p class="lead">Nate By Nature represents a passion for music, an appreciation for different sounds and a commitment to delivering an experience that people remember.</p>
            <p>The name says it all. For Nate, music isn't a playlist pressed on repeat. It's instinct: reading the room, feeling where the energy wants to go and choosing the track that takes everyone there.</p>
            <p>Whether it's a deep house groove as the sun goes down, a hip-hop classic that brings the whole floor together or the one song everybody sings at the top of their voice, the goal is always the same: create an atmosphere, connect people and make the moment count.</p>
          </div>
          <div class="mt-10 grid gap-3 sm:grid-cols-3">
            <div class="highlight reveal" style="--d:.05s"><?= icon('audio-waveform', 'highlight__icon') ?><span class="highlight__title">Music &amp; Passion</span><span class="highlight__text">Driven by a love of sound in all its forms.</span></div>
            <div class="highlight reveal" style="--d:.15s"><?= icon('sliders-horizontal', 'highlight__icon') ?><span class="highlight__title">Professional Setup</span><span class="highlight__text">Equipment chosen for clarity and control.</span></div>
            <div class="highlight reveal" style="--d:.25s"><?= icon('sparkles', 'highlight__icon') ?><span class="highlight__title">Your Experience</span><span class="highlight__text">Music shaped around you and your moment.</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- THE MARK: logo symbolism -->
    <section class="section bg-ink-2 relative overflow-hidden" aria-labelledby="mark-title">
      <div class="section-glow" aria-hidden="true"></div>
      <div class="container-x relative">
        <div class="mx-auto max-w-3xl text-center">
          <p class="eyebrow justify-center reveal"><span class="eyebrow-dot"></span>The Meaning of the Mark</p>
          <h2 id="mark-title" class="section-title mt-5 reveal">Music is in <span class="text-neon">the DNA.</span></h2>
          <p class="mt-6 text-lg text-white/70 reveal">Every part of the NBN tree tells a piece of the story, from the roots that ground it to the sound that flows through it.</p>
        </div>
        <div class="mark mt-14">
          <div class="mark__art reveal" aria-hidden="true">
            <img src="assets/images/nbn-brand-emblem.webp" alt="" loading="lazy" width="1000" height="948" />
            <span class="mark__pin mark__pin--1">01</span><span class="mark__pin mark__pin--2">02</span><span class="mark__pin mark__pin--3">03</span><span class="mark__pin mark__pin--4">04</span>
          </div>
          <ol class="mark__list">
            <li class="mark__item reveal" style="--d:.05s"><span class="mark__num">01</span><div><h3><?= icon('headphones', 'h-5 w-5') ?>The Headphones</h3><p>The craft. Listening closely, cueing the next track and keeping every transition tight.</p></div></li>
            <li class="mark__item reveal" style="--d:.12s"><span class="mark__num">02</span><div><h3><?= icon('git-branch', 'h-5 w-5') ?>The Branches</h3><p>Many genres, one vibe. Sounds that reach in every direction and still feel connected.</p></div></li>
            <li class="mark__item reveal" style="--d:.19s"><span class="mark__num">03</span><div><h3><?= icon('dna', 'h-5 w-5') ?>The DNA</h3><p>Sound waves woven into a double helix, because music isn't just a job. It's who Nate is.</p></div></li>
            <li class="mark__item reveal" style="--d:.26s"><span class="mark__num">04</span><div><h3><?= icon('sprout', 'h-5 w-5') ?>The Roots</h3><p>A genuine love of music that grounds every set and keeps the energy growing all night.</p></div></li>
          </ol>
        </div>
      </div>
    </section>

    <!-- APPROACH -->
    <section class="section relative" aria-labelledby="approach-title">
      <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
          <div class="lg:col-span-7">
            <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Approach</p>
            <h2 id="approach-title" class="section-title mt-5 reveal">Read the room. <span class="text-outline">Own the moment.</span></h2>
          </div>
          <p class="text-lg text-white/70 lg:col-span-5 reveal">Great nights don't happen by accident. Every set is built around three simple ideas.</p>
        </div>
        <div class="approach mt-14">
          <article class="approach__card reveal"><span class="approach__num">01</span><?= icon('ear', 'approach__icon') ?><h3>Listen</h3><p>Understand the event, the crowd and the moments that matter before a single track is played.</p></article>
          <article class="approach__card reveal" style="--d:.08s"><span class="approach__num">02</span><?= icon('list-music', 'approach__icon') ?><h3>Curate</h3><p>Shape a selection around your taste, with your song requests woven in at the right time.</p></article>
          <article class="approach__card reveal" style="--d:.16s"><span class="approach__num">03</span><?= icon('zap', 'approach__icon') ?><h3>Connect</h3><p>Read the floor in real time and keep the energy flowing from the first track to the last.</p></article>
        </div>
      </div>
    </section>

    <!-- SOUND PALETTE -->
    <section class="section bg-ink-2 relative overflow-hidden" aria-labelledby="palette-title">
      <div class="container-x grid gap-12 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-5">
          <p class="eyebrow reveal"><span class="eyebrow-dot"></span>The Sound Palette</p>
          <h2 id="palette-title" class="section-title mt-5 reveal">Every sound. <span class="text-neon">One vibe.</span></h2>
          <p class="mt-6 text-lg text-white/70 reveal">From warm house grooves to hip-hop, R&amp;B, pop anthems and the timeless classics, the music moves wherever the night needs it to go.</p>
          <a href="music.php" class="btn btn-neon mt-10 reveal"><?= icon('headphones', 'h-4 w-4') ?><span>Explore the Library</span></a>
        </div>
        <div class="lg:col-span-7">
          <ul class="palette reveal">
<?php foreach ($DATA['genres'] as $i => $g): ?>
            <li><a href="music.php?genre=<?= e($g['id']) ?>" class="palette__item" style="--i:<?= $i ?>"><span class="palette__idx"><?= e($g['index']) ?></span><span class="palette__name"><?= e($g['name']) ?></span><span class="palette__tag"><?= e($g['tagline']) ?></span><?= icon('arrow-up-right', 'palette__arrow') ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>
    </section>

<?php
$cta = ['eyebrow' => 'Ready when you are', 'title' => 'Let\'s create <span class="text-neon">something unforgettable.</span>', 'text' => 'Tell Nate about your event and let\'s build a soundtrack around your vibe.'];
require __DIR__ . '/partials/cta.php';
require __DIR__ . '/includes/footer.php';
