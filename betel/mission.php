<?php
/**
 * Betel — Mission page render partial (slot-enabled). REFERENCE IMPLEMENTATION.
 *
 * Rendered by tpl-betel.php when betel/mission.php exists (precedence over .html).
 * Pattern for every betel page:
 *   1. set $betel_active, include _chrome-header.php
 *   2. $S = include _slots/<slug>.php  (single source: text + seed spec)
 *   3. reproduce the original <main> 1:1, paths root-absolute (/foo/, /assets/),
 *      wrapping editable copy in atomic_text('key', $S['key']['text']).
 *      Headings: real tag + atomic_attrs() for click-to-edit.
 *      Prose (with <strong>/<a> or multi-<p>): let the text-editor own its <p>(s);
 *      put atomic_attrs() on the nearest container.
 *   4. include _chrome-footer.php
 */
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'about';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/mission.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap bg-earth">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>›</span><a href="/about/">About Us</a><span>›</span>Our Mission &amp; Values
  </nav>
  <span class="eyebrow">09 / Our Mission &amp; Values</span>
  <h1 class="h1"<?= atomic_attrs( 'mission_h1' ) ?>><?= atomic_text( 'mission_h1', $S['mission_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'mission_lead' ) ?>><?= atomic_text( 'mission_lead', $S['mission_lead']['text'] ) ?></p>
</section>

<!-- ============================ INTRO PROSE ============================== -->
<section class="section section--tight wrap" data-reveal>
  <div class="prose"<?= atomic_attrs( 'mission_intro' ) ?>>
    <?= atomic_text( 'mission_intro', $S['mission_intro']['text'] ) ?>
  </div>
</section>

<!-- ============================ THE THREE VALUES ========================= -->
<section class="section section--line wrap" data-reveal>
  <div class="mb-4">
    <span class="eyebrow">The Foundation</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'mission_found_h2' ) ?>><?= atomic_text( 'mission_found_h2', $S['mission_found_h2']['text'] ) ?></h2>
  </div>
  <div data-reveal-stagger>
    <div class="pillar">
      <div class="pillar__no">01</div>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'mission_p1_title' ) ?>><?= atomic_text( 'mission_p1_title', $S['mission_p1_title']['text'] ) ?></h3>
        <?= atomic_text( 'mission_p1_body', $S['mission_p1_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <div class="pillar__no">02</div>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'mission_p2_title' ) ?>><?= atomic_text( 'mission_p2_title', $S['mission_p2_title']['text'] ) ?></h3>
        <?= atomic_text( 'mission_p2_body', $S['mission_p2_body']['text'] ) ?>
      </div>
    </div>
    <div class="pillar">
      <div class="pillar__no">03</div>
      <div>
        <h3 class="h3"<?= atomic_attrs( 'mission_p3_title' ) ?>><?= atomic_text( 'mission_p3_title', $S['mission_p3_title']['text'] ) ?></h3>
        <?= atomic_text( 'mission_p3_body', $S['mission_p3_body']['text'] ) ?>
      </div>
    </div>
  </div>
</section>

<!-- ============================ SOCIAL MISSION =========================== -->
<section class="section section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">The Core</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'mission_core_h2' ) ?>><?= atomic_text( 'mission_core_h2', $S['mission_core_h2']['text'] ) ?></h2>
      <div class="prose mt-3"<?= atomic_attrs( 'mission_core_body' ) ?>>
        <?= atomic_text( 'mission_core_body', $S['mission_core_body']['text'] ) ?>
      </div>
    </div>
    <div class="grid" style="gap:2rem" data-reveal-stagger>
      <div class="stat">
        <div class="stat__num"><b>50–80%</b></div>
        <div class="stat__label">of net profit committed to charitable work</div>
      </div>
      <div class="stat">
        <div class="stat__num">Purpose-first</div>
        <div class="stat__label">the mission precedes the margin</div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ PROFIT PHILOSOPHY ======================== -->
<section class="section wrap wrap--narrow" data-reveal>
  <span class="eyebrow">The Philosophy</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'mission_phil_h2' ) ?>><?= atomic_text( 'mission_phil_h2', $S['mission_phil_h2']['text'] ) ?></h2>
  <div class="prose mt-3"<?= atomic_attrs( 'mission_phil_body' ) ?>>
    <?= atomic_text( 'mission_phil_body', $S['mission_phil_body']['text'] ) ?>
  </div>
</section>

<!-- ============================ POINTER TO CHARITY ======================= -->
<section class="section section--tight wrap wrap--narrow" data-reveal>
  <div class="panel">
    <span class="eyebrow eyebrow--muted">Where to go next</span>
    <p class="lead mt-3">This page is the <strong>why</strong> — the values and conviction behind the work. To see the <strong>how</strong> — where the funds go, the partners who deliver the projects, and the reach across more than 130 countries — visit the Charity page.</p>
    <a class="link-arrow mt-3" href="/charity/">Our charitable impact <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
  </div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
