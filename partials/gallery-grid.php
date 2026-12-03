<?php
/** Gallery bento grid with lightbox. $galleryItems (array), $galleryFilter (bool). */
$galleryItems = $galleryItems ?? $DATA['gallery'];
$galleryFilter = $galleryFilter ?? false;
?>
<?php if ($galleryFilter): ?>
<div class="gallery-filter reveal" role="group" aria-label="Filter gallery">
  <button type="button" class="chip is-active" data-gfilter="all" aria-pressed="true">All <span class="chip__count"><?= count($galleryItems) ?></span></button>
<?php foreach ($DATA['gallery_categories'] as $key => $label): $n = count(array_filter($galleryItems, fn($g) => $g['cat'] === $key)); ?>
  <button type="button" class="chip" data-gfilter="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?> <span class="chip__count"><?= $n ?></span></button>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="gallery<?= $galleryFilter ? ' mt-10' : '' ?>" data-gallery>
<?php foreach ($galleryItems as $i => $g): ?>
  <div class="g-cell g--<?= e($g['size']) ?> reveal" data-cat="<?= e($g['cat']) ?>" style="--d:<?= ($i % 4) * 0.06 ?>s">
    <button type="button" class="g-item" data-lb-src="<?= e($g['src']) ?>" data-lb-alt="<?= e($g['alt']) ?>" aria-label="View full screen: <?= e($g['alt']) ?>">
      <img src="<?= e($g['src']) ?>" alt="<?= e($g['alt']) ?>" loading="lazy" />
      <span class="g-item__zoom" aria-hidden="true"><?= icon('maximize-2') ?></span>
    </button>
  </div>
<?php endforeach; ?>
</div>
