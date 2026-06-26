<?php
/**
 * Betel — Home (index) render partial (slot-enabled).
 * Routed via front-page.php → tpl-betel.php (betel_force_file='index').
 * Canvas hero lead + stat band kept verbatim (accent-span design); H1 and the
 * section headings/leads/intro prose are slots.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'home';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/index.php';
?>
<main>
<!-- ================================ HERO ================================== -->
<section class="hero">
  <div class="hero__canvas"><canvas></canvas></div>
  <div class="hero__veil"></div>
  <div class="hero__inner wrap">
    <span class="eyebrow">Betel Energy LLC &middot; Est. 2019</span>
    <h1 class="display"<?= atomic_attrs( 'home_h1' ) ?>><?= atomic_text( 'home_h1', $S['home_h1']['text'] ) ?></h1>
    <p class="hero__lead">We conduct international wholesale petroleum-products trading and direct <span class="accent-text">50–80% of net profit</span> to charitable projects worldwide — inviting financial partners to grow capital through opportunities grounded in transparency, security, and biblical principles.</p>
    <div class="hero__cta">
      <a class="btn btn--primary" href="/offer/">Explore the opportunity <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a>
      <a class="btn btn--ghost" href="/charity/">The charity mission</a>
    </div>
    <div class="hero__meta">
      <div class="stat"><div class="stat__num">2011</div><div class="stat__label">In the Oil &amp; Gas trade since</div></div>
      <div class="stat"><div class="stat__num"><b>50–80%</b></div><div class="stat__label">Net profit to charity</div></div>
      <div class="stat"><div class="stat__num">UCP600</div><div class="stat__label">INCOTERMS · URPIB governed</div></div>
    </div>
  </div>
</section>

<!-- ============================ MISSION INTRO ============================= -->
<section class="section wrap">
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div data-reveal>
      <span class="eyebrow">01 / The Core</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'home_intro_h2' ) ?>><?= atomic_text( 'home_intro_h2', $S['home_intro_h2']['text'] ) ?></h2>
    </div>
    <div class="prose" data-reveal<?= atomic_attrs( 'home_intro_body' ) ?>>
      <?= atomic_text( 'home_intro_body', $S['home_intro_body']['text'] ) ?>
      <a class="link-arrow mt-2" href="/mission/">Our mission &amp; values <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
    </div>
  </div>
</section>

<!-- ============================ SECTION MAP =============================== -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">02 / Navigate</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'home_map_h2' ) ?>><?= atomic_text( 'home_map_h2', $S['home_map_h2']['text'] ) ?></h2>
    <p class="lead dim mt-2 measure"<?= atomic_attrs( 'home_map_lead' ) ?>><?= atomic_text( 'home_map_lead', $S['home_map_lead']['text'] ) ?></p>
  </div>
  <div class="grid grid--3" data-reveal data-reveal-stagger>
    <a class="teaser" href="/about/">
      <iconify-icon class="teaser__icon" icon="ph:buildings"></iconify-icon>
      <span class="teaser__idx">02 — 11</span>
      <h3>About Us</h3>
      <p>A young company with deep relationships across the US, Europe and the CIS, and more than a decade of market insight.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/offer/">
      <iconify-icon class="teaser__icon" icon="ph:chart-line-up"></iconify-icon>
      <span class="teaser__idx">03 — 12</span>
      <h3>What We Offer</h3>
      <p>No-risk financing of fully turnkey fuel transactions, with guaranteed protection of invested capital.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/operate/">
      <iconify-icon class="teaser__icon" icon="ph:shield-check"></iconify-icon>
      <span class="teaser__idx">04 — 07</span>
      <h3>How We Operate</h3>
      <p>Lawful, transparent procedures and a "careful trader" approach engineered to eliminate surprises.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/why-us/">
      <iconify-icon class="teaser__icon" icon="ph:handshake"></iconify-icon>
      <span class="teaser__idx">05 — 08</span>
      <h3>Partnership &amp; Advantages</h3>
      <p>Ten concrete reasons to build a long-term, mutually beneficial business together.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/products/">
      <iconify-icon class="teaser__icon" icon="ph:drop-half-bottom"></iconify-icon>
      <span class="teaser__idx">12</span>
      <h3>Products</h3>
      <p>WTI, ULSD, Jet A1, JP54, EN590, REBCO, ESPO, BLCO and more — from verified Title Holders.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/charity/">
      <iconify-icon class="teaser__icon" icon="ph:heart"></iconify-icon>
      <span class="teaser__idx">10</span>
      <h3>Charity</h3>
      <p>How 50–80% of profit reaches charitable projects in more than 130 countries through trusted partners.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
  </div>
</section>

<!-- ============================ CHARITY BAND ============================== -->
<section class="section section--line bg-cover bg-earth bg-cover--left" style="--bg-pos:right center">
  <div class="wrap">
    <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
      <div data-reveal>
        <span class="eyebrow">10 / Charity</span>
        <h2 class="h2 mt-3"<?= atomic_attrs( 'home_charity_h2' ) ?>><?= atomic_text( 'home_charity_h2', $S['home_charity_h2']['text'] ) ?></h2>
        <p class="lead dim mt-3 measure"<?= atomic_attrs( 'home_charity_lead' ) ?>><?= atomic_text( 'home_charity_lead', $S['home_charity_lead']['text'] ) ?></p>
        <a class="link-arrow mt-3" href="/charity/">Explore the charity mission <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
      </div>
      <div class="grid" style="gap:2rem" data-reveal data-reveal-stagger>
        <div class="stat"><div class="stat__num"><b>50–80%</b></div><div class="stat__label">of net profit directed to charity</div></div>
        <div class="stat"><div class="stat__num">130+</div><div class="stat__label">countries reached through partner programs</div></div>
        <div class="stat"><div class="stat__num">UN-level</div><div class="stat__label">charitable initiatives supported</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section bg-cover bg-port" style="--bg-pos:center bottom; --bg-overlay:linear-gradient(180deg, rgba(13,17,23,.72) 0%, rgba(13,17,23,.62) 50%, rgba(13,17,23,.8) 100%)">
  <div class="wrap wrap--narrow center" data-reveal>
    <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
    <h2 class="h2 mt-3"<?= atomic_attrs( 'home_invite_h2' ) ?>><?= atomic_text( 'home_invite_h2', $S['home_invite_h2']['text'] ) ?></h2>
    <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'home_invite_lead' ) ?>><?= atomic_text( 'home_invite_lead', $S['home_invite_lead']['text'] ) ?></p>
    <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
  </div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
