<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'offer';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/offer.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/offer/">What We Offer</a><span>&rsaquo;</span>What We Offer to Investors
  </nav>
  <span class="eyebrow">03 / What We Offer</span>
  <h1 class="h1"<?= atomic_attrs( 'offer_h1' ) ?>><?= atomic_text( 'offer_h1', $S['offer_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'offer_lead' ) ?>><?= atomic_text( 'offer_lead', $S['offer_lead']['text'] ) ?></p>
</section>

<!-- ============================ DOCUMENT BODY ============================= -->
<section class="section section--tight wrap">
  <div class="layout-doc">

    <!-- sticky side TOC -->
    <aside class="toc" data-reveal>
      <div class="toc__label">On this page</div>
      <a href="#reliable">Reliable Opportunities</a>
      <a href="#earning">Continually Earning</a>
      <a href="#turnkey">Turnkey Fuel Deals</a>
      <a href="#margin">Profit Margin</a>
      <a href="#variable">Variable ROI</a>
    </aside>

    <!-- body -->
    <div>
      <article class="prose" id="reliable" data-reveal>
        <h2 class="h2"<?= atomic_attrs( 'offer_reliable_h2' ) ?>><?= atomic_text( 'offer_reliable_h2', $S['offer_reliable_h2']['text'] ) ?></h2>
        <?= atomic_text( 'offer_reliable_body', $S['offer_reliable_body']['text'] ) ?>
      </article>

      <article class="prose mt-6" id="earning" data-reveal>
        <h2 class="h2"<?= atomic_attrs( 'offer_earning_h2' ) ?>><?= atomic_text( 'offer_earning_h2', $S['offer_earning_h2']['text'] ) ?></h2>
        <?= atomic_text( 'offer_earning_body', $S['offer_earning_body']['text'] ) ?>
      </article>

      <article class="prose mt-6" id="turnkey" data-reveal>
        <h2 class="h2"<?= atomic_attrs( 'offer_turnkey_h2' ) ?>><?= atomic_text( 'offer_turnkey_h2', $S['offer_turnkey_h2']['text'] ) ?></h2>
        <?= atomic_text( 'offer_turnkey_body', $S['offer_turnkey_body']['text'] ) ?>
      </article>

      <article class="prose mt-6" id="margin" data-reveal>
        <h2 class="h2"<?= atomic_attrs( 'offer_margin_h2' ) ?>><?= atomic_text( 'offer_margin_h2', $S['offer_margin_h2']['text'] ) ?></h2>
        <?= atomic_text( 'offer_margin_body', $S['offer_margin_body']['text'] ) ?>
      </article>

      <article class="prose mt-6" id="variable" data-reveal>
        <h2 class="h2"<?= atomic_attrs( 'offer_variable_h2' ) ?>><?= atomic_text( 'offer_variable_h2', $S['offer_variable_h2']['text'] ) ?></h2>
        <?= atomic_text( 'offer_variable_body', $S['offer_variable_body']['text'] ) ?>
      </article>

      <div class="disclaimer mt-6" data-reveal>
        <iconify-icon icon="ph:info" style="color:inherit"></iconify-icon>
        <b>Indicative information.</b> The opportunities described here are presented for informational purposes. Specific terms, returns, and execution models are agreed individually and may change over time without immediate reflection on this site. See our full <a href="/legal/" style="color:inherit">legal disclaimer</a>.
      </div>
    </div>
  </div>
</section>

<!-- ============================ CROSS-LINK MAP ============================ -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">Go deeper</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'offer_cross_h2' ) ?>><?= atomic_text( 'offer_cross_h2', $S['offer_cross_h2']['text'] ) ?></h2>
  </div>
  <div class="grid grid--3" data-reveal data-reveal-stagger>
    <a class="teaser" href="/operate/">
      <iconify-icon class="teaser__icon" icon="ph:shield-check"></iconify-icon>
      <span class="teaser__idx">04</span>
      <h3<?= atomic_attrs( 'offer_teaser1_title' ) ?>><?= atomic_text( 'offer_teaser1_title', $S['offer_teaser1_title']['text'] ) ?></h3>
      <?= atomic_text( 'offer_teaser1_body', $S['offer_teaser1_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/careful-trader/">
      <iconify-icon class="teaser__icon" icon="ph:strategy"></iconify-icon>
      <span class="teaser__idx">07</span>
      <h3<?= atomic_attrs( 'offer_teaser2_title' ) ?>><?= atomic_text( 'offer_teaser2_title', $S['offer_teaser2_title']['text'] ) ?></h3>
      <?= atomic_text( 'offer_teaser2_body', $S['offer_teaser2_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/products/">
      <iconify-icon class="teaser__icon" icon="ph:drop-half-bottom"></iconify-icon>
      <span class="teaser__idx">12</span>
      <h3<?= atomic_attrs( 'offer_teaser3_title' ) ?>><?= atomic_text( 'offer_teaser3_title', $S['offer_teaser3_title']['text'] ) ?></h3>
      <?= atomic_text( 'offer_teaser3_body', $S['offer_teaser3_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'offer_invite_h2' ) ?>><?= atomic_text( 'offer_invite_h2', $S['offer_invite_h2']['text'] ) ?></h2>
  <div class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'offer_invite_body' ) ?>>
    <?= atomic_text( 'offer_invite_body', $S['offer_invite_body']['text'] ) ?>
  </div>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
