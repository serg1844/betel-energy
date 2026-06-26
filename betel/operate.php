<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'operate';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/operate.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/operate/">How We Operate</a><span>&rsaquo;</span>How We Operate
  </nav>
  <span class="eyebrow">04 / How We Operate</span>
  <h1 class="h1"<?= atomic_attrs( 'operate_h1' ) ?>><?= atomic_text( 'operate_h1', $S['operate_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'operate_lead' ) ?>><?= atomic_text( 'operate_lead', $S['operate_lead']['text'] ) ?></p>
</section>

<!-- ============================ THREE CORE PRIORITIES ===================== -->
<section class="section section--tight section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">A / Core Priorities</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'operate_core_h2' ) ?>><?= atomic_text( 'operate_core_h2', $S['operate_core_h2']['text'] ) ?></h2>
    </div>
    <div class="prose"<?= atomic_attrs( 'operate_core_body' ) ?>>
      <?= atomic_text( 'operate_core_body', $S['operate_core_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================ INDEXED PRIORITY PILLARS ================== -->
<section class="section--tight wrap" data-reveal>
  <div class="grid grid--3" data-reveal-stagger>
    <div class="pillar" style="border-top:none">
      <span class="pillar__no">01</span>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'operate_pillar1_title' ) ?>><?= atomic_text( 'operate_pillar1_title', $S['operate_pillar1_title']['text'] ) ?></h3>
        <?= atomic_text( 'operate_pillar1_body', $S['operate_pillar1_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar" style="border-top:none">
      <span class="pillar__no">02</span>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'operate_pillar2_title' ) ?>><?= atomic_text( 'operate_pillar2_title', $S['operate_pillar2_title']['text'] ) ?></h3>
        <?= atomic_text( 'operate_pillar2_body', $S['operate_pillar2_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar" style="border-top:none">
      <span class="pillar__no">03</span>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'operate_pillar3_title' ) ?>><?= atomic_text( 'operate_pillar3_title', $S['operate_pillar3_title']['text'] ) ?></h3>
        <?= atomic_text( 'operate_pillar3_body', $S['operate_pillar3_body']['text'] ) ?>
      </div>
    </div>
  </div>
</section>

<!-- ============================ PROCEDURES (TABS) ========================= -->
<section class="section section--line wrap" data-reveal>
  <div class="mb-4">
    <span class="eyebrow">B / The Procedures</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'operate_proc_h2' ) ?>><?= atomic_text( 'operate_proc_h2', $S['operate_proc_h2']['text'] ) ?></h2>
    <p class="lead dim mt-2 measure"<?= atomic_attrs( 'operate_proc_lead' ) ?>><?= atomic_text( 'operate_proc_lead', $S['operate_proc_lead']['text'] ) ?></p>
  </div>

  <div class="tabs">
    <div class="tabs__nav" role="tablist">
      <button class="tabs__btn is-active" data-tab="lawful" role="tab" aria-selected="true">I &middot; Lawful procedures</button>
      <button class="tabs__btn" data-tab="transparent" role="tab" aria-selected="false">II &middot; Transparent procedures</button>
    </div>

    <div class="tabs__panel is-active" id="lawful" data-tab-panel="lawful" role="tabpanel">
      <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,4rem)">
        <div>
          <span class="eyebrow eyebrow--muted">I / Lawful procedures, commonly accepted standards</span>
          <h3 class="h3 mt-3"<?= atomic_attrs( 'operate_lawful_h3' ) ?>><?= atomic_text( 'operate_lawful_h3', $S['operate_lawful_h3']['text'] ) ?></h3>
        </div>
        <div class="prose"<?= atomic_attrs( 'operate_lawful_body' ) ?>>
          <?= atomic_text( 'operate_lawful_body', $S['operate_lawful_body']['text'] ) ?>
        </div>
      </div>
    </div>

    <div class="tabs__panel" id="transparent" data-tab-panel="transparent" role="tabpanel">
      <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,4rem)">
        <div>
          <span class="eyebrow eyebrow--muted">II / Transparent and specific procedures</span>
          <h3 class="h3 mt-3"<?= atomic_attrs( 'operate_transparent_h3' ) ?>><?= atomic_text( 'operate_transparent_h3', $S['operate_transparent_h3']['text'] ) ?></h3>
          <p class="dim mt-3">
            <span class="tag">UCP600</span>
            <span class="tag" style="margin-left:.4rem">UCR522</span>
            <span class="tag" style="margin-left:.4rem">INCOTERMS&reg; 2010</span>
            <span class="tag" style="margin-left:.4rem">URPIB</span>
          </p>
        </div>
        <div class="prose"<?= atomic_attrs( 'operate_transparent_body' ) ?>>
          <?= atomic_text( 'operate_transparent_body', $S['operate_transparent_body']['text'] ) ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ DISCLAIMER + CROSS-LINK =================== -->
<section class="section section--tight section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">C / Where this leads</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'operate_leads_h2' ) ?>><?= atomic_text( 'operate_leads_h2', $S['operate_leads_h2']['text'] ) ?></h2>
      <p class="lead dim mt-3 measure"<?= atomic_attrs( 'operate_leads_lead' ) ?>><?= atomic_text( 'operate_leads_lead', $S['operate_leads_lead']['text'] ) ?></p>
      <p class="mt-4">
        <a class="link-arrow" href="/careful-trader/">The "Careful Trader" approach <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
      </p>
      <p class="mt-2">
        <a class="link-arrow" href="/offer/">What we offer investors <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
      </p>
    </div>
    <div class="disclaimer" data-reveal>
      <b>A note on the information presented.</b> The procedures and standards described here are presented for informational purposes. Specific business conditions and operational arrangements may evolve over time and are confirmed in writing on a per-transaction basis. See our <a href="/legal/" style="color:inherit;text-decoration:underline">Legal Disclaimer</a> for the full statement.
    </div>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'operate_invite_h2' ) ?>><?= atomic_text( 'operate_invite_h2', $S['operate_invite_h2']['text'] ) ?></h2>
  <div class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'operate_invite_body' ) ?>>
    <?= atomic_text( 'operate_invite_body', $S['operate_invite_body']['text'] ) ?>
  </div>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
