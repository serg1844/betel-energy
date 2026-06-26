<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'about';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/story.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap bg-port" data-reveal>
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/about/">About Us</a><span>&rsaquo;</span>The Story
  </nav>
  <span class="eyebrow">11 / The Story</span>
  <h1 class="h1"<?= atomic_attrs( 'story_h1' ) ?>><?= atomic_text( 'story_h1', $S['story_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'story_lead' ) ?>><?= atomic_text( 'story_lead', $S['story_lead']['text'] ) ?></p>
</section>

<!-- ============================ NARRATIVE BODY =========================== -->
<section class="section section--line wrap wrap--narrow" data-reveal>
  <div class="prose">

    <h2 class="h2"<?= atomic_attrs( 'story_s1_h2' ) ?>><?= atomic_text( 'story_s1_h2', $S['story_s1_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'story_s1_body' ) ?>><?= atomic_text( 'story_s1_body', $S['story_s1_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'story_s2_h2' ) ?>><?= atomic_text( 'story_s2_h2', $S['story_s2_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'story_s2_body' ) ?>><?= atomic_text( 'story_s2_body', $S['story_s2_body']['text'] ) ?></div>

    <div class="pull mt-4 mb-4"<?= atomic_attrs( 'story_pull' ) ?>>
      <?= atomic_text( 'story_pull', $S['story_pull']['text'] ) ?>
      <cite>Betel Energy - the founding intent</cite>
    </div>

    <h2 class="h2"<?= atomic_attrs( 'story_s3_h2' ) ?>><?= atomic_text( 'story_s3_h2', $S['story_s3_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'story_s3_body' ) ?>><?= atomic_text( 'story_s3_body', $S['story_s3_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'story_s4_h2' ) ?>><?= atomic_text( 'story_s4_h2', $S['story_s4_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'story_s4_body' ) ?>><?= atomic_text( 'story_s4_body', $S['story_s4_body']['text'] ) ?></div>

    <h2 class="h2"<?= atomic_attrs( 'story_s5_h2' ) ?>><?= atomic_text( 'story_s5_h2', $S['story_s5_h2']['text'] ) ?></h2>
    <div<?= atomic_attrs( 'story_s5_body' ) ?>><?= atomic_text( 'story_s5_body', $S['story_s5_body']['text'] ) ?></div>

    <div class="mt-6" style="display:flex; flex-wrap:wrap; gap:1rem">
      <a class="btn btn--primary" href="/charity/">The charity mission <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a>
      <a class="btn btn--ghost" href="/mission/">Our mission &amp; values</a>
    </div>

  </div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
