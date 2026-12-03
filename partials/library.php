<?php /** Interactive music library shell (rendered by assets/js/main.js from window.NBN data). */ ?>
<div class="reveal">
  <div class="genre-rail" id="genre-rail" role="tablist" aria-label="Music genres"></div>
</div>
<div class="library mt-8 reveal" id="library">
  <div class="library__bar">
    <div class="min-w-0">
      <p class="text-xs uppercase tracking-[0.25em] text-mute">Now browsing</p>
      <h3 class="mt-1 font-display text-2xl font-semibold" id="library-heading">All Genres</h3>
    </div>
    <label class="search" for="track-search">
      <?= icon('search', 'h-4 w-4 text-mute') ?>
      <span class="sr-only">Search tracks by title, artist or genre</span>
      <input id="track-search" type="search" placeholder="Search title, artist or genre…" autocomplete="off" />
      <kbd class="search__kbd hidden md:inline">/</kbd>
    </label>
  </div>
  <div class="subgenres" id="subgenre-filters" role="group" aria-label="Sub-genre filters"></div>
  <div class="tracklist" role="table" aria-label="Track list" aria-describedby="library-status">
    <div class="tracklist__head" role="row">
      <span role="columnheader">#</span>
      <span role="columnheader">Title</span>
      <span role="columnheader" class="col-genre">Genre</span>
      <span role="columnheader" class="col-time"><?= icon('clock-3', 'h-4 w-4') ?><span class="sr-only">Duration</span></span>
      <span role="columnheader" class="text-right">Actions</span>
    </div>
    <div id="track-rows" role="rowgroup"></div>
    <div id="track-empty" class="track-empty" hidden>
      <?= icon('search-x', 'h-8 w-8 text-neon') ?>
      <p class="mt-4 font-display text-xl font-semibold">No tracks match your search.</p>
      <p class="mt-2 text-sm text-mute">Try another title, artist or genre, or add it as a custom request instead.</p>
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <button type="button" class="btn btn-ghost btn-sm" id="empty-reset">Reset filters</button>
        <a href="request.php#request-form" class="btn btn-neon btn-sm" id="empty-custom">Request it anyway</a>
      </div>
    </div>
  </div>
  <p id="library-status" class="library__status" aria-live="polite"></p>
  <p class="library__note"><?= icon('info', 'h-3.5 w-3.5') ?><?php if ($SITE['sample_library']): ?>Sample library: the final tracklist will be added soon. <?php endif; ?>Preview buttons play a short synthesised tone generated in your browser; no streaming service is connected.</p>
</div>
<noscript><p class="mt-6 rounded-2xl border border-line p-6 text-white/70">The interactive music library needs JavaScript. You can still <a class="text-neon" href="request.php">send a song request</a>.</p></noscript>
