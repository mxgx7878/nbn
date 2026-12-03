<?php
/** Song request form. Works with JavaScript (AJAX + library selection) and without (classic POST). */
$flash = flash_get('request');
?>
<form id="request-form" class="panel js-ajax-form" action="handlers/submit.php" method="post" novalidate data-form="request">
  <?= form_guard_fields('request', 'request.php') ?>
  <div class="panel__head">
    <div>
      <p class="text-xs uppercase tracking-[0.25em] text-mute">Song request</p>
      <h2 class="mt-1 font-display text-2xl font-semibold">Build your request</h2>
    </div>
    <span class="demo-pill"><?= icon('shield-check', 'h-3.5 w-3.5') ?>Secure form</span>
  </div>
  <?php require __DIR__ . '/form-alert.php'; ?>

  <div class="grid gap-5 sm:grid-cols-2">
    <div class="field<?= field_error($flash, 'name') ? ' has-error' : '' ?>">
      <label for="rq-name">Your Name <span class="req">*</span></label>
      <input id="rq-name" name="name" type="text" autocomplete="name" required maxlength="100" placeholder="e.g. Alex Morgan" value="<?= old($flash, 'name') ?>" />
      <p class="field__error" data-error-for="name" id="rq-name-error"><?= field_error($flash, 'name') ?></p>
    </div>
    <div class="field<?= field_error($flash, 'email') ? ' has-error' : '' ?>">
      <label for="rq-email">Email Address <span class="req">*</span></label>
      <input id="rq-email" name="email" type="email" autocomplete="email" required maxlength="160" placeholder="you@example.com" value="<?= old($flash, 'email') ?>" />
      <p class="field__error" data-error-for="email" id="rq-email-error"><?= field_error($flash, 'email') ?></p>
    </div>
    <div class="field">
      <label for="rq-genre">Select Music Genre</label>
      <div class="select-wrap">
        <select id="rq-genre" name="genre">
          <option value="">All genres</option>
<?php foreach ($DATA['genres'] as $g): ?>
          <option value="<?= e($g['id']) ?>"<?= ($flash['old']['genre'] ?? '') === $g['id'] ? ' selected' : '' ?>><?= e($g['name']) ?></option>
<?php endforeach; ?>
        </select>
        <?= icon('chevron-down', 'select-wrap__icon') ?>
      </div>
    </div>
    <div class="field">
      <label for="rq-sub">Select Sub-Genre</label>
      <div class="select-wrap">
        <select id="rq-sub" name="subgenre">
          <option value="">Any sub-genre</option>
<?php foreach ($DATA['genres'] as $g): foreach ($g['subgenres'] as $s): ?>
          <option value="<?= e($s) ?>" data-genre="<?= e($g['id']) ?>"><?= e($s) ?></option>
<?php endforeach; endforeach; ?>
        </select>
        <?= icon('chevron-down', 'select-wrap__icon') ?>
      </div>
    </div>
  </div>

  <div class="field mt-5 js-only">
    <label id="rq-tracks-label" for="rq-track-input">Select Tracks <span class="text-mute font-normal normal-case tracking-normal">(multiple)</span></label>
    <div class="combo" id="track-combo">
      <div class="combo__control">
        <?= icon('list-plus', 'h-4 w-4 text-mute shrink-0') ?>
        <input id="rq-track-input" type="text" role="combobox" aria-expanded="false" aria-controls="combo-list" aria-autocomplete="list" autocomplete="off" placeholder="Search the music library…" />
        <button type="button" class="combo__toggle" aria-label="Show track list" tabindex="-1"><?= icon('chevron-down', 'h-4 w-4') ?></button>
      </div>
      <ul class="combo__list" id="combo-list" role="listbox" aria-multiselectable="true" aria-labelledby="rq-tracks-label" hidden></ul>
    </div>
    <div class="tags mt-3" id="selected-tags" aria-live="polite"></div>
    <p class="field__hint">Tip: browse and preview tracks on the <a href="music.php" class="text-neon underline-offset-4 hover:underline">Music page</a>. Your selection follows you here.</p>
  </div>
  <div id="track-hidden-inputs"></div>

  <div class="field mt-5<?= field_error($flash, 'tracks') ? ' has-error' : '' ?>">
    <label for="rq-custom">Additional Song Requests</label>
    <div class="flex gap-2">
      <input id="rq-custom" name="custom[]" type="text" maxlength="120" placeholder="Song title — Artist (not in the library)" autocomplete="off" />
      <button type="button" class="btn btn-ghost shrink-0 px-4 js-only-inline" id="rq-custom-add"><?= icon('plus', 'h-4 w-4') ?><span class="hidden sm:inline">Add</span></button>
    </div>
    <p class="field__hint js-only">Press Enter or Add. Add as many as you like.</p>
    <div class="tags mt-3" id="custom-tags"></div>
    <p class="field__error" data-error-for="tracks" id="rq-tracks-error"><?= field_error($flash, 'tracks') ?></p>
  </div>

  <div class="field mt-5<?= field_error($flash, 'notes') ? ' has-error' : '' ?>">
    <label for="rq-notes">Comments or Special Instructions</label>
    <textarea id="rq-notes" name="notes" rows="4" maxlength="2000" placeholder="e.g. Play this one for the first dance, or keep it upbeat after 10pm."><?= old($flash, 'notes') ?></textarea>
    <p class="field__error" data-error-for="notes" id="rq-notes-error"><?= field_error($flash, 'notes') ?></p>
  </div>

  <div class="mt-8 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-xs leading-relaxed text-mute sm:max-w-xs">Your details are only used to respond to your request. <a href="privacy.php" class="underline underline-offset-2 hover:text-white">Privacy</a></p>
    <button type="submit" class="btn btn-neon btn-lg justify-center" data-submit>
      <span data-label>Submit My Request</span><?= icon('send', 'h-5 w-5') ?>
    </button>
  </div>
</form>
