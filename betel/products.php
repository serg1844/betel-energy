<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'offer';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/products.php';
?>
<main>
<!-- ============================ PAGE HERO ================================= -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span><a href="/offer/">What We Offer</a><span>&rsaquo;</span>Products
  </nav>
  <span class="eyebrow">12 / Products</span>
  <h1 class="h1"<?= atomic_attrs( 'products_h1' ) ?>><?= atomic_text( 'products_h1', $S['products_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'products_lead' ) ?>><?= atomic_text( 'products_lead', $S['products_lead']['text'] ) ?></p>
</section>

<!-- ============================ INTRO PROSE =============================== -->
<section class="section section--tight wrap">
  <div class="prose" data-reveal<?= atomic_attrs( 'products_intro' ) ?>>
    <?= atomic_text( 'products_intro', $S['products_intro']['text'] ) ?>
  </div>
</section>

<!-- ============================ SPEC TABLE =============================== -->
<section class="section section--line wrap" data-reveal>
  <div class="mb-4">
    <span class="eyebrow">Specification</span>
    <h2 class="h2 mt-3 measure"<?= atomic_attrs( 'products_spec_h2' ) ?>><?= atomic_text( 'products_spec_h2', $S['products_spec_h2']['text'] ) ?></h2>
    <p class="lead dim mt-2 measure"<?= atomic_attrs( 'products_spec_lead' ) ?>><?= atomic_text( 'products_spec_lead', $S['products_spec_lead']['text'] ) ?></p>
  </div>

  <div style="overflow-x:auto">
    <table class="spec">
      <thead>
        <tr>
          <th scope="col">Product</th>
          <th scope="col">Grade / Specification</th>
          <th scope="col">Origin</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Crude oil</td>
          <td>WTI - West Texas Intermediate, light sweet crude</td>
          <td><span class="tag">United States</span></td>
        </tr>
        <tr>
          <td>Diesel</td>
          <td>ULSD - Ultra-Low-Sulphur Diesel</td>
          <td><span class="tag">United States</span></td>
        </tr>
        <tr>
          <td>Jet fuel</td>
          <td>Jet A1 - aviation turbine fuel</td>
          <td><span class="tag">United States</span></td>
        </tr>
        <tr>
          <td>Aviation kerosene</td>
          <td>JP54 / Colonial Grade 54 (or A1)</td>
          <td><span class="tag">Russia</span></td>
        </tr>
        <tr>
          <td>Gasoil</td>
          <td>EN590 / 0.02 / AGO - Automotive Gas Oil</td>
          <td><span class="tag">Russia</span></td>
        </tr>
        <tr>
          <td>Fuel oils</td>
          <td>Heavy fuel oil grades</td>
          <td><span class="tag">Russia</span></td>
        </tr>
        <tr>
          <td>Crude oil</td>
          <td>REBCO - Russian Export Blend Crude Oil</td>
          <td><span class="tag">Russia</span></td>
        </tr>
        <tr>
          <td>Crude oil</td>
          <td>ESPO - Eastern Siberia&ndash;Pacific Ocean crude</td>
          <td><span class="tag">Russia</span></td>
        </tr>
        <tr>
          <td>Crude oil</td>
          <td>Various light crude grades</td>
          <td><span class="tag">Middle East</span></td>
        </tr>
        <tr>
          <td>Crude oil</td>
          <td>BLCO - Bonny Light Crude Oil</td>
          <td><span class="tag">Africa</span></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="disclaimer mt-4">
    <b>Availability is subject to verified Title Holder allocation.</b> Grades, volumes and delivery terms are confirmed on a per-transaction basis once allocation is secured from the relevant seller. This table is a representative summary, not an offer, a price quotation, or a guarantee of supply. We also source through other well-established suppliers, including <b>Petronas</b>, <b>BP</b> and <b>Total</b>, among others.
  </div>
</section>

<!-- ============================ SOURCING NOTE ============================= -->
<section class="section section--line wrap" data-reveal>
  <div class="grid grid--2" style="align-items:center; gap:clamp(2rem,5vw,5rem)">
    <div>
      <span class="eyebrow">Sourcing</span>
      <h2 class="h2 mt-3"<?= atomic_attrs( 'products_sourcing_h2' ) ?>><?= atomic_text( 'products_sourcing_h2', $S['products_sourcing_h2']['text'] ) ?></h2>
      <p class="lead dim mt-3 measure"<?= atomic_attrs( 'products_sourcing_lead' ) ?>><?= atomic_text( 'products_sourcing_lead', $S['products_sourcing_lead']['text'] ) ?></p>
      <a class="link-arrow mt-3" href="/partners/">Meet our partner sellers <iconify-icon icon="ph:arrow-right"></iconify-icon></a>
    </div>
    <div class="grid" style="gap:1.7rem" data-reveal-stagger>
      <div class="pillar" style="border-top:none; padding-top:0">
        <span class="pillar__no">01</span>
        <div>
          <h3<?= atomic_attrs( 'products_pillar1_title' ) ?>><?= atomic_text( 'products_pillar1_title', $S['products_pillar1_title']['text'] ) ?></h3>
          <?= atomic_text( 'products_pillar1_body', $S['products_pillar1_body']['text'] ) ?>
        </div>
      </div>
      <div class="pillar">
        <span class="pillar__no">02</span>
        <div>
          <h3<?= atomic_attrs( 'products_pillar2_title' ) ?>><?= atomic_text( 'products_pillar2_title', $S['products_pillar2_title']['text'] ) ?></h3>
          <?= atomic_text( 'products_pillar2_body', $S['products_pillar2_body']['text'] ) ?>
        </div>
      </div>
      <div class="pillar">
        <span class="pillar__no">03</span>
        <div>
          <h3<?= atomic_attrs( 'products_pillar3_title' ) ?>><?= atomic_text( 'products_pillar3_title', $S['products_pillar3_title']['text'] ) ?></h3>
          <?= atomic_text( 'products_pillar3_body', $S['products_pillar3_body']['text'] ) ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================ QUIET INVITATION ========================== -->
<section class="section wrap wrap--narrow center" data-reveal>
  <span class="eyebrow eyebrow--plain" style="justify-content:center">Next step</span>
  <h2 class="h2 mt-3"<?= atomic_attrs( 'products_invite_h2' ) ?>><?= atomic_text( 'products_invite_h2', $S['products_invite_h2']['text'] ) ?></h2>
  <div class="lead dim mt-3 maxw-narrow"<?= atomic_attrs( 'products_invite_body' ) ?>>
    <?= atomic_text( 'products_invite_body', $S['products_invite_body']['text'] ) ?>
  </div>
  <div class="mt-4"><a class="btn btn--primary" href="/contact/">Enquire about a product <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
