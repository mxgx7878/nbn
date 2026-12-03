/* ==========================================================================
   NBN – Nate By Nature · Site interactions (vanilla JS, no dependencies)
   Data: window.NBN (printed by includes/footer.php from includes/data.php)
   Icons: window.NBN_ICONS (assets/js/icons.js)
   Every module checks for its own elements, so this one file serves all pages.
   ========================================================================== */
(function () {
  "use strict";

  document.documentElement.classList.add("js");

  const D = window.NBN || {};
  const ICONS = window.NBN_ICONS || {};
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const scrollBehavior = reduceMotion ? "auto" : "smooth";
  const esc = (str) => String(str).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const icon = (name, cls = "") => (ICONS[name] || "").replace("<svg", `<svg class="${cls}" aria-hidden="true" focusable="false"`);
  const pad = (n) => String(n).padStart(2, "0");
  const bump = (el, cls = "bump") => { if (!el) return; el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); };

  const genres = D.genres || [];
  const tracks = D.tracks || [];
  const genreById = Object.fromEntries(genres.map((g) => [g.id, g]));
  const trackById = Object.fromEntries(tracks.map((t) => [t.id, t]));
  const coverSrc = (t) => `assets/images/cover-${pad(t.cover)}.webp`;

  /* ------------------------------------------------------------------------
     Toasts
     ------------------------------------------------------------------------ */
  const toastBox = $("#toasts");
  function toast(msg, ic = "check-circle-2", type = "") {
    if (!toastBox) return;
    const el = document.createElement("div");
    el.className = "toast" + (type ? ` toast--${type}` : "");
    el.innerHTML = `${icon(ic)}<span>${esc(msg)}</span>`;
    toastBox.appendChild(el);
    while (toastBox.children.length > 3) toastBox.firstElementChild.remove();
    setTimeout(() => { el.classList.add("is-out"); setTimeout(() => el.remove(), 380); }, type === "error" ? 5200 : 2800);
  }

  /* ------------------------------------------------------------------------
     Header, back to top, mobile menu
     ------------------------------------------------------------------------ */
  const header = $("#site-header");
  const fab = $(".fab-top");
  function onScroll() {
    const y = window.scrollY;
    header && header.classList.toggle("is-scrolled", y > 40);
    fab && fab.classList.toggle("is-visible", y > window.innerHeight * 0.9);
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
  $$("[data-back-top]").forEach((b) => b.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: scrollBehavior });
    const logo = $(".logo-link");
    logo && setTimeout(() => logo.focus({ preventScroll: true }), reduceMotion ? 0 : 600);
  }));

  const menuBtn = $("#menu-toggle");
  const menu = $("#mobile-menu");
  function setMenu(open) {
    document.body.classList.toggle("menu-open", open);
    menuBtn.setAttribute("aria-expanded", String(open));
    menuBtn.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    menu.setAttribute("aria-hidden", String(!open));
    $$("a, button", menu).forEach((el) => (el.tabIndex = open ? 0 : -1));
    if (open) setTimeout(() => { const f = $(".mobile-link", menu); f && f.focus(); }, 300);
    updateSelectionBar();
  }
  if (menuBtn && menu) {
    $$("a, button", menu).forEach((el) => (el.tabIndex = -1));
    menuBtn.addEventListener("click", () => setMenu(!document.body.classList.contains("menu-open")));
    $$("a", menu).forEach((a) => a.addEventListener("click", () => setMenu(false)));
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && document.body.classList.contains("menu-open")) { setMenu(false); menuBtn.focus(); }
    });
    window.addEventListener("resize", () => { if (window.innerWidth >= 1280 && document.body.classList.contains("menu-open")) setMenu(false); });
  }

  /* ------------------------------------------------------------------------
     Decorative: waveforms, genre strip, EQ bars
     ------------------------------------------------------------------------ */
  function buildWaves() {
    $$("[data-wave]").forEach((wave) => {
      const small = wave.classList.contains("wave-bars--sm");
      const n = Math.min(small ? 110 : 140, Math.floor(window.innerWidth / (small ? 11 : 9)));
      let html = "";
      for (let i = 0; i < n; i++) {
        const env = Math.sin(Math.PI * (i / n)) * 0.75 + 0.25;
        const h = Math.round((0.25 + Math.abs(Math.sin(i * 0.47) * Math.cos(i * 0.13)) * 0.75) * env * 100);
        html += `<span style="--h:${Math.max(10, h)}%;--dl:${(-Math.random() * 1.6).toFixed(2)}s"></span>`;
      }
      wave.innerHTML = html;
    });
  }
  buildWaves();
  let rwT; window.addEventListener("resize", () => { clearTimeout(rwT); rwT = setTimeout(buildWaves, 250); });

  const stripGenres = ["House", "Techno", "Hip-Hop", "R&B", "Pop", "EDM", "Classics", "Dance"];
  $$("[data-strip]").forEach((g) => {
    g.innerHTML = stripGenres.concat(stripGenres).map((n) => `<span class="strip__item"><span>${esc(n)}</span>${icon("audio-lines")}</span>`).join("");
  });
  $$("[data-eq]").forEach((eq) => {
    eq.innerHTML = Array.from({ length: 9 }, (_, i) => `<i style="--h:${30 + ((i * 37) % 70)}%;--dl:${(-i * 0.17).toFixed(2)}s"></i>`).join("");
  });

  /* ------------------------------------------------------------------------
     Scroll reveal
     ------------------------------------------------------------------------ */
  const revealObs = "IntersectionObserver" in window && !reduceMotion
    ? new IntersectionObserver((entries, obs) => {
        entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add("is-in"); obs.unobserve(e.target); } });
      }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 })
    : null;
  $$(".reveal").forEach((el) => (revealObs ? revealObs.observe(el) : el.classList.add("is-in")));

  /* ========================================================================
     SELECTION STORE — persists between pages (localStorage)
     ======================================================================== */
  const STORE_KEY = "nbn.selection.v1";
  const CUSTOM_KEY = "nbn.custom.v1";
  const readStore = (k) => { try { const v = JSON.parse(localStorage.getItem(k) || "[]"); return Array.isArray(v) ? v : []; } catch (_) { return []; } };
  const writeStore = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (_) {} };
  const state = {
    selected: readStore(STORE_KEY).filter((id) => trackById[id]),
    custom: readStore(CUSTOM_KEY).filter((s) => typeof s === "string").slice(0, 25),
    genre: "", sub: "", query: "", playing: null,
  };
  const listeners = [];
  const onSelection = (fn) => listeners.push(fn);
  function emitSelection(id, added) {
    writeStore(STORE_KEY, state.selected);
    writeStore(CUSTOM_KEY, state.custom);
    listeners.forEach((fn) => fn(id, added));
  }
  function toggleTrack(id, force, quiet) {
    const has = state.selected.includes(id);
    const want = force === undefined ? !has : force;
    if (want === has) return;
    if (want) state.selected.push(id); else state.selected = state.selected.filter((x) => x !== id);
    emitSelection(id, want);
    if (!quiet) toast(`${trackById[id].title} ${want ? "added to" : "removed from"} your request`, want ? "check-circle-2" : "minus-circle");
  }
  function clearSelection() {
    const ids = state.selected.slice();
    state.selected = [];
    emitSelection();
    ids.forEach((id) => listeners.forEach((fn) => fn(id, false, true)));
  }
  // Keep tabs in sync.
  window.addEventListener("storage", (e) => {
    if (e.key === STORE_KEY || e.key === CUSTOM_KEY) {
      const prev = state.selected.slice();
      state.selected = readStore(STORE_KEY).filter((id) => trackById[id]);
      state.custom = readStore(CUSTOM_KEY).filter((s) => typeof s === "string");
      listeners.forEach((fn) => fn());
      prev.concat(state.selected).forEach((id) => listeners.forEach((fn) => fn(id, state.selected.includes(id), true)));
    }
  });

  /* Visual counter */
  function updateVisualCount() {
    $$("[data-visual-count]").forEach((vc) => { vc.textContent = pad(state.selected.length + state.custom.length); bump(vc); });
  }
  onSelection(updateVisualCount);
  $$("[data-visual-count]").forEach((vc) => (vc.textContent = pad(state.selected.length + state.custom.length)));

  /* Floating selection bar */
  const selBar = $("#selection-bar");
  let barBlocked = false;
  function updateSelectionBar(doBump) {
    if (!selBar) return;
    const n = state.selected.length;
    const show = n > 0 && !barBlocked && !document.body.classList.contains("menu-open");
    document.body.classList.toggle("has-selection", show);
    if (show) { selBar.hidden = false; requestAnimationFrame(() => selBar.classList.add("is-visible")); }
    else { selBar.classList.remove("is-visible"); setTimeout(() => { if (!selBar.classList.contains("is-visible")) selBar.hidden = true; }, 450); }
    $("#sel-count").textContent = n;
    $("#sel-label").textContent = n === 1 ? "track selected" : "tracks selected";
    $("#sel-list").textContent = state.selected.map((id) => trackById[id].title).join(" · ");
    if (doBump && show) bump($(".selection-bar__count"));
  }
  if (selBar) {
    onSelection(() => updateSelectionBar(true));
    $("#sel-clear").addEventListener("click", () => { clearSelection(); toast("Selection cleared", "x-circle"); });
    // Hide the bar while the footer is in view so it never covers footer links.
    const foot = $(".footer");
    if (foot && "IntersectionObserver" in window) {
      new IntersectionObserver((en) => { barBlocked = en[0].isIntersecting; updateSelectionBar(); }, { threshold: 0.05 }).observe(foot);
    }
    updateSelectionBar();
  }

  /* ------------------------------------------------------------------------
     Track preview — ORIGINAL tones synthesised with the Web Audio API.
     ------------------------------------------------------------------------ */
  const Preview = (function () {
    let actx = null, voice = null;
    const SECONDS = 8;
    const NOTES = { house: [45, 45, 48, 43], techno: [40, 40, 40, 43], "hip-hop": [38, 41, 36, 38], rnb: [41, 44, 39, 36], pop: [48, 43, 45, 41], edm: [45, 41, 48, 43], classics: [43, 46, 41, 38], dance: [47, 45, 43, 42], other: [40, 43, 45, 38] };
    const mtof = (m) => 440 * Math.pow(2, (m - 69) / 12);
    const api = { onChange: null };
    function changed(id) { if (id && api.onChange) api.onChange(id); }
    function stop(silent) {
      if (voice) {
        const v = voice; voice = null;
        try {
          const t = actx.currentTime;
          v.master.gain.cancelScheduledValues(t);
          v.master.gain.setValueAtTime(v.master.gain.value, t);
          v.master.gain.linearRampToValueAtTime(0.0001, t + 0.12);
          setTimeout(() => { v.nodes.forEach((n) => { try { n.stop(); } catch (_) {} }); v.master.disconnect(); }, 180);
        } catch (_) {}
        clearTimeout(v.timer);
      }
      const prev = state.playing;
      state.playing = null;
      changed(prev);
      if (!silent && prev) toast("Preview stopped", "square");
    }
    function toggle(id) {
      if (state.playing === id) { stop(); return; }
      stop(true);
      const AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) { toast("Audio preview isn't supported in this browser", "volume-x"); return; }
      actx = actx || new AC();
      if (actx.state === "suspended") actx.resume();
      const t = trackById[id], bpm = t.bpm || 120, spb = 60 / bpm;
      const t0 = actx.currentTime + 0.06, end = t0 + SECONDS;
      const master = actx.createGain();
      master.gain.setValueAtTime(0.0001, t0);
      master.gain.exponentialRampToValueAtTime(0.38, t0 + 0.25);
      master.gain.setValueAtTime(0.38, end - 0.8);
      master.gain.exponentialRampToValueAtTime(0.0001, end);
      master.connect(actx.destination);
      const nodes = [];
      const nb = actx.createBuffer(1, actx.sampleRate * 0.5, actx.sampleRate);
      const nd = nb.getChannelData(0); for (let i = 0; i < nd.length; i++) nd[i] = Math.random() * 2 - 1;
      const g = t.genre, broken = g === "hip-hop" || g === "rnb" || g === "other";
      const kick = (time) => { const o = actx.createOscillator(), v = actx.createGain(); o.frequency.setValueAtTime(150, time); o.frequency.exponentialRampToValueAtTime(42, time + 0.14); v.gain.setValueAtTime(0.9, time); v.gain.exponentialRampToValueAtTime(0.001, time + 0.32); o.connect(v).connect(master); o.start(time); o.stop(time + 0.34); nodes.push(o); };
      const noise = (time, type, freq, vol, len) => { const s = actx.createBufferSource(), f = actx.createBiquadFilter(), v = actx.createGain(); s.buffer = nb; f.type = type; f.frequency.value = freq; v.gain.setValueAtTime(vol, time); v.gain.exponentialRampToValueAtTime(0.001, time + len); s.connect(f).connect(v).connect(master); s.start(time); s.stop(time + len + 0.02); nodes.push(s); };
      const hat = (time, vol = 0.12, len = 0.045) => noise(time, "highpass", 7000, vol, len);
      const snare = (time) => noise(time, "bandpass", 1800, 0.35, 0.18);
      const bass = (time, midi, len) => { const o = actx.createOscillator(), f = actx.createBiquadFilter(), v = actx.createGain(); o.type = "sawtooth"; o.frequency.value = mtof(midi); f.type = "lowpass"; f.frequency.setValueAtTime(900, time); f.frequency.exponentialRampToValueAtTime(220, time + len); v.gain.setValueAtTime(0.0001, time); v.gain.exponentialRampToValueAtTime(0.22, time + 0.01); v.gain.exponentialRampToValueAtTime(0.001, time + len); o.connect(f).connect(v).connect(master); o.start(time); o.stop(time + len + 0.02); nodes.push(o); };
      const chord = (time, midi, len) => { [0, 3 + (midi % 2), 7].forEach((iv) => { const o = actx.createOscillator(), v = actx.createGain(); o.type = "triangle"; o.frequency.value = mtof(midi + 24 + iv); v.gain.setValueAtTime(0.0001, time); v.gain.exponentialRampToValueAtTime(0.045, time + 0.3); v.gain.exponentialRampToValueAtTime(0.001, time + len); o.connect(v).connect(master); o.start(time); o.stop(time + len + 0.02); nodes.push(o); }); };
      const prog = NOTES[g] || NOTES.house, sixteenth = spb / 4;
      let step = 0;
      for (let time = t0; time < end - 0.05; time += sixteenth, step++) {
        const bs = step % 16, root = prog[Math.floor(step / 16) % prog.length];
        if (t.subgenre === "Drum & Bass") { if (bs === 0 || bs === 10) kick(time); if (bs === 4 || bs === 12) snare(time); hat(time, 0.05); }
        else if (broken) { if (bs === 0 || bs === 10 || (bs === 7 && g !== "rnb")) kick(time); if (bs === 4 || bs === 12) snare(time); if (bs % 2 === 0) hat(time, 0.07); }
        else {
          if (bs % 4 === 0) kick(time);
          if (bs % 4 === 2) hat(time, 0.14, 0.08); else if (g === "techno" || g === "edm") hat(time, 0.04);
          if ((g === "classics" || g === "dance" || g === "pop") && (bs === 4 || bs === 12)) snare(time);
        }
        if (bs % 4 === 2 || (broken && bs === 0)) bass(time, root, sixteenth * (broken ? 3 : 1.6));
        if (bs === 0) chord(time, root, spb * 4);
      }
      voice = { master, nodes, timer: setTimeout(() => { if (state.playing === id) stop(true); }, SECONDS * 1000 + 100) };
      state.playing = id;
      changed(id);
      toast(`Playing preview: ${t.title}`, "volume-2");
    }
    document.addEventListener("visibilitychange", () => { if (document.hidden) stop(true); });
    api.toggle = toggle; api.stop = stop;
    return api;
  })();

  /* ========================================================================
     MUSIC LIBRARY (music.php)
     ======================================================================== */
  const rail = $("#genre-rail");
  const rows = $("#track-rows");
  if (rail && rows) {
    const subWrap = $("#subgenre-filters");
    const emptyEl = $("#track-empty");
    const statusEl = $("#library-status");
    const headingEl = $("#library-heading");
    const searchEl = $("#track-search");
    const count = (id) => tracks.filter((t) => t.genre === id).length;
    const sampleTag = D.sampleLibrary ? `<span class="track__demo">Sample</span>` : "";

    rail.innerHTML = `
      <button type="button" class="genre-card genre-card--all" role="tab" data-genre="" aria-selected="false">
        <span class="genre-card__waves" aria-hidden="true">${Array.from({ length: 14 }, (_, i) => `<i style="height:${20 + ((i * 29) % 80)}%"></i>`).join("")}</span>
        <span class="genre-card__top"><span>00</span><span class="genre-card__state">${icon("check")}</span></span>
        <span><span class="genre-card__name block">All</span><span class="genre-card__meta block">${tracks.length} tracks</span></span>
      </button>` + genres.map((g) => `
      <button type="button" class="genre-card" role="tab" data-genre="${esc(g.id)}" aria-selected="false">
        <img class="genre-card__img" src="${esc(g.image)}" alt="" loading="lazy" width="900" height="600" />
        <span class="genre-card__top"><span>${esc(g.index)}</span><span class="genre-card__state">${icon("check")}</span></span>
        <span><span class="genre-card__name block">${esc(g.name)}</span><span class="genre-card__meta block">${esc(g.tagline)} · ${count(g.id)}</span></span>
      </button>`).join("");

    rail.addEventListener("click", (e) => { const b = e.target.closest("[data-genre]"); if (b) setGenre(b.dataset.genre); });
    rail.addEventListener("keydown", (e) => {
      if (!["ArrowRight", "ArrowLeft", "ArrowDown", "ArrowUp"].includes(e.key)) return;
      const cards = $$("[data-genre]", rail);
      const i = cards.indexOf(document.activeElement);
      if (i < 0) return;
      e.preventDefault();
      cards[(i + (e.key === "ArrowRight" || e.key === "ArrowDown" ? 1 : -1) + cards.length) % cards.length].focus();
    });

    function setGenre(id, opts = {}) {
      if (id && !genreById[id]) id = "";
      state.genre = id; state.sub = "";
      $$("[data-genre]", rail).forEach((b) => {
        const on = b.dataset.genre === id;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-selected", String(on));
        b.tabIndex = on ? 0 : -1;
      });
      const active = $(`[data-genre="${id}"]`, rail);
      if (active && opts.scrollCard !== false && rail.scrollWidth > rail.clientWidth) {
        rail.scrollTo({ left: active.offsetLeft - rail.offsetLeft - 20, behavior: scrollBehavior });
      }
      headingEl.textContent = id ? genreById[id].name : "All Genres";
      try {
        const url = new URL(window.location.href);
        if (id) url.searchParams.set("genre", id); else url.searchParams.delete("genre");
        history.replaceState(null, "", url.pathname + url.search + url.hash);
      } catch (_) {}
      renderSubs();
      renderTracks();
    }

    function renderSubs() {
      const g = genreById[state.genre];
      const chips = [{ v: "", t: g ? `All ${g.name}` : "All" }].concat(g ? g.subgenres.map((s) => ({ v: s, t: s })) : genres.map((x) => ({ v: `genre:${x.id}`, t: x.name })));
      subWrap.innerHTML = chips.map((c, i) => `<button type="button" class="chip chip-in" style="animation-delay:${i * 30}ms" data-sub="${esc(c.v)}" aria-pressed="false">${esc(c.t)}</button>`).join("");
      syncChips();
    }
    function syncChips() {
      $$(".chip", subWrap).forEach((c) => { const on = c.dataset.sub === state.sub; c.classList.toggle("is-active", on); c.setAttribute("aria-pressed", String(on)); });
    }
    subWrap.addEventListener("click", (e) => {
      const c = e.target.closest("[data-sub]");
      if (!c) return;
      if (c.dataset.sub.startsWith("genre:")) { setGenre(c.dataset.sub.slice(6)); return; }
      state.sub = c.dataset.sub; syncChips(); renderTracks();
    });

    const filtered = () => {
      const q = state.query.trim().toLowerCase();
      return tracks.filter((t) => {
        if (state.genre && t.genre !== state.genre) return false;
        if (state.sub && t.subgenre !== state.sub) return false;
        if (!q) return true;
        return [t.title, t.artist, t.subgenre, genreById[t.genre] ? genreById[t.genre].name : ""].join(" ").toLowerCase().includes(q);
      });
    };
    const trackRow = (t, i) => {
      const g = genreById[t.genre], sel = state.selected.includes(t.id), playing = state.playing === t.id;
      return `
      <div class="track track-in${sel ? " is-selected" : ""}${playing ? " is-playing" : ""}" role="row" data-id="${t.id}" style="--i:${Math.min(i, 12) * 28}ms">
        <span class="track__num" role="cell"><span>${pad(i + 1)}</span><span class="eq-mini" aria-hidden="true"><i></i><i></i><i></i><i></i></span></span>
        <span class="track__main" role="cell">
          <span class="track__cover"><img src="${coverSrc(t)}" alt="" loading="lazy" width="48" height="48" /></span>
          <span class="min-w-0">
            <span class="track__title block">${esc(t.title)}${sampleTag}</span>
            <span class="track__artist block">${esc(t.artist)}</span>
            <span class="track__sub-m">${esc(t.subgenre)} · ${esc(t.duration)}</span>
          </span>
        </span>
        <span class="track__genre" role="cell"><b>${esc(g ? g.name : "")}</b><span>${esc(t.subgenre)}</span></span>
        <span class="track__time" role="cell">${esc(t.duration)}</span>
        <span class="track__actions" role="cell">
          <button type="button" class="icon-btn icon-btn--play" data-play="${t.id}" aria-label="${playing ? "Stop" : "Play"} preview of ${esc(t.title)}">${icon(playing ? "pause" : "play")}</button>
          <button type="button" class="add-btn" data-add="${t.id}" aria-pressed="${sel}" aria-label="${sel ? "Remove" : "Add"} ${esc(t.title)} ${sel ? "from" : "to"} your request">${icon(sel ? "check" : "plus")}<span class="add-btn__lbl">${sel ? "Added" : "Add"}</span></button>
        </span>
      </div>`;
    };
    function renderTracks() {
      const list = filtered();
      rows.innerHTML = list.map(trackRow).join("");
      emptyEl.hidden = list.length > 0;
      const scope = state.genre ? genreById[state.genre].name : "all genres";
      statusEl.textContent = list.length
        ? `Showing ${list.length} track${list.length === 1 ? "" : "s"} in ${state.sub || scope}${state.query ? ` matching “${state.query}”` : ""}.`
        : `No results${state.query ? ` for “${state.query}”` : ""}.`;
    }
    function refreshRow(id) {
      const row = $(`.track[data-id="${id}"]`, rows);
      if (!row) return;
      const t = trackById[id], sel = state.selected.includes(id), playing = state.playing === id;
      row.classList.toggle("is-selected", sel);
      row.classList.toggle("is-playing", playing);
      const add = $("[data-add]", row);
      add.setAttribute("aria-pressed", String(sel));
      add.setAttribute("aria-label", `${sel ? "Remove" : "Add"} ${t.title} ${sel ? "from" : "to"} your request`);
      add.innerHTML = `${icon(sel ? "check" : "plus")}<span class="add-btn__lbl">${sel ? "Added" : "Add"}</span>`;
      const pl = $("[data-play]", row);
      pl.innerHTML = icon(playing ? "pause" : "play");
      pl.setAttribute("aria-label", `${playing ? "Stop" : "Play"} preview of ${t.title}`);
    }
    onSelection((id) => { if (id) refreshRow(id); else renderTracks(); });
    Preview.onChange = refreshRow;

    rows.addEventListener("click", (e) => {
      const add = e.target.closest("[data-add]");
      if (add) { toggleTrack(add.dataset.add); bump(add, "pop"); return; }
      const pl = e.target.closest("[data-play]");
      if (pl) Preview.toggle(pl.dataset.play);
    });

    let qT;
    searchEl.addEventListener("input", () => { clearTimeout(qT); qT = setTimeout(() => { state.query = searchEl.value; renderTracks(); }, 120); });
    document.addEventListener("keydown", (e) => {
      if (e.key === "/" && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName)) {
        const r = rows.getBoundingClientRect();
        if (r.top < window.innerHeight && r.bottom > -400) { e.preventDefault(); searchEl.focus(); }
      }
    });
    $("#empty-reset").addEventListener("click", () => { searchEl.value = ""; state.query = ""; setGenre(""); searchEl.focus(); });
    $("#empty-custom").addEventListener("click", () => {
      const q = state.query.trim();
      if (q && !state.custom.some((c) => c.toLowerCase() === q.toLowerCase())) { state.custom.push(q); emitSelection(); }
    });

    let initial = "";
    try { initial = new URLSearchParams(window.location.search).get("genre") || ""; } catch (_) {}
    setGenre(initial, { scrollCard: !!initial });
  }

  /* ========================================================================
     FORMS — shared validation + AJAX submission
     ======================================================================== */
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const todayIso = (() => { const d = new Date(); return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`; })();

  function errEl(form, key) { return $(`[data-error-for="${key}"]`, form); }
  function setError(form, key, msg) {
    const el = errEl(form, key);
    if (!el) return;
    el.textContent = msg;
    const field = el.closest(".field");
    if (field) { field.classList.add("has-error"); bump(field, "shake"); }
    const input = field && $("input:not([type=hidden]), select, textarea", field);
    if (input) { input.setAttribute("aria-invalid", "true"); input.setAttribute("aria-describedby", el.id); }
  }
  function clearError(form, key) {
    const el = errEl(form, key);
    if (!el) return;
    el.textContent = "";
    const field = el.closest(".field");
    if (field) field.classList.remove("has-error");
    const input = field && $("input:not([type=hidden]), select, textarea", field);
    if (input) input.removeAttribute("aria-invalid");
  }
  function clearAllErrors(form) { $$("[data-error-for]", form).forEach((el) => clearError(form, el.dataset.errorFor)); const a = $(".form-alert", form); a && a.remove(); }
  function firstErrorFocus(form) {
    const f = $(".field.has-error", form);
    const input = f && $("input:not([type=hidden]):not([disabled]), select, textarea", f);
    if (input) input.focus(); else if (f) f.scrollIntoView({ behavior: scrollBehavior, block: "center" });
  }

  const validators = {
    request(form) {
      const errs = {};
      const v = (n) => (form.elements[n] ? form.elements[n].value.trim() : "");
      if (v("name").length < 2) errs.name = "Please enter your name.";
      if (!v("email")) errs.email = "Please enter your email address.";
      else if (!EMAIL_RE.test(v("email"))) errs.email = "Please enter a valid email address, e.g. name@example.com.";
      if (!state.selected.length && !state.custom.length) errs.tracks = "Select at least one track or add a custom song request.";
      return errs;
    },
    booking(form) {
      const errs = {};
      const v = (n) => (form.elements[n] ? form.elements[n].value.trim() : "");
      if (v("name").length < 2) errs.name = "Please enter your full name.";
      if (!v("email")) errs.email = "Please enter your email address.";
      else if (!EMAIL_RE.test(v("email"))) errs.email = "Please enter a valid email address, e.g. name@example.com.";
      if (v("phone") && !/^[+()\d\s.-]{6,20}$/.test(v("phone"))) errs.phone = "Please enter a valid phone number, or leave it blank.";
      if (!v("event_type")) errs.event_type = "Please choose an event type.";
      if (!v("event_date")) errs.event_date = "Please choose a preferred date.";
      else if (v("event_date") < todayIso) errs.event_date = "Please choose a date from today onwards.";
      if (v("location").length < 2) errs.location = "Please enter the event location.";
      return errs;
    },
    contact(form) {
      const errs = {};
      const v = (n) => (form.elements[n] ? form.elements[n].value.trim() : "");
      if (v("name").length < 2) errs.name = "Please enter your name.";
      if (!v("email")) errs.email = "Please enter your email address.";
      else if (!EMAIL_RE.test(v("email"))) errs.email = "Please enter a valid email address, e.g. name@example.com.";
      if (v("message").length < 10) errs.message = "Please enter a message (at least 10 characters).";
      return errs;
    },
  };

  /* Success modal */
  const modal = $("#success-modal");
  let lastFocus = null;
  function openModal(title, text, rowsData) {
    if (!modal) return;
    lastFocus = document.activeElement;
    $("#modal-title").textContent = title;
    $("#modal-text").textContent = text;
    $("#modal-summary").innerHTML = (rowsData || []).map(([k, v]) => `<div><span>${esc(k)}</span><span>${esc(v)}</span></div>`).join("");
    modal.hidden = false;
    document.body.style.overflow = "hidden";
    setTimeout(() => $(".modal__card", modal).focus(), 30);
  }
  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = "";
    lastFocus && lastFocus.focus && lastFocus.focus({ preventScroll: true });
  }
  if (modal) {
    $$("[data-modal-close]", modal).forEach((b) => b.addEventListener("click", closeModal));
    modal.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeModal();
      if (e.key === "Tab") { e.preventDefault(); $(".btn", modal).focus(); }
    });
  }

  const formHooks = {}; // per-form before/after hooks (request form uses these)

  $$("form.js-ajax-form").forEach((form) => {
    const type = form.dataset.form;
    const btn = $("[data-submit]", form);
    const label = btn && $("[data-label]", btn);
    const labelText = label ? label.textContent : "";

    // Live-clear errors as the visitor types.
    $$("input, select, textarea", form).forEach((el) => {
      if (!el.name) return;
      const key = el.name.replace("[]", "");
      el.addEventListener(el.tagName === "SELECT" ? "change" : "input", () => clearError(form, key));
    });

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      if (form.dataset.busy) return;
      clearAllErrors(form);
      if (formHooks[type] && formHooks[type].before) formHooks[type].before(form);
      const errs = validators[type] ? validators[type](form) : {};
      if (Object.keys(errs).length) {
        Object.entries(errs).forEach(([k, m]) => setError(form, k, m));
        firstErrorFocus(form);
        toast("Please check the highlighted fields", "alert-circle", "error");
        return;
      }

      form.dataset.busy = "1";
      form.classList.add("is-sending");
      if (btn) { btn.disabled = true; btn.setAttribute("aria-busy", "true"); }
      if (label) label.textContent = "Sending…";

      let res, data;
      try {
        res = await fetch(form.action, {
          method: "POST",
          body: new FormData(form),
          headers: { Accept: "application/json", "X-Requested-With": "fetch" },
          credentials: "same-origin",
        });
        data = await res.json();
      } catch (_) {
        data = null;
      }

      delete form.dataset.busy;
      form.classList.remove("is-sending");
      if (btn) { btn.disabled = false; btn.removeAttribute("aria-busy"); }
      if (label) label.textContent = labelText;

      if (!data) {
        toast("We couldn't reach the server. Please check your connection and try again.", "wifi-off", "error");
        return;
      }
      // Fresh security tokens for every form on the page.
      if (data.csrfToken) $$('input[name="csrf_token"]').forEach((i) => (i.value = data.csrfToken));
      if (data.formTs) $$('input[name="form_ts"]').forEach((i) => (i.value = data.formTs));

      if (data.ok) {
        form.reset();
        if (formHooks[type] && formHooks[type].success) formHooks[type].success(form);
        const titles = { request: "Request sent", booking: "Enquiry sent", contact: "Message sent" };
        openModal(titles[type] || "Sent", data.message, data.summary || []);
      } else {
        const fieldErrors = data.errors || {};
        Object.entries(fieldErrors).forEach(([k, m]) => setError(form, k, m));
        if (Object.keys(fieldErrors).length) firstErrorFocus(form);
        toast(data.message || "Something went wrong. Please try again.", "alert-circle", "error");
        if (!Object.keys(fieldErrors).length) {
          const box = document.createElement("div");
          box.className = "form-alert form-alert--err";
          box.setAttribute("role", "alert");
          box.innerHTML = `${icon("alert-circle", "h-5 w-5 shrink-0")}<span>${esc(data.message || "Something went wrong. Please try again.")}</span>`;
          const head = $(".panel__head", form);
          head ? head.after(box) : form.prepend(box);
        }
      }
    });
  });

  /* ------------------------------------------------------------------------
     Song request form (request.php)
     ------------------------------------------------------------------------ */
  const rqForm = $("#request-form");
  if (rqForm) {
    const rqGenre = $("#rq-genre"), rqSub = $("#rq-sub");
    const combo = $("#track-combo"), comboInput = $("#rq-track-input"), comboList = $("#combo-list");
    const selTags = $("#selected-tags"), customInput = $("#rq-custom"), customTags = $("#custom-tags");
    const hiddenWrap = $("#track-hidden-inputs");
    customInput.removeAttribute("name"); // JS manages custom[] values

    // Dependent sub-genre dropdown.
    const allSubOptions = $$("option[data-genre]", rqSub).map((o) => o.cloneNode(true));
    function syncSubs() {
      const g = rqGenre.value;
      const current = rqSub.value;
      rqSub.innerHTML = "";
      const first = document.createElement("option");
      first.value = "";
      first.textContent = g ? `All ${genreById[g].name}` : "Choose a genre first";
      rqSub.appendChild(first);
      allSubOptions.filter((o) => o.dataset.genre === g).forEach((o) => rqSub.appendChild(o.cloneNode(true)));
      rqSub.disabled = !g;
      if ($(`option[value="${CSS.escape(current)}"]`, rqSub)) rqSub.value = current;
    }
    rqGenre.addEventListener("change", () => { syncSubs(); renderCombo(); });
    rqSub.addEventListener("change", renderCombo);
    syncSubs();

    // Track combobox.
    let comboFocus = -1;
    const comboTracks = () => {
      const q = comboInput.value.trim().toLowerCase();
      return tracks.filter((t) => (!rqGenre.value || t.genre === rqGenre.value) && (!rqSub.value || t.subgenre === rqSub.value)
        && (!q || `${t.title} ${t.artist} ${t.subgenre} ${genreById[t.genre].name}`.toLowerCase().includes(q)));
    };
    function renderCombo() {
      const list = comboTracks();
      comboList.innerHTML = list.length
        ? list.map((t, i) => `
          <li class="combo__opt${i === comboFocus ? " is-focus" : ""}" role="option" id="opt-${t.id}" data-id="${t.id}" aria-selected="${state.selected.includes(t.id)}">
            <img src="${coverSrc(t)}" alt="" width="36" height="36" loading="lazy" />
            <span class="combo__opt-text"><b>${esc(t.title)}</b><span>${esc(t.artist)} · ${esc(t.subgenre)}</span></span>
            <span class="combo__check">${icon("check")}</span>
          </li>`).join("")
        : `<li class="combo__empty" role="presentation">No tracks match. Add it under “Additional Song Requests” below.</li>`;
      const cur = list[comboFocus];
      if (cur) comboInput.setAttribute("aria-activedescendant", `opt-${cur.id}`); else comboInput.removeAttribute("aria-activedescendant");
    }
    function openCombo(open) {
      combo.classList.toggle("is-open", open);
      comboList.hidden = !open;
      comboInput.setAttribute("aria-expanded", String(open));
      if (open) renderCombo(); else { comboFocus = -1; comboInput.removeAttribute("aria-activedescendant"); }
    }
    const scrollOpt = () => { const el = $(".combo__opt.is-focus", comboList); el && el.scrollIntoView({ block: "nearest" }); };
    comboInput.addEventListener("focus", () => openCombo(true));
    comboInput.addEventListener("input", () => { comboFocus = -1; openCombo(true); });
    $(".combo__toggle", combo).addEventListener("click", () => { const o = !combo.classList.contains("is-open"); openCombo(o); if (o) comboInput.focus(); });
    comboList.addEventListener("mousedown", (e) => e.preventDefault());
    comboList.addEventListener("click", (e) => { const o = e.target.closest("[data-id]"); if (o) toggleTrack(o.dataset.id); });
    comboInput.addEventListener("keydown", (e) => {
      const list = comboTracks(), open = combo.classList.contains("is-open");
      if (e.key === "ArrowDown") { e.preventDefault(); if (!open) openCombo(true); comboFocus = Math.min(list.length - 1, comboFocus + 1); renderCombo(); scrollOpt(); }
      else if (e.key === "ArrowUp") { e.preventDefault(); comboFocus = Math.max(0, comboFocus - 1); renderCombo(); scrollOpt(); }
      else if (e.key === "Enter") { if (open) e.preventDefault(); if (open && list[comboFocus]) toggleTrack(list[comboFocus].id); }
      else if (e.key === "Escape") openCombo(false);
    });
    document.addEventListener("click", (e) => { if (!combo.contains(e.target)) openCombo(false); });
    comboInput.addEventListener("blur", () => setTimeout(() => { if (!combo.contains(document.activeElement)) openCombo(false); }, 120));

    function renderTags() {
      selTags.innerHTML = state.selected.map((id) => {
        const t = trackById[id];
        return `<span class="tag"><img src="${coverSrc(t)}" alt="" width="26" height="26" /><span class="tag__text">${esc(t.title)} <small>· ${esc(t.artist)}</small></span><button type="button" class="tag__x" data-remove="${id}" aria-label="Remove ${esc(t.title)}">${icon("x")}</button></span>`;
      }).join("");
      customTags.innerHTML = state.custom.map((s, i) => `<span class="tag tag--custom"><span class="tag__text">${esc(s)}</span><button type="button" class="tag__x" data-cremove="${i}" aria-label="Remove ${esc(s)}">${icon("x")}</button></span>`).join("");
      if (state.selected.length || state.custom.length) clearError(rqForm, "tracks");
      if (!comboList.hidden) renderCombo();
    }
    onSelection(renderTags);
    renderTags();
    selTags.addEventListener("click", (e) => { const b = e.target.closest("[data-remove]"); if (b) toggleTrack(b.dataset.remove, false); });
    customTags.addEventListener("click", (e) => {
      const b = e.target.closest("[data-cremove]");
      if (b) { state.custom.splice(+b.dataset.cremove, 1); emitSelection(); customInput.focus(); }
    });
    function addCustom(silent) {
      const v = customInput.value.trim().replace(/\s+/g, " ");
      if (!v) { if (!silent) customInput.focus(); return; }
      if (v.length > 120) { setError(rqForm, "tracks", "Please keep each song request under 120 characters."); return; }
      if (state.custom.length >= 25) { setError(rqForm, "tracks", "You can add up to 25 custom requests."); return; }
      if (state.custom.some((c) => c.toLowerCase() === v.toLowerCase())) { toast("That song is already on your list", "info"); customInput.select(); return; }
      state.custom.push(v);
      customInput.value = "";
      emitSelection();
      if (!silent) { toast("Custom song request added", "plus-circle"); customInput.focus(); }
    }
    $("#rq-custom-add").addEventListener("click", () => addCustom());
    customInput.addEventListener("keydown", (e) => { if (e.key === "Enter") { e.preventDefault(); addCustom(); } });

    formHooks.request = {
      before() {
        if (customInput.value.trim()) addCustom(true);
        hiddenWrap.innerHTML = state.selected.map((id) => `<input type="hidden" name="tracks[]" value="${esc(id)}" />`).join("")
          + state.custom.map((c) => `<input type="hidden" name="custom[]" value="${esc(c)}" />`).join("");
      },
      success() {
        Preview.stop(true);
        state.custom = [];
        clearSelection();
        hiddenWrap.innerHTML = "";
        syncSubs();
      },
    };
  }

  /* ------------------------------------------------------------------------
     Contact page tabs + service preselect highlight
     ------------------------------------------------------------------------ */
  const tabBtns = $$("[data-tab]");
  function showTab(name, focus) {
    tabBtns.forEach((b) => {
      const on = b.dataset.tab === name;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-selected", String(on));
      b.tabIndex = on ? 0 : -1;
      const panel = document.getElementById(b.getAttribute("aria-controls"));
      if (panel) panel.hidden = !on;
    });
    if (focus) { const b = tabBtns.find((x) => x.dataset.tab === name); b && b.focus(); }
  }
  if (tabBtns.length) {
    tabBtns.forEach((b) => b.addEventListener("click", () => showTab(b.dataset.tab)));
    tabBtns[0].parentElement.addEventListener("keydown", (e) => {
      if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
      const i = tabBtns.findIndex((b) => b.classList.contains("is-active"));
      showTab(tabBtns[(i + 1) % tabBtns.length].dataset.tab, true);
    });
    if (location.hash === "#contact-form") showTab("message");
    if (location.hash === "#booking-form") showTab("booking");
    // In-page links to either form switch the tab.
    $$('a[href$="#contact-form"], a[href$="#booking-form"]').forEach((a) => a.addEventListener("click", () => {
      if (a.pathname.endsWith("contact.php")) setTimeout(() => showTab(a.hash === "#contact-form" ? "message" : "booking"), 0);
    }));
    let svc = "";
    try { svc = new URLSearchParams(location.search).get("service") || ""; } catch (_) {}
    const bkType = $("#bk-type");
    if (svc && bkType && bkType.value === svc) {
      showTab("booking");
      const f = bkType.closest(".field");
      setTimeout(() => { bump(f, "flash"); toast(`“${svc}” selected in the enquiry form`, "calendar-check"); }, reduceMotion ? 0 : 700);
    }
  }

  /* ========================================================================
     GALLERY + LIGHTBOX
     ======================================================================== */
  const lb = $("#lightbox");
  const galleryGrid = $("[data-gallery]");
  if (lb && galleryGrid) {
    const lbImg = $("#lb-img");
    let items = [], lbIndex = 0, lbReturn = null;
    const visibleItems = () => $$(".g-item", galleryGrid).filter((b) => !b.closest(".g-cell").hidden);
    function show(i) {
      lbIndex = (i + items.length) % items.length;
      const b = items[lbIndex];
      bump(lbImg, "is-swapping");
      lbImg.src = b.dataset.lbSrc; lbImg.alt = b.dataset.lbAlt;
      $("#lb-cap").textContent = b.dataset.lbAlt;
      $("#lb-count").textContent = `${pad(lbIndex + 1)} / ${pad(items.length)}`;
    }
    function open(btn) {
      items = visibleItems();
      lbReturn = btn;
      lb.hidden = false;
      document.body.style.overflow = "hidden";
      show(items.indexOf(btn));
      $(".lightbox__close", lb).focus();
    }
    function close() { lb.hidden = true; document.body.style.overflow = ""; lbReturn && lbReturn.focus({ preventScroll: true }); }
    galleryGrid.addEventListener("click", (e) => { const b = e.target.closest(".g-item"); if (b) open(b); });
    lb.addEventListener("click", (e) => {
      const a = e.target.closest("[data-lb]");
      if (a) { const k = a.dataset.lb; if (k === "close") close(); if (k === "prev") show(lbIndex - 1); if (k === "next") show(lbIndex + 1); return; }
      if (e.target === lb) close();
    });
    document.addEventListener("keydown", (e) => {
      if (lb.hidden) return;
      if (e.key === "Escape") close();
      else if (e.key === "ArrowLeft") show(lbIndex - 1);
      else if (e.key === "ArrowRight") show(lbIndex + 1);
      else if (e.key === "Tab") { const f = $$(".lightbox__btn", lb); const i = f.indexOf(document.activeElement); e.preventDefault(); f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus(); }
    });
    let tx = null, ty = null;
    lb.addEventListener("touchstart", (e) => { tx = e.touches[0].clientX; ty = e.touches[0].clientY; }, { passive: true });
    lb.addEventListener("touchend", (e) => {
      if (tx === null) return;
      const dx = e.changedTouches[0].clientX - tx, dy = e.changedTouches[0].clientY - ty;
      if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(lbIndex + (dx < 0 ? 1 : -1));
      else if (dy > 90 && Math.abs(dy) > Math.abs(dx)) close();
      tx = ty = null;
    });

    // Category filter (gallery page)
    const filters = $$("[data-gfilter]");
    filters.forEach((f) => f.addEventListener("click", () => {
      const cat = f.dataset.gfilter;
      filters.forEach((x) => { const on = x === f; x.classList.toggle("is-active", on); x.setAttribute("aria-pressed", String(on)); });
      galleryGrid.classList.toggle("is-filtered", cat !== "all");
      $$(".g-cell", galleryGrid).forEach((c) => {
        const show = cat === "all" || c.dataset.cat === cat;
        c.hidden = !show;
        if (show) { c.classList.add("is-in"); bump(c, "g-pop"); }
      });
    }));
  }

  /* ------------------------------------------------------------------------
     Social placeholders, CTA parallax
     ------------------------------------------------------------------------ */
  $$('[data-social][href="#"]').forEach((a) => a.addEventListener("click", (e) => { e.preventDefault(); toast("Social profile links are coming soon", "link"); }));

  const ctaBg = $(".cta__bg");
  if (ctaBg && !reduceMotion) {
    let ticking = false;
    const run = () => {
      const r = ctaBg.parentElement.getBoundingClientRect();
      if (r.bottom > 0 && r.top < window.innerHeight) {
        const p = (r.top + r.height / 2 - window.innerHeight / 2) / window.innerHeight;
        ctaBg.style.transform = `scale(1.12) translate3d(0, ${(p * -40).toFixed(1)}px, 0)`;
      }
      ticking = false;
    };
    window.addEventListener("scroll", () => { if (!ticking) { ticking = true; requestAnimationFrame(run); } }, { passive: true });
    run();
  }
})();
