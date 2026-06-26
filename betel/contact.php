<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$betel_active = 'contact';
include __DIR__ . '/_chrome-header.php';
$S = include __DIR__ . '/_slots/contact.php';
?>
<main>
<!-- ============================== PAGE HERO =============================== -->
<section class="page-hero wrap">
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/">Home</a><span>&rsaquo;</span>Contact
  </nav>
  <span class="eyebrow">13 / CONTACT</span>
  <h1 class="h1"<?= atomic_attrs( 'contact_h1' ) ?>><?= atomic_text( 'contact_h1', $S['contact_h1']['text'] ) ?></h1>
  <p class="lead"<?= atomic_attrs( 'contact_lead' ) ?>><?= atomic_text( 'contact_lead', $S['contact_lead']['text'] ) ?></p>
</section>

<!-- ============================ CONTACT BODY ============================= -->
<section class="section section--tight wrap">
  <div class="grid grid--2" style="align-items:start; gap:clamp(2rem,5vw,5rem)">

    <!-- LEFT — invitation + contact details -->
    <div data-reveal>
      <div class="prose"<?= atomic_attrs( 'contact_intro_body' ) ?>>
        <span class="eyebrow eyebrow--muted">A conversation, not a pitch</span>
        <h2 class="h2 mt-2"<?= atomic_attrs( 'contact_intro_h2' ) ?>><?= atomic_text( 'contact_intro_h2', $S['contact_intro_h2']['text'] ) ?></h2>
        <?= atomic_text( 'contact_intro_body', $S['contact_intro_body']['text'] ) ?>
      </div>

      <!-- contact details — simple labelled lines -->
      <div class="panel mt-4">
        <span class="eyebrow eyebrow--muted">Direct contact</span>
        <ul class="flow mt-3">
          <li class="stat" style="padding-left:1.4rem">
            <span class="stat__label" style="margin-top:0"><iconify-icon icon="ph:envelope-simple"></iconify-icon> Email</span>
            <div class="h4 mt-1"><a href="mailto:info@betelenergy.com" style="color:inherit">info@betelenergy.com</a></div>
            <p class="dim" style="font-size:var(--step--2)">Placeholder address — to be replaced before launch.</p>
          </li>
          <li class="stat mt-3" style="padding-left:1.4rem">
            <span class="stat__label" style="margin-top:0"><iconify-icon icon="ph:phone"></iconify-icon> Phone</span>
            <div class="h4 mt-1">+ &nbsp;[ to be provided ]</div>
            <p class="dim" style="font-size:var(--step--2)">Placeholder number — to be replaced before launch.</p>
          </li>
          <li class="stat mt-3" style="padding-left:1.4rem">
            <span class="stat__label" style="margin-top:0"><iconify-icon icon="ph:clock"></iconify-icon> Response</span>
            <div class="h4 mt-1">Within two business days</div>
            <p class="dim" style="font-size:var(--step--2)">Correspondence is handled personally, not by an automated queue.</p>
          </li>
        </ul>
      </div>
    </div>

    <!-- RIGHT — contact form -->
    <div data-reveal>
      <div class="panel">
        <span class="eyebrow eyebrow--muted">Send a message</span>
        <h3 class="h3 mt-2 mb-3"<?= atomic_attrs( 'contact_form_h3' ) ?>><?= atomic_text( 'contact_form_h3', $S['contact_form_h3']['text'] ) ?></h3>
        <form action="#" method="post" novalidate>
          <div class="field">
            <label for="cf-name">Name</label>
            <input type="text" id="cf-name" name="name" autocomplete="name" placeholder="Your full name">
          </div>
          <div class="field">
            <label for="cf-email">Email</label>
            <input type="email" id="cf-email" name="email" autocomplete="email" placeholder="you@example.com">
          </div>
          <div class="field">
            <label for="cf-company">Company / Fund</label>
            <input type="text" id="cf-company" name="company" autocomplete="organization" placeholder="Organisation you represent">
          </div>
          <div class="field">
            <label for="cf-capital">Approximate capital range</label>
            <select id="cf-capital" name="capital">
              <option value="">Prefer not to say</option>
              <option value="below-30m">Below $30M</option>
              <option value="30m-100m">$30M – $100M</option>
              <option value="100m-plus">$100M+</option>
            </select>
          </div>
          <div class="field">
            <label for="cf-message">Message</label>
            <textarea id="cf-message" name="message" placeholder="A few words on what you would like to discuss."></textarea>
          </div>
          <button type="submit" class="btn btn--primary">
            Send message <iconify-icon icon="ph:paper-plane-tilt"></iconify-icon>
          </button>
        </form>
      </div>
      <div class="disclaimer mt-3">
        <b>Prototype form.</b> This page is a working draft; the form is not yet connected to a mailbox and the contact details above are placeholders awaiting final values. For now, please reach us at the email address listed.
      </div>
    </div>

  </div>
</section>
</main>
<?php include __DIR__ . '/_chrome-footer.php'; ?>
