<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'partnership';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/why-us.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/why-us/">Partnership</a><span>&rsaquo;</span>Why Choose Us
  </nav>
  <span class="eyebrow">08 / WHY US</span>
  <h1 class="h1"<?= atomic_attrs( 'whyus_h1' ) ?>><?= atomic_text( 'whyus_h1', $S['whyus_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'whyus_lead' ) ?>><?= atomic_text( 'whyus_lead', $S['whyus_lead']['text'] ) ?></p>
</section>

<!-- ============================ INTRO LINE =============================== -->
<section class="section section--tight wrap wrap--narrow" data-reveal>
  <p class="lead dim"<?= atomic_attrs( 'whyus_intro' ) ?>><?= atomic_text( 'whyus_intro', $S['whyus_intro']['text'] ) ?></p>
</section>

<!-- ============================ TEN REASONS ============================== -->
<section class="section section--line wrap wrap--narrow" data-reveal>
  <div class="accordion" data-reveal-stagger>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">01</span>
        <span class="t"<?= atomic_attrs( 'whyus_r1_title' ) ?>><?= atomic_text( 'whyus_r1_title', $S['whyus_r1_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r1_body' ) ?>>
        <?= atomic_text( 'whyus_r1_body', $S['whyus_r1_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">02</span>
        <span class="t"<?= atomic_attrs( 'whyus_r2_title' ) ?>><?= atomic_text( 'whyus_r2_title', $S['whyus_r2_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r2_body' ) ?>>
        <?= atomic_text( 'whyus_r2_body', $S['whyus_r2_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">03</span>
        <span class="t"<?= atomic_attrs( 'whyus_r3_title' ) ?>><?= atomic_text( 'whyus_r3_title', $S['whyus_r3_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r3_body' ) ?>>
        <?= atomic_text( 'whyus_r3_body', $S['whyus_r3_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">04</span>
        <span class="t"<?= atomic_attrs( 'whyus_r4_title' ) ?>><?= atomic_text( 'whyus_r4_title', $S['whyus_r4_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r4_body' ) ?>>
        <?= atomic_text( 'whyus_r4_body', $S['whyus_r4_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">05</span>
        <span class="t"<?= atomic_attrs( 'whyus_r5_title' ) ?>><?= atomic_text( 'whyus_r5_title', $S['whyus_r5_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r5_body' ) ?>>
        <?= atomic_text( 'whyus_r5_body', $S['whyus_r5_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">06</span>
        <span class="t"<?= atomic_attrs( 'whyus_r6_title' ) ?>><?= atomic_text( 'whyus_r6_title', $S['whyus_r6_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r6_body' ) ?>>
        <?= atomic_text( 'whyus_r6_body', $S['whyus_r6_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">07</span>
        <span class="t"<?= atomic_attrs( 'whyus_r7_title' ) ?>><?= atomic_text( 'whyus_r7_title', $S['whyus_r7_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r7_body' ) ?>>
        <?= atomic_text( 'whyus_r7_body', $S['whyus_r7_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">08</span>
        <span class="t"<?= atomic_attrs( 'whyus_r8_title' ) ?>><?= atomic_text( 'whyus_r8_title', $S['whyus_r8_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r8_body' ) ?>>
        <?= atomic_text( 'whyus_r8_body', $S['whyus_r8_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">09</span>
        <span class="t"<?= atomic_attrs( 'whyus_r9_title' ) ?>><?= atomic_text( 'whyus_r9_title', $S['whyus_r9_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r9_body' ) ?>>
        <?= atomic_text( 'whyus_r9_body', $S['whyus_r9_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button">
        <span class="no">10</span>
        <span class="t"<?= atomic_attrs( 'whyus_r10_title' ) ?>><?= atomic_text( 'whyus_r10_title', $S['whyus_r10_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner prose"<?= atomic_attrs( 'whyus_r10_body' ) ?>>
        <?= atomic_text( 'whyus_r10_body', $S['whyus_r10_body']['text'] ) ?>
      </div></div></div>
    </div>

  </div>
</section>

<!-- ============================ SUMMARY / WHAT PARTNERSHIP PROVIDES ====== -->
<section class="section section--line wrap wrap--narrow" data-reveal>
  <span class="eyebrow">Summary</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'whyus_summary_h2' ) ?>><?= atomic_text( 'whyus_summary_h2', $S['whyus_summary_h2']['text'] ) ?></h2>
  <div class="prose mt-3"<?= atomic_attrs( 'whyus_summary_body' ) ?>>
    <?= atomic_text( 'whyus_summary_body', $S['whyus_summary_body']['text'] ) ?>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================= -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'whyus_cta_h2' ) ?>><?= atomic_text( 'whyus_cta_h2', $S['whyus_cta_h2']['text'] ) ?></h2>
  <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'whyus_cta_lead' ) ?>><?= atomic_text( 'whyus_cta_lead', $S['whyus_cta_lead']['text'] ) ?></p>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
