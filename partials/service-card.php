<?php /** One service card. Expects $s (service) and $i (index). */ ?>
<article class="service reveal" style="--d:<?= ($i % 3) * 0.08 ?>s">
  <div class="service__media"><img src="<?= e($s['image']) ?>" alt="<?= e($s['alt']) ?>" loading="lazy" width="900" height="600" /><span class="service__num"><?= two($i + 1) ?></span></div>
  <span class="service__icon" aria-hidden="true"><?= icon($s['icon']) ?></span>
  <div class="service__body">
    <h3 class="service__title"><?= e($s['name']) ?></h3>
    <p class="service__desc"><?= e($s['description']) ?></p>
    <a href="contact.php?service=<?= rawurlencode($s['event_type']) ?>#booking-form" class="service__cta" aria-label="Enquire about <?= e($s['name']) ?>">Enquire <?= icon('arrow-right') ?></a>
  </div>
</article>
