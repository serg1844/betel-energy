<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'operate';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/careful-trader.php';
?>
<main>
<!-- ============================== PAGE HERO =============================== -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/operate/">How We Operate</a><span>&rsaquo;</span>"Careful Trader" Approach
  </nav>
  <span class="eyebrow">07 / How We Operate</span>
  <h1 class="h1"<?= atomic_attrs( 'ct_h1' ) ?>><?= atomic_text( 'ct_h1', $S['ct_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'ct_lead' ) ?>><?= atomic_text( 'ct_lead', $S['ct_lead']['text'] ) ?></p>
</section>

<!-- ============================== INTRO PROSE ============================= -->
<section class="section section--tight wrap">
  <div class="prose" data-reveal<?= atomic_attrs( 'ct_intro' ) ?>>
    <?= atomic_text( 'ct_intro', $S['ct_intro']['text'] ) ?>
  </div>
</section>

<!-- ========================= HOW WE OPERATE + ACCORDION =================== -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">Mechanics</span>
    <h2 class="h2 mt-3"<?= atomic_attrs( 'ct_mech_h2' ) ?>><?= atomic_text( 'ct_mech_h2', $S['ct_mech_h2']['text'] ) ?></h2>
    <p class="lead dim mt-3 measure"<?= atomic_attrs( 'ct_mech_lead' ) ?>><?= atomic_text( 'ct_mech_lead', $S['ct_mech_lead']['text'] ) ?></p>
  </div>

  <div class="accordion" data-reveal data-reveal-stagger>
    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">01</span>
        <span class="t"<?= atomic_attrs( 'ct_a1_title' ) ?>><?= atomic_text( 'ct_a1_title', $S['ct_a1_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a1_body' ) ?>>
        <?= atomic_text( 'ct_a1_body', $S['ct_a1_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">02</span>
        <span class="t"<?= atomic_attrs( 'ct_a2_title' ) ?>><?= atomic_text( 'ct_a2_title', $S['ct_a2_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a2_body' ) ?>>
        <?= atomic_text( 'ct_a2_body', $S['ct_a2_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">03</span>
        <span class="t"<?= atomic_attrs( 'ct_a3_title' ) ?>><?= atomic_text( 'ct_a3_title', $S['ct_a3_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a3_body' ) ?>>
        <?= atomic_text( 'ct_a3_body', $S['ct_a3_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">04</span>
        <span class="t"<?= atomic_attrs( 'ct_a4_title' ) ?>><?= atomic_text( 'ct_a4_title', $S['ct_a4_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a4_body' ) ?>>
        <?= atomic_text( 'ct_a4_body', $S['ct_a4_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">05</span>
        <span class="t"<?= atomic_attrs( 'ct_a5_title' ) ?>><?= atomic_text( 'ct_a5_title', $S['ct_a5_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a5_body' ) ?>>
        <?= atomic_text( 'ct_a5_body', $S['ct_a5_body']['text'] ) ?>
      </div></div></div>
    </div>

    <div class="accordion__item">
      <button class="accordion__head" type="button" aria-expanded="false">
        <span class="no">06</span>
        <span class="t"<?= atomic_attrs( 'ct_a6_title' ) ?>><?= atomic_text( 'ct_a6_title', $S['ct_a6_title']['text'] ) ?></span>
        <iconify-icon class="ico" icon="ph:plus"></iconify-icon>
      </button>
      <div class="accordion__body"><div><div class="inner"<?= atomic_attrs( 'ct_a6_body' ) ?>>
        <?= atomic_text( 'ct_a6_body', $S['ct_a6_body']['text'] ) ?>
      </div></div></div>
    </div>
  </div>
</section>

<!-- ============================== CONCLUSION ============================== -->
<section class="section section--line wrap">
  <div class="prose" data-reveal>
    <h2 class="h2"<?= atomic_attrs( 'ct_concl_h2' ) ?>><?= atomic_text( 'ct_concl_h2', $S['ct_concl_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'ct_concl_body' ) ?>>
    <?= atomic_text( 'ct_concl_body', $S['ct_concl_body']['text'] ) ?>
    </div>
    <p class="mt-4"><a class="link-arrow" href="/operate/">See the full operating model <iconify-icon icon="ph:arrow-right"></iconify-icon></a></p>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'ct_cta_h2' ) ?>><?= atomic_text( 'ct_cta_h2', $S['ct_cta_h2']['text'] ) ?></h2>
  <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'ct_cta_lead' ) ?>><?= atomic_text( 'ct_cta_lead', $S['ct_cta_lead']['text'] ) ?></p>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
