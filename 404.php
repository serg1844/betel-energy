<?php
/**
 * 404 template for Hello Elementor Child.
 *
 * Short-circuits theme's default 404 rendering so Elementor Pro's
 * Theme Builder templates (header + 404 content + footer) drive the
 * page. Based on the `elementor_header_footer.php` template from the
 * Hello Elementor parent.
 */

get_header();

// Elementor Pro's Theme Builder registers a Document for the 404 URL
// based on conditions. If present, render it; otherwise fall back to
// a minimal built-in message.
if ( class_exists( 'ElementorPro\\Modules\\ThemeBuilder\\Module' ) ) {
	$location_manager = \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_locations_manager();
	if ( ! $location_manager->do_location( 'single' ) ) {
		?>
		<section class="hero" style="min-height:70vh;display:flex;align-items:center">
			<div class="hero-in" style="text-align:center">
				<h1 class="h1">404</h1>
				<p class="hero-sub">Сторінку не знайдено.</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn solid">Повернутись на головну</a>
			</div>
		</section>
		<?php
	}
}

get_footer();
