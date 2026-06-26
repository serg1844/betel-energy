<?php
/**
 * Betel — canonical site chrome: footer + Elementor shadow content + scripts.
 * Shared by every betel/<slug>.php partial (include at the very end).
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!-- ============================ FOOTER (canonical) ======================== -->
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="/">
          <svg class="brand__mark" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect x="1" y="1" width="30" height="30" rx="7" stroke="#43cbf4" stroke-opacity=".5"/>
            <path d="M16 6 L25 16 L16 26 L7 16 Z" stroke="#43cbf4" stroke-width="1.4"/>
            <path d="M16 11 L20 16 L16 21 L12 16 Z" fill="#43cbf4"/>
          </svg>
          <span><span class="brand__name">Betel<b> Energy</b></span><span class="brand__sub">Oil &middot; Trade &middot; Charity</span></span>
        </a>
        <p>International wholesale petroleum-products trading, conducted on biblical principles — with the majority of profit directed to charitable work worldwide.</p>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <a href="/about/">About Us</a>
        <a href="/mission/">Mission &amp; Values</a>
        <a href="/story/">The Story</a>
        <a href="/charity/">Charity</a>
      </div>
      <div class="footer-col">
        <h4>Business</h4>
        <a href="/offer/">What We Offer</a>
        <a href="/products/">Products</a>
        <a href="/operate/">How We Operate</a>
        <a href="/careful-trader/">"Careful Trader" Approach</a>
      </div>
      <div class="footer-col">
        <h4>Partnership</h4>
        <a href="/why-us/">Why Choose Us</a>
        <a href="/partners/">Our Partners</a>
        <a href="/synergy/">Synergic Partnerships</a>
        <a href="/contact/">Contact</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <span data-year>2026</span> Betel Energy LLC. Registered June 2019. All rights reserved.</p>
      <div class="links">
        <a href="/legal/">Legal Disclaimer</a>
        <a href="/contact/">Get in touch</a>
      </div>
    </div>
  </div>
</footer>

<?php /* Free Elementor zone + slot-store: anything the client adds in Elementor
         beyond the named slots renders here; the slot-store container is hidden.
         Also Elementor's required content-area anchor (the_content). */ ?>
<style id="betel-free-css">
.betel-free{padding:0}
.betel-free .betel-slot-store{display:none!important}
.betel-free:has(.elementor-widget:not([class*="slot-"])),
.betel-free:has(.e-con:not(.betel-slot-store)){padding-block:clamp(2.5rem,6vw,6rem)}
.betel-free>.elementor{max-width:1180px;margin-inline:auto;padding-inline:clamp(1.25rem,4vw,2.5rem)}
.betel-free{color:var(--text-soft,#aeb7c2)}
.betel-free h1,.betel-free h2,.betel-free h3,.betel-free h4{color:var(--head,#f2f5f8)}
.betel-free a:not(.elementor-button){color:#43cbf4}
</style>
<?php if ( ! get_post_meta( get_queried_object_id(), "_betel_native", true ) ) : /* free-zone only for slot pages; native pages render the_content() in <main> */ ?>
<section class="betel-free">
<?php
if ( have_posts() ) {
	while ( have_posts() ) { the_post(); the_content(); }
}
?>
</section>
<?php endif; ?>

<?php $betel_is_native = get_post_meta( get_queried_object_id(), '_betel_native', true ); ?>
<?php if ( $betel_is_native ) : /* converted/native pages: no canvas/GSAP, so skip betel.js
   (it errors on the foreign DOM and leaves nav dropdowns stuck open). Drive the
   header dropdowns + mobile drawer with pure CSS :hover/:focus instead. */ ?>
<style id="betel-native-nav">
.nav__item .nav__panel{opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .25s,transform .25s,visibility .25s;}
.nav__item:hover .nav__panel,.nav__item:focus-within .nav__panel{opacity:1;visibility:visible;transform:none;}
</style>
<?php else : ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="/assets/js/betel.js"></script>
<?php endif; ?>
