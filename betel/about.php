<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'about';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/about.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap bg-port" data-reveal>
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/about/">About Us</a><span>&rsaquo;</span>About Betel Energy
  </nav>
  <span class="eyebrow">02 / About Us</span>
  <h1 class="h1"<?= atomic_attrs( 'about_h1' ) ?>><?= atomic_text( 'about_h1', $S['about_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'about_lead' ) ?>><?= atomic_text( 'about_lead', $S['about_lead']['text'] ) ?></p>
</section>

<!-- ============================ DOCUMENT BODY ============================= -->
<section class="section section--line wrap">
  <div class="layout-doc">

    <!-- sticky anchor rail -->
    <aside class="toc" aria-label="On this page">
      <p class="toc__label">On this page</p>
      <a href="#trading-business">Trading Business</a>
      <a href="#business-contacts">Business Contacts</a>
      <a href="#reliable-sources">Reliable Sources of Fuel</a>
      <a href="#full-analytics">Full Analytics</a>
      <a href="#flexible-approaches">Flexible Approaches</a>
      <a href="#foothold">Foothold for Development</a>
      <a href="#results">Delivering Results</a>
    </aside>

    <!-- long-form prose -->
    <div class="prose">

      <h2 class="h2" id="trading-business"<?= atomic_attrs( 'about_s1_h2' ) ?>><?= atomic_text( 'about_s1_h2', $S['about_s1_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s1_body' ) ?>><?= atomic_text( 'about_s1_body', $S['about_s1_body']['text'] ) ?></div>

      <h2 class="h2" id="business-contacts"<?= atomic_attrs( 'about_s2_h2' ) ?>><?= atomic_text( 'about_s2_h2', $S['about_s2_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s2_body' ) ?>><?= atomic_text( 'about_s2_body', $S['about_s2_body']['text'] ) ?></div>

      <h2 class="h2" id="reliable-sources"<?= atomic_attrs( 'about_s3_h2' ) ?>><?= atomic_text( 'about_s3_h2', $S['about_s3_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s3_body' ) ?>><?= atomic_text( 'about_s3_body', $S['about_s3_body']['text'] ) ?></div>

      <h2 class="h2" id="full-analytics"<?= atomic_attrs( 'about_s4_h2' ) ?>><?= atomic_text( 'about_s4_h2', $S['about_s4_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s4_body' ) ?>><?= atomic_text( 'about_s4_body', $S['about_s4_body']['text'] ) ?></div>

      <h2 class="h2" id="flexible-approaches"<?= atomic_attrs( 'about_s5_h2' ) ?>><?= atomic_text( 'about_s5_h2', $S['about_s5_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s5_body' ) ?>><?= atomic_text( 'about_s5_body', $S['about_s5_body']['text'] ) ?></div>

      <h2 class="h2" id="foothold"<?= atomic_attrs( 'about_s6_h2' ) ?>><?= atomic_text( 'about_s6_h2', $S['about_s6_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s6_body' ) ?>><?= atomic_text( 'about_s6_body', $S['about_s6_body']['text'] ) ?></div>

      <h2 class="h2" id="results"<?= atomic_attrs( 'about_s7_h2' ) ?>><?= atomic_text( 'about_s7_h2', $S['about_s7_h2']['text'] ) ?></h2>
      <div<?= atomic_attrs( 'about_s7_body' ) ?>><?= atomic_text( 'about_s7_body', $S['about_s7_body']['text'] ) ?></div>

    </div>
  </div>
</section>

<!-- ============================ FOUNDATION STRIP ========================== -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">02 / The Foundation</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'about_found_h2' ) ?>><?= atomic_text( 'about_found_h2', $S['about_found_h2']['text'] ) ?></h2>
  </div>
  <div data-reveal data-reveal-stagger>
    <div class="pillar">
      <span class="pillar__no">01</span>
      <div>
        <h3<?= atomic_attrs( 'about_p1_title' ) ?>><?= atomic_text( 'about_p1_title', $S['about_p1_title']['text'] ) ?></h3>
        <?= atomic_text( 'about_p1_body', $S['about_p1_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">02</span>
      <div>
        <h3<?= atomic_attrs( 'about_p2_title' ) ?>><?= atomic_text( 'about_p2_title', $S['about_p2_title']['text'] ) ?></h3>
        <?= atomic_text( 'about_p2_body', $S['about_p2_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">03</span>
      <div>
        <h3<?= atomic_attrs( 'about_p3_title' ) ?>><?= atomic_text( 'about_p3_title', $S['about_p3_title']['text'] ) ?></h3>
        <?= atomic_text( 'about_p3_body', $S['about_p3_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">04</span>
      <div>
        <h3<?= atomic_attrs( 'about_p4_title' ) ?>><?= atomic_text( 'about_p4_title', $S['about_p4_title']['text'] ) ?></h3>
        <?= atomic_text( 'about_p4_body', $S['about_p4_body']['text'] ) ?>
      </div>
    </div>
  </div>
</section>

<!-- ============================ CROSS-LINKS =============================== -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">Continue</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'about_cont_h2' ) ?>><?= atomic_text( 'about_cont_h2', $S['about_cont_h2']['text'] ) ?></h2>
  </div>
  <div class="grid grid--3" data-reveal data-reveal-stagger>
    <a class="teaser" href="/offer/">
      <iconify-icon class="teaser__icon" icon="ph:chart-line-up"></iconify-icon>
      <span class="teaser__idx">03</span>
      <h3<?= atomic_attrs( 'about_t1_title' ) ?>><?= atomic_text( 'about_t1_title', $S['about_t1_title']['text'] ) ?></h3>
      <?= atomic_text( 'about_t1_body', $S['about_t1_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/operate/">
      <iconify-icon class="teaser__icon" icon="ph:shield-check"></iconify-icon>
      <span class="teaser__idx">04 — 07</span>
      <h3<?= atomic_attrs( 'about_t2_title' ) ?>><?= atomic_text( 'about_t2_title', $S['about_t2_title']['text'] ) ?></h3>
      <?= atomic_text( 'about_t2_body', $S['about_t2_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/charity/">
      <iconify-icon class="teaser__icon" icon="ph:heart"></iconify-icon>
      <span class="teaser__idx">10</span>
      <h3<?= atomic_attrs( 'about_t3_title' ) ?>><?= atomic_text( 'about_t3_title', $S['about_t3_title']['text'] ) ?></h3>
      <?= atomic_text( 'about_t3_body', $S['about_t3_body']['text'] ) ?>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'about_cta_h2' ) ?>><?= atomic_text( 'about_cta_h2', $S['about_cta_h2']['text'] ) ?></h2>
  <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'about_cta_lead' ) ?>><?= atomic_text( 'about_cta_lead', $S['about_cta_lead']['text'] ) ?></p>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
