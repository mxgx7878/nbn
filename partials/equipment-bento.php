<?php
/** Equipment bento grid. Optional $bentoLinks = true to link each card to its section on equipment.php */
$layout = ['controllers' => 'eq--hero', 'lighting' => 'eq--wide'];
$bentoLinks = $bentoLinks ?? false;
?>
<div class="bento">
<?php foreach ($DATA['equipment'] as $i => $it): $tag = $bentoLinks ? 'a' : 'article'; ?>
  <<?= $tag ?> class="eq <?= $layout[$it['id']] ?? '' ?> reveal" style="--d:<?= ($i % 3) * 0.08 ?>s"<?= $bentoLinks ? ' href="equipment.php#gear-' . e($it['id']) . '"' : ' tabindex="0"' ?> aria-labelledby="eq-<?= e($it['id']) ?>">
    <img src="<?= e($it['image']) ?>" alt="<?= e($it['alt']) ?>" loading="lazy" />
    <div class="eq__inner">
      <div class="eq__top"><span class="eq__idx"><?= e($it['index']) ?></span><span class="eq__arrow" aria-hidden="true"><?= icon('arrow-up-right') ?></span></div>
      <div>
        <h3 class="eq__name" id="eq-<?= e($it['id']) ?>"><?= e($it['name']) ?></h3>
        <p class="eq__desc"><?= e($it['description']) ?></p>
      </div>
    </div>
  </<?= $tag ?>>
<?php endforeach; ?>
</div>
