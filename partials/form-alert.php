<?php
/** Server-side result message for non-JavaScript submissions. Expects $flash (array|null). */
if (!empty($flash)): ?>
<div class="form-alert <?= !empty($flash['ok']) ? 'form-alert--ok' : 'form-alert--err' ?>" role="<?= !empty($flash['ok']) ? 'status' : 'alert' ?>">
  <?= icon(!empty($flash['ok']) ? 'check-circle-2' : 'alert-circle', 'h-5 w-5 shrink-0') ?><span><?= e($flash['message'] ?? '') ?></span>
</div>
<?php endif;
