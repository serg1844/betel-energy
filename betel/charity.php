<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'charity';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/charity.php';
?>
<main>
<!-- ============================== PAGE HERO =============================== -->
<section class="page-hero wrap bg-earth">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/">Business &amp; Charity</a><span>&rsaquo;</span>Charity
  </nav>
  <span class="eyebrow">10 / Charity</span>
  <h1 class="h1"<?= atomic_attrs( 'charity_h1' ) ?>><?= atomic_text( 'charity_h1', $S['charity_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'charity_lead' ) ?>><?= atomic_text( 'charity_lead', $S['charity_lead']['text'] ) ?></p>
</section>

<!-- ============================== INTRO PROSE ============================= -->
<section class="section section--tight wrap">
  <div class="prose" data-reveal<?= atomic_attrs( 'charity_intro' ) ?>>
    <?= atomic_text( 'charity_intro', $S['charity_intro']['text'] ) ?>
  </div>
</section>

<!-- ============================== IMPACT BAND ============================= -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">The Commitment</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'charity_impact_h2' ) ?>><?= atomic_text( 'charity_impact_h2', $S['charity_impact_h2']['text'] ) ?></h2>
    <p class="lead dim mt-3 measure"<?= atomic_attrs( 'charity_impact_lead' ) ?>><?= atomic_text( 'charity_impact_lead', $S['charity_impact_lead']['text'] ) ?></p>
  </div>
  <div class="grid grid--4" data-reveal data-reveal-stagger>
    <div class="stat"><div class="stat__num"><b>50&ndash;80%</b></div><div class="stat__label"<?= atomic_attrs( 'charity_stat1_label' ) ?>><?= atomic_text( 'charity_stat1_label', $S['charity_stat1_label']['text'] ) ?></div></div>
    <div class="stat"><div class="stat__num">130+</div><div class="stat__label"<?= atomic_attrs( 'charity_stat2_label' ) ?>><?= atomic_text( 'charity_stat2_label', $S['charity_stat2_label']['text'] ) ?></div></div>
    <div class="stat"><div class="stat__num">UN-level</div><div class="stat__label"<?= atomic_attrs( 'charity_stat3_label' ) ?>><?= atomic_text( 'charity_stat3_label', $S['charity_stat3_label']['text'] ) ?></div></div>
    <div class="stat"><div class="stat__num">Ukraine</div><div class="stat__label"<?= atomic_attrs( 'charity_stat4_label' ) ?>><?= atomic_text( 'charity_stat4_label', $S['charity_stat4_label']['text'] ) ?></div></div>
  </div>
</section>

<!-- ===================== TRANSFORMING OPPORTUNITY ======================== -->
<section class="section wrap">
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div data-reveal>
      <span class="eyebrow">The Mechanism</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'charity_mech_h2' ) ?>><?= atomic_text( 'charity_mech_h2', $S['charity_mech_h2']['text'] ) ?></h2>
      <p class="lead dim mt-3 measure"<?= atomic_attrs( 'charity_mech_lead' ) ?>><?= atomic_text( 'charity_mech_lead', $S['charity_mech_lead']['text'] ) ?></p>
    </div>
    <div class="prose" data-reveal<?= atomic_attrs( 'charity_mech_body' ) ?>>
      <?= atomic_text( 'charity_mech_body', $S['charity_mech_body']['text'] ) ?>
      <a class="link-arrow mt-2" href="/partners/">Meet our partners <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
    </div>
  </div>
</section>

<!-- ============================== HOW IT FLOWS =========================== -->
<section class="section section--line wrap">
  <div class="mb-4" data-reveal>
    <span class="eyebrow">From Trade to Impact</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'charity_flow_h2' ) ?>><?= atomic_text( 'charity_flow_h2', $S['charity_flow_h2']['text'] ) ?></h2>
  </div>
  <div data-reveal data-reveal-stagger>
    <div class="pillar">
      <span class="pillar__no">01</span>
      <div<?= atomic_attrs( 'charity_step1_body' ) ?>>
        <h3<?= atomic_attrs( 'charity_step1_title' ) ?>><?= atomic_text( 'charity_step1_title', $S['charity_step1_title']['text'] ) ?></h3>
        <?= atomic_text( 'charity_step1_body', $S['charity_step1_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">02</span>
      <div<?= atomic_attrs( 'charity_step2_body' ) ?>>
        <h3<?= atomic_attrs( 'charity_step2_title' ) ?>><?= atomic_text( 'charity_step2_title', $S['charity_step2_title']['text'] ) ?></h3>
        <?= atomic_text( 'charity_step2_body', $S['charity_step2_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">03</span>
      <div<?= atomic_attrs( 'charity_step3_body' ) ?>>
        <h3<?= atomic_attrs( 'charity_step3_title' ) ?>><?= atomic_text( 'charity_step3_title', $S['charity_step3_title']['text'] ) ?></h3>
        <?= atomic_text( 'charity_step3_body', $S['charity_step3_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <span class="pillar__no">04</span>
      <div<?= atomic_attrs( 'charity_step4_body' ) ?>>
        <h3<?= atomic_attrs( 'charity_step4_title' ) ?>><?= atomic_text( 'charity_step4_title', $S['charity_step4_title']['text'] ) ?></h3>
        <?= atomic_text( 'charity_step4_body', $S['charity_step4_body']['text'] ) ?>
      </div>
    </div>
  </div>
</section>

<!-- ============================== THE QUIET CALL ========================= -->
<section class="section wrap">
  <div class="maxw-narrow" data-reveal>
    <blockquote class="pull">
      By participating in the business, you help change lives — without writing a single donation.
      <cite>The Betel Energy principle</cite>
    </blockquote>
    <div class="prose mt-4"<?= atomic_attrs( 'charity_call_body' ) ?>>
      <?= atomic_text( 'charity_call_body', $S['charity_call_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ===================== MISSION POINTER (WHY vs HOW) ==================== -->
<section class="section section--line wrap">
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div data-reveal>
      <span class="eyebrow">09 / Mission &amp; Values</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'charity_mission_h2' ) ?>><?= atomic_text( 'charity_mission_h2', $S['charity_mission_h2']['text'] ) ?></h2>
      <p class="lead dim mt-3 measure"<?= atomic_attrs( 'charity_mission_lead' ) ?>><?= atomic_text( 'charity_mission_lead', $S['charity_mission_lead']['text'] ) ?></p>
    </div>
    <div class="panel" data-reveal>
      <iconify-icon class="teaser__icon" icon="ph:compass"></iconify-icon>
      <h3 class="h3 mt-2"<?= atomic_attrs( 'charity_mission_card_h3' ) ?>><?= atomic_text( 'charity_mission_card_h3', $S['charity_mission_card_h3']['text'] ) ?></h3>
      <div class="dim mt-2"<?= atomic_attrs( 'charity_mission_card_body' ) ?>><?= atomic_text( 'charity_mission_card_body', $S['charity_mission_card_body']['text'] ) ?></div>
      <a class="link-arrow mt-3" href="/mission/">Read our mission &amp; values <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
    </div>
  </div>
</section>

<!-- ============================== QUIET INVITATION ======================= -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'charity_invite_h2' ) ?>><?= atomic_text( 'charity_invite_h2', $S['charity_invite_h2']['text'] ) ?></h2>
  <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'charity_invite_lead' ) ?>><?= atomic_text( 'charity_invite_lead', $S['charity_invite_lead']['text'] ) ?></p>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
