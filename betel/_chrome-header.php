<?php
/**
 * Betel — canonical site chrome: header + mobile drawer.
 * Shared by every betel/<slug>.php partial. Set $betel_active before include
 * to the active nav section key: home|about|offer|operate|partnership|charity|contact.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = isset( $betel_active ) ? $betel_active : '';
$ac = function ( $k ) use ( $betel_active ) { return $k === $betel_active ? ' aria-current="page"' : ''; };
?>
<!-- ============================ HEADER (canonical) ======================== -->
<header class="site-header">
  <a class="brand" href="/" aria-label="Betel Energy — home">
    <svg class="brand__mark" viewBox="0 0 32 32" fill="none" aria-hidden="true">
      <rect x="1" y="1" width="30" height="30" rx="7" stroke="#43cbf4" stroke-opacity=".5"/>
      <path d="M16 6 L25 16 L16 26 L7 16 Z" stroke="#43cbf4" stroke-width="1.4"/>
      <path d="M16 11 L20 16 L16 21 L12 16 Z" fill="#43cbf4"/>
    </svg>
    <span>
      <span class="brand__name">Betel<b> Energy</b></span>
      <span class="brand__sub">Oil &middot; Trade &middot; Charity</span>
    </span>
  </a>

  <nav class="nav" aria-label="Primary">
    <div class="nav__item"><a class="nav__link" href="/"<?= $ac( 'home' ) ?>>Home</a></div>

    <div class="nav__item">
      <a class="nav__link" href="/about/"<?= $ac( 'about' ) ?>>About Us <iconify-icon class="caret" icon="ph:caret-down-bold"></iconify-icon></a>
      <div class="nav__panel">
        <a class="nav__panel-link" href="/about/"><span class="idx">02</span><span class="t">About Us</span><span class="d">Who we are and the foundation we trade on.</span></a>
        <a class="nav__panel-link" href="/mission/"><span class="idx">09</span><span class="t">Our Mission &amp; Values</span><span class="d">Integrity, transparency, faith-based principles.</span></a>
        <a class="nav__panel-link" href="/story/"><span class="idx">11</span><span class="t">The Story</span><span class="d">How the business and its mission were formed.</span></a>
      </div>
    </div>

    <div class="nav__item">
      <a class="nav__link" href="/offer/"<?= $ac( 'offer' ) ?>>What We Offer <iconify-icon class="caret" icon="ph:caret-down-bold"></iconify-icon></a>
      <div class="nav__panel">
        <a class="nav__panel-link" href="/offer/"><span class="idx">03</span><span class="t">What We Offer</span><span class="d">Investment opportunities, turnkey fuel deals.</span></a>
        <a class="nav__panel-link" href="/products/"><span class="idx">12</span><span class="t">Products</span><span class="d">Crude grades and refined products we trade.</span></a>
      </div>
    </div>

    <div class="nav__item">
      <a class="nav__link" href="/operate/"<?= $ac( 'operate' ) ?>>How We Operate <iconify-icon class="caret" icon="ph:caret-down-bold"></iconify-icon></a>
      <div class="nav__panel">
        <a class="nav__panel-link" href="/operate/"><span class="idx">04</span><span class="t">How We Operate</span><span class="d">Lawful procedures and transparent frameworks.</span></a>
        <a class="nav__panel-link" href="/careful-trader/"><span class="idx">07</span><span class="t">"Careful Trader" Approach</span><span class="d">Risk management and no-surprises execution.</span></a>
      </div>
    </div>

    <div class="nav__item">
      <a class="nav__link" href="/why-us/"<?= $ac( 'partnership' ) ?>>Partnership <iconify-icon class="caret" icon="ph:caret-down-bold"></iconify-icon></a>
      <div class="nav__panel">
        <a class="nav__panel-link" href="/why-us/"><span class="idx">08</span><span class="t">Why Choose Us</span><span class="d">Ten reasons to build a business with us.</span></a>
        <a class="nav__panel-link" href="/partners/"><span class="idx">05</span><span class="t">Our Partners</span><span class="d">Reliable sellers, buyers and trade specialists.</span></a>
        <a class="nav__panel-link" href="/synergy/"><span class="idx">06</span><span class="t">Synergic Partnerships</span><span class="d">The philosophy of mutually beneficial alliances.</span></a>
      </div>
    </div>

    <div class="nav__item"><a class="nav__link" href="/charity/"<?= $ac( 'charity' ) ?>>Charity</a></div>
    <div class="nav__item"><a class="nav__link" href="/contact/"<?= $ac( 'contact' ) ?>>Contact</a></div>
  </nav>

  <div class="header-end">
    <div class="lang" role="group" aria-label="Language">
      <button type="button" data-lang="EN">EN</button>
      <button type="button" data-lang="UA">UA</button>
      <button type="button" data-lang="RU">RU</button>
    </div>
    <button class="burger" aria-label="Menu" aria-expanded="false"><span></span></button>
  </div>
</header>

<!-- mobile drawer -->
<div class="drawer" id="drawer">
  <details class="drawer__group"><summary><a href="/" style="color:inherit">Home</a></summary></details>
  <details class="drawer__group"><summary>About Us <iconify-icon icon="ph:caret-down"></iconify-icon></summary>
    <div class="drawer__sub"><a href="/about/">About Us</a><a href="/mission/">Our Mission &amp; Values</a><a href="/story/">The Story</a></div>
  </details>
  <details class="drawer__group"><summary>What We Offer <iconify-icon icon="ph:caret-down"></iconify-icon></summary>
    <div class="drawer__sub"><a href="/offer/">What We Offer</a><a href="/products/">Products</a></div>
  </details>
  <details class="drawer__group"><summary>How We Operate <iconify-icon icon="ph:caret-down"></iconify-icon></summary>
    <div class="drawer__sub"><a href="/operate/">How We Operate</a><a href="/careful-trader/">"Careful Trader" Approach</a></div>
  </details>
  <details class="drawer__group"><summary>Partnership <iconify-icon icon="ph:caret-down"></iconify-icon></summary>
    <div class="drawer__sub"><a href="/why-us/">Why Choose Us</a><a href="/partners/">Our Partners</a><a href="/synergy/">Synergic Partnerships</a></div>
  </details>
  <details class="drawer__group"><summary><a href="/charity/" style="color:inherit">Charity</a></summary></details>
  <details class="drawer__group"><summary><a href="/contact/" style="color:inherit">Contact</a></summary></details>
  <div class="drawer__lang lang" role="group" aria-label="Language">
    <button type="button" data-lang="EN">EN</button><button type="button" data-lang="UA">UA</button><button type="button" data-lang="RU">RU</button>
  </div>
</div>
