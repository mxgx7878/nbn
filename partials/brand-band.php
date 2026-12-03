<?php
/** "Rooted in sound" brand section featuring the NBN tree artwork. Optional $band = ['title','text','link','label'] */
$band = array_merge([
    'title' => 'Rooted in <span class="text-neon">sound.</span>',
    'text'  => 'Like a tree drawing from deep roots, every set grows from a genuine love of music, branching into different sounds, connecting people and bringing each moment to life. Music that comes naturally. Nate, by nature.',
    'link'  => 'about.php',
    'label' => 'The story behind NBN',
], $band ?? []);
?>
<section class="brand-band relative isolate overflow-hidden" aria-labelledby="brand-band-title">
  <div class="brand-band__glow" aria-hidden="true"></div>
  <div class="container-x relative grid items-center gap-12 lg:grid-cols-12">
    <div class="brand-band__art lg:col-span-7 reveal" aria-hidden="true">
      <img src="assets/images/nbn-brand-tree.webp" alt="" loading="lazy" width="1536" height="1024" />
    </div>
    <div class="lg:col-span-5">
      <p class="eyebrow reveal"><span class="eyebrow-dot"></span>Nate By Nature</p>
      <h2 id="brand-band-title" class="section-title mt-5 reveal"><?= $band['title'] ?></h2>
      <p class="mt-7 text-lg leading-relaxed text-white/75 reveal"><?= e($band['text']) ?></p>
      <ul class="brand-band__pillars mt-9 reveal">
        <li><?= icon('sprout', 'h-5 w-5') ?><span><b>Roots</b>A genuine love of music</span></li>
        <li><?= icon('git-branch', 'h-5 w-5') ?><span><b>Branches</b>Many genres, one vibe</span></li>
        <li><?= icon('audio-waveform', 'h-5 w-5') ?><span><b>Energy</b>Moments people remember</span></li>
      </ul>
<?php if (!empty($band['link'])): ?>
      <a href="<?= e($band['link']) ?>" class="btn btn-ghost mt-10 reveal"><span><?= e($band['label']) ?></span><?= icon('arrow-right', 'h-4 w-4') ?></a>
<?php endif; ?>
    </div>
  </div>
</section>
