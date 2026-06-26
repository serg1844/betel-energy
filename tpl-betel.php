<?php
/* Template Name: Betel — Static Render */
if ( ! defined( 'ABSPATH' ) ) exit;

$qid = get_queried_object_id();

/* ---- NATIVE branch: full Elementor body inside betel chrome ----------------
   Pages flagged _betel_native render header + the_content() (the page built
   natively in Elementor, betel-skinned) + footer. No static slot design. */
if ( $qid && get_post_meta( $qid, '_betel_native', true ) ) {
	$nslug  = get_post_field( 'post_name', $qid );
	$secmap = array(
		'about' => 'about', 'story' => 'about', 'offer' => 'offer', 'products' => 'offer',
		'operate' => 'operate', 'careful-trader' => 'operate', 'why-us' => 'partnership',
		'partners' => 'partnership', 'synergy' => 'partnership', 'contact' => 'contact', 'legal' => '',
	);
	$betel_active = isset( $secmap[ $nslug ] ) ? $secmap[ $nslug ] : '';
	?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'betel-native-page' ); ?>>
<?php include get_stylesheet_directory() . '/betel/_chrome-header.php'; ?>
<main class="betel-native">
<?php while ( have_posts() ) { the_post(); the_content(); } ?>
</main>
<?php include get_stylesheet_directory() . '/betel/_chrome-footer.php'; ?>
<?php wp_footer(); ?>
</body>
</html>
<?php
	return;
}

/* ---- STATIC (bespoke / slot) branch ---------------------------------------- */
$slug = get_post_field( 'post_name', $qid );
$map  = array( 'home' => 'index' );
$file = isset( $GLOBALS['betel_force_file'] ) ? $GLOBALS['betel_force_file'] : ( isset( $map[ $slug ] ) ? $map[ $slug ] : $slug );

$phpath = get_stylesheet_directory() . '/betel/' . $file . '.php';
$path   = get_stylesheet_directory() . '/betel/' . $file . '.html';

if ( file_exists( $phpath ) ) {
	// Slot-enabled PHP partial (paths already root-absolute, no rewrite needed).
	ob_start();
	include $phpath;
	$body = ob_get_clean();
} elseif ( ! file_exists( $path ) ) {
	status_header( 404 );
	$body = '<main class="wrap" style="padding:8rem 0"><h1 class="h1">Source not found</h1><p class="dim">' . esc_html( $file ) . '.html</p></main>';
} else {
	$html = file_get_contents( $path );
	if ( preg_match( '~<body[^>]*>(.*)</body>~is', $html, $m ) ) {
		$body = $m[1];
	} else {
		$body = $html;
	}
	// asset paths -> site-root absolute
	$body = preg_replace( '~(src|href)="assets/~', '$1="/assets/', $body );
	// nav links -> WP permalinks (use ~ delimiter; pattern contains # for fragments)
	$body = str_replace( 'href="index.html"', 'href="/"', $body );
	$body = preg_replace_callback( '~href="([a-z0-9-]+)\.html(#[^"]*)?"~i', function ( $mm ) {
		return 'href="/' . $mm[1] . '/' . ( isset( $mm[2] ) ? $mm[2] : '' ) . '"';
	}, $body );
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php echo $body; ?>
<?php wp_footer(); ?>
</body>
</html>
