<?php /** Vinyl / turntable visual with live "tracks queued" counter. */ ?>
<div class="request-visual reveal" aria-hidden="true">
  <img src="assets/images/request-console.webp" alt="" class="request-visual__bg" loading="lazy" width="1200" height="811" />
  <div class="vinyl">
    <div class="vinyl__grooves"></div>
    <div class="vinyl__label"><img src="assets/images/nbn-logo-mark.svg" alt="" width="60" height="16" /></div>
  </div>
  <div class="tonearm"></div>
  <div class="request-visual__meter"><div class="eq-big" data-eq></div></div>
  <div class="request-visual__count">
    <span class="request-visual__num" data-visual-count>00</span>
    <span class="request-visual__lbl">tracks<br />queued</span>
  </div>
</div>
