<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = '';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/legal.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap wrap--narrow">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span>Legal<span>&rsaquo;</span>Legal Disclaimer
  </nav>
  <span class="eyebrow">14 / Legal</span>
  <h1 class="h1"<?= atomic_attrs( 'legal_h1' ) ?>><?= atomic_text( 'legal_h1', $S['legal_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'legal_lead' ) ?>><?= atomic_text( 'legal_lead', $S['legal_lead']['text'] ) ?></p>
</section>

<!-- ============================ CALLOUT + CLAUSES ========================= -->
<section class="section section--tight wrap wrap--narrow">

  <div class="disclaimer" data-reveal<?= atomic_attrs( 'legal_callout' ) ?>>
    <?= atomic_text( 'legal_callout', $S['legal_callout']['text'] ) ?>
  </div>

  <div class="prose mt-6" data-reveal>
    <div<?= atomic_attrs( 'legal_intro' ) ?>><?= atomic_text( 'legal_intro', $S['legal_intro']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c1_h2' ) ?>><?= atomic_text( 'legal_c1_h2', $S['legal_c1_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c1_body' ) ?>><?= atomic_text( 'legal_c1_body', $S['legal_c1_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c2_h2' ) ?>><?= atomic_text( 'legal_c2_h2', $S['legal_c2_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c2_body' ) ?>><?= atomic_text( 'legal_c2_body', $S['legal_c2_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c3_h2' ) ?>><?= atomic_text( 'legal_c3_h2', $S['legal_c3_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c3_body' ) ?>><?= atomic_text( 'legal_c3_body', $S['legal_c3_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c4_h2' ) ?>><?= atomic_text( 'legal_c4_h2', $S['legal_c4_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c4_body' ) ?>><?= atomic_text( 'legal_c4_body', $S['legal_c4_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c5_h2' ) ?>><?= atomic_text( 'legal_c5_h2', $S['legal_c5_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c5_body' ) ?>><?= atomic_text( 'legal_c5_body', $S['legal_c5_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'legal_c6_h2' ) ?>><?= atomic_text( 'legal_c6_h2', $S['legal_c6_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'legal_c6_body' ) ?>><?= atomic_text( 'legal_c6_body', $S['legal_c6_body']['text'] ) ?></div>
  </div>

  <p class="dim mt-6" data-reveal style="font-size:var(--step--2)"<?= atomic_attrs( 'legal_footnote' ) ?>><?= atomic_text( 'legal_footnote', $S['legal_footnote']['text'] ) ?></p>

</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
