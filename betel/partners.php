<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'partnership';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/partners.php';
?>
<main>
<!-- ============================== PAGE HERO =============================== -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/why-us/">Partnership</a><span>&rsaquo;</span>Our Partners
  </nav>
  <span class="eyebrow">05 / OUR PARTNERS</span>
  <h1 class="h1"<?= atomic_attrs( 'partners_h1' ) ?>><?= atomic_text( 'partners_h1', $S['partners_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'partners_lead' ) ?>><?= atomic_text( 'partners_lead', $S['partners_lead']['text'] ) ?></p>
</section>

<!-- ===================== I. RELIABILITY = SECURITY ======================= -->
<section class="section section--tight wrap wrap--narrow" data-reveal>
  <div class="prose">
    <h2 class="h2"<?= atomic_attrs( 'partners_rel_h2' ) ?>><?= atomic_text( 'partners_rel_h2', $S['partners_rel_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'partners_rel_body' ) ?>>
    <?= atomic_text( 'partners_rel_body', $S['partners_rel_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================ OUR TOP SELLER =========================== -->
<section class="section section--tight section--line wrap wrap--narrow" data-reveal>
  <div class="prose">
    <span class="eyebrow eyebrow--muted">Approved Supplier</span>
    <h2 class="h2 mt-2"<?= atomic_attrs( 'partners_seller_h2' ) ?>><?= atomic_text( 'partners_seller_h2', $S['partners_seller_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'partners_seller_body' ) ?>>
    <?= atomic_text( 'partners_seller_body', $S['partners_seller_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================== OUR BUYERS ============================= -->
<section class="section section--tight section--line wrap wrap--narrow" data-reveal>
  <div class="prose">
    <span class="eyebrow eyebrow--muted">High-credit demand</span>
    <h2 class="h2 mt-2"<?= atomic_attrs( 'partners_buyers_h2' ) ?>><?= atomic_text( 'partners_buyers_h2', $S['partners_buyers_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'partners_buyers_body' ) ?>>
    <?= atomic_text( 'partners_buyers_body', $S['partners_buyers_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============== RELIABLE PARTNERS AND TRADE PROFESSIONALS ============== -->
<section class="section section--tight section--line wrap wrap--narrow" data-reveal>
  <div class="prose">
    <span class="eyebrow eyebrow--muted">Confidence, never uncertainty</span>
    <h2 class="h2 mt-2"<?= atomic_attrs( 'partners_pro_h2' ) ?>><?= atomic_text( 'partners_pro_h2', $S['partners_pro_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'partners_pro_body' ) ?>>
    <?= atomic_text( 'partners_pro_body', $S['partners_pro_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================ RELATED PAGES ============================ -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">Continue</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'partners_continue_h2' ) ?>><?= atomic_text( 'partners_continue_h2', $S['partners_continue_h2']['text'] ) ?></h2>
  </div>
  <div class="grid grid--3" data-reveal data-reveal-stagger>
    <a class="teaser" href="/careful-trader/">
      <iconify-icon class="teaser__icon" icon="ph:shield-check"></iconify-icon>
      <span class="teaser__idx">07</span>
      <h3>"Careful Trader" Approach</h3>
      <p>How verified counterparties underpin a no-surprises trading process and full risk mitigation.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/synergy/">
      <iconify-icon class="teaser__icon" icon="ph:handshake"></iconify-icon>
      <span class="teaser__idx">06</span>
      <h3>Synergic Partnerships</h3>
      <p>The philosophy behind our strong, mutually beneficial alliances across the supply chain.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/products/">
      <iconify-icon class="teaser__icon" icon="ph:drop-half-bottom"></iconify-icon>
      <span class="teaser__idx">12</span>
      <h3>Products</h3>
      <p>Crude grades and refined products sourced exclusively from verified Title Holders.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
  </div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
