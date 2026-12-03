<?php
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = ['id' => 'notfound', 'nav' => '', 'file' => '404.php', 'title' => 'Page not found', 'description' => 'The page you were looking for could not be found.', 'hide_social' => true, 'base' => true];
require __DIR__ . '/includes/header.php';
?>
    <section class="notfound relative isolate flex min-h-[100svh] items-center overflow-hidden" aria-labelledby="nf-title">
      <img src="assets/images/nbn-brand-tree.webp" alt="" class="notfound__art" width="1536" height="1024" aria-hidden="true" />
      <div class="notfound__overlay" aria-hidden="true"></div>
      <div class="container-x relative z-10 py-32 text-center">
        <p class="eyebrow justify-center hero-in" style="--d:.05s"><span class="eyebrow-dot"></span>Error 404</p>
        <h1 id="nf-title" class="hero-title mt-6 hero-in" style="--d:.18s">Track <span class="text-neon">not found.</span></h1>
        <p class="mx-auto mt-6 max-w-lg text-lg text-white/70 hero-in" style="--d:.3s">This page skipped a beat. Let's get you back to the music.</p>
        <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row hero-in" style="--d:.42s">
          <a href="index.php" class="btn btn-neon btn-lg justify-center"><?= icon('house', 'h-5 w-5') ?><span>Back to Home</span></a>
          <a href="music.php" class="btn btn-ghost btn-lg justify-center"><span>Explore the Music</span></a>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php';
