<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'partnership';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/synergy.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/why-us/">Partnership</a><span>&rsaquo;</span>Synergic Partnerships
  </nav>
  <span class="eyebrow">06 / Partnership</span>
  <h1 class="h1"<?= atomic_attrs( 'synergy_h1' ) ?>><?= atomic_text( 'synergy_h1', $S['synergy_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'synergy_lead' ) ?>><?= atomic_text( 'synergy_lead', $S['synergy_lead']['text'] ) ?></p>
</section>

<!-- ============================ I. PARTNERSHIP FOR SUCCESS =============== -->
<section class="section section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">I / Foundation</span>
      <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'synergy_found_h2' ) ?>><?= atomic_text( 'synergy_found_h2', $S['synergy_found_h2']['text'] ) ?></h2>
    </div>
    <div class="prose"<?= atomic_attrs( 'synergy_found_body' ) ?>>
      <?= atomic_text( 'synergy_found_body', $S['synergy_found_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================ II. SYNERGY WITH PARTNERS ================ -->
<section class="section section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">II / In Practice</span>
      <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'synergy_practice_h2' ) ?>><?= atomic_text( 'synergy_practice_h2', $S['synergy_practice_h2']['text'] ) ?></h2>
      <p class="lead dim mt-3 measure"<?= atomic_attrs( 'synergy_practice_lead' ) ?>><?= atomic_text( 'synergy_practice_lead', $S['synergy_practice_lead']['text'] ) ?></p>
    </div>
    <div class="prose"<?= atomic_attrs( 'synergy_practice_body' ) ?>>
      <?= atomic_text( 'synergy_practice_body', $S['synergy_practice_body']['text'] ) ?>
    </div>
  </div>
</section>

<!-- ============================ PULL QUOTE =============================== -->
<section class="section--tight wrap wrap--narrow" data-reveal>
  <blockquote class="pull">
    Growth is never by mere chance; it is the result of forces working together — this is what makes us stronger.
    <cite>Betel Energy</cite>
  </blockquote>
</section>

<!-- ============================ CROSS-LINKS ============================== -->
<section class="section section--line wrap" data-reveal>
  <div class="mb-4">
    <span class="eyebrow">Continue</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'synergy_continue_h2' ) ?>><?= atomic_text( 'synergy_continue_h2', $S['synergy_continue_h2']['text'] ) ?></h2>
  </div>
  <div class="grid grid--3" data-reveal-stagger>
    <a class="teaser" href="/partners/">
      <iconify-icon class="teaser__icon" icon="ph:users-three"></iconify-icon>
      <span class="teaser__idx">05</span>
      <h3>Our Partners</h3>
      <p>The reliable sellers, buyers, refiners and trade specialists whose combined strengths we draw upon.</p>
      <span class="link-arrow">Meet our partners <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/why-us/">
      <iconify-icon class="teaser__icon" icon="ph:handshake"></iconify-icon>
      <span class="teaser__idx">08</span>
      <h3>Why Choose Us</h3>
      <p>Concrete reasons to build a long-term, mutually beneficial business relationship together.</p>
      <span class="link-arrow">See the advantages <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
    <a class="teaser" href="/operate/">
      <iconify-icon class="teaser__icon" icon="ph:shield-check"></iconify-icon>
      <span class="teaser__idx">04</span>
      <h3>How We Operate</h3>
      <p>The lawful, transparent procedures that turn collaboration into dependable, source-to-port delivery.</p>
      <span class="link-arrow">Read more <iconify-icon icon="ph:arrow-right"></iconify-icon></span>
    </a>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================= -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Get in touch</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'synergy_invite_h2' ) ?>><?= atomic_text( 'synergy_invite_h2', $S['synergy_invite_h2']['text'] ) ?></h2>
  <p class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'synergy_invite_lead' ) ?>><?= atomic_text( 'synergy_invite_lead', $S['synergy_invite_lead']['text'] ) ?></p>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Contact Betel Energy <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
