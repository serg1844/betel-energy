<?php
/** Hello Elementor Child — Betel Energy (staging). Renders staged static prototype 1:1. */
if ( ! defined( 'ABSPATH' ) ) exit;

/* Register the Betel static-render page template */
add_filter( 'theme_page_templates', function ( $t ) {
	$t['tpl-betel.php'] = 'Betel — Static Render';
	return $t;
} );

/* On Betel pages: load prototype CSS + iconify */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_page_template( 'tpl-betel.php' ) ) return;
	wp_enqueue_style( 'betel', home_url( '/assets/css/betel.css' ), array(), (string) ( @filemtime( ABSPATH . 'assets/css/betel.css' ) ?: '1.0' ) );
	if ( get_post_meta( get_queried_object_id(), '_betel_native', true ) ) { // native Elementor pages (e.g. charity-native pilot)
		wp_enqueue_style( 'betel-skin', home_url( '/assets/css/betel-skin.css' ), array( 'betel' ), (string) ( @filemtime( ABSPATH . 'assets/css/betel-skin.css' ) ?: '1.1' ) );
	}
	wp_enqueue_script( 'iconify', 'https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js', array(), null, false );
}, 20 );

/* On Betel pages: strip Hello + block + emoji styles that fight betel.css */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_page_template( 'tpl-betel.php' ) ) return;
	foreach ( array( 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-child-style', 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 99999 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* Force the Betel render template — beat Elementor/Jet ThemeCore template_include hijack */
add_filter( 'template_include', function ( $template ) {
	$id = get_queried_object_id();
	if ( $id && get_page_template_slug( $id ) === 'tpl-betel.php' ) {
		$betel = get_stylesheet_directory() . '/tpl-betel.php';
		if ( file_exists( $betel ) ) return $betel;
	}
	return $template;
}, 99999 );

/* ---- Betel SEO head ----------------------------------------------------------
   Reliable per-page meta from rank_math_* meta; trp_translate() localizes it for /uk/ /ru/. */
add_action( 'template_redirect', function () {
	if ( is_page_template( 'tpl-betel.php' ) ) remove_action( 'wp_head', '_wp_render_title_tag', 1 );
} );
/* Breadcrumb trail per slug — mirrors the visible .breadcrumb on each page.
   Returns array of [ name, absolute-url ] for crumbs AFTER Home (Home is prepended). */
function betel_breadcrumb_trail( $slug ) {
	$u = function ( $p ) { return home_url( $p ); };
	$m = array(
		'about'          => array( array( 'About Us', $u( '/about/' ) ),        array( 'About Betel Energy', $u( '/about/' ) ) ),
		'mission'        => array( array( 'About Us', $u( '/about/' ) ),        array( 'Our Mission & Values', $u( '/mission/' ) ) ),
		'story'          => array( array( 'About Us', $u( '/about/' ) ),        array( 'The Story', $u( '/story/' ) ) ),
		'offer'          => array( array( 'What We Offer', $u( '/offer/' ) ),   array( 'What We Offer to Investors', $u( '/offer/' ) ) ),
		'products'       => array( array( 'What We Offer', $u( '/offer/' ) ),   array( 'Products', $u( '/products/' ) ) ),
		'operate'        => array( array( 'How We Operate', $u( '/operate/' ) ),array( 'How We Operate', $u( '/operate/' ) ) ),
		'careful-trader' => array( array( 'How We Operate', $u( '/operate/' ) ),array( 'The "Careful Trader" Approach', $u( '/careful-trader/' ) ) ),
		'why-us'         => array( array( 'Partnership', $u( '/why-us/' ) ),    array( 'Why Choose Us', $u( '/why-us/' ) ) ),
		'partners'       => array( array( 'Partnership', $u( '/why-us/' ) ),    array( 'Our Partners', $u( '/partners/' ) ) ),
		'synergy'        => array( array( 'Partnership', $u( '/why-us/' ) ),    array( 'Synergic Partnerships', $u( '/synergy/' ) ) ),
		'charity'        => array( array( 'Charity', $u( '/charity/' ) ) ),
		'contact'        => array( array( 'Contact', $u( '/contact/' ) ) ),
		'legal'          => array( array( 'Legal Disclaimer', $u( '/legal/' ) ) ),
	);
	return isset( $m[ $slug ] ) ? $m[ $slug ] : array();
}

add_action( 'wp_head', function () {
	if ( ! is_page_template( 'tpl-betel.php' ) ) return;
	$id    = get_queried_object_id();
	$title = get_post_meta( $id, 'rank_math_title', true );
	if ( ! $title ) $title = get_the_title( $id ) . ' — Betel Energy';
	$desc  = get_post_meta( $id, 'rank_math_description', true );

	// current absolute URL (keeps /uk/ /ru/ prefix) + active TP language
	$cur  = ( is_ssl() ? 'https' : 'http' ) . '://' . $_SERVER['HTTP_HOST'] . strtok( $_SERVER['REQUEST_URI'], '?' );
	$lang = 'en';
	if ( preg_match( '~^/(uk|ru)(/|$)~', strtok( $_SERVER['REQUEST_URI'], '?' ), $lm ) ) $lang = $lm[1];
	if ( function_exists( 'trp_translate' ) ) {           // localize meta to current TP language
		$title = trp_translate( $title, null, false );
		if ( $desc ) $desc = trp_translate( $desc, null, false );
	}
	$loc_map  = array( 'en' => 'en_US', 'uk' => 'uk_UA', 'ru' => 'ru_RU' );
	$og_loc   = isset( $loc_map[ $lang ] ) ? $loc_map[ $lang ] : 'en_US';

	$home  = home_url( '/' );
	$logo  = home_url( '/assets/img/logo.png' );
	$ogimg = home_url( '/assets/img/og-image.jpg' );

	echo "\n<title>" . esc_html( $title ) . "</title>\n";
	if ( $desc ) echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="Betel Energy">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $cur ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $ogimg ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( $og_loc ) . '">' . "\n";
	foreach ( $loc_map as $lv ) { if ( $lv !== $og_loc ) echo '<meta property="og:locale:alternate" content="' . esc_attr( $lv ) . '">' . "\n"; }
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $ogimg ) . '">' . "\n";

	// ---- JSON-LD ---------------------------------------------------------
	$org = array(
		'@type'        => 'Organization',
		'@id'          => $home . '#org',
		'name'         => 'Betel Energy',
		'legalName'    => 'Betel Energy LLC',
		'url'          => $home,
		'logo'         => array( '@type' => 'ImageObject', 'url' => $logo, 'width' => 512, 'height' => 512 ),
		'image'        => $ogimg,
		'description'  => 'International wholesale petroleum-products trading that directs 50–80% of net profit to charitable work worldwide.',
		'foundingDate' => '2019',
		'slogan'       => 'A trading business built to fund a greater purpose.',
		'areaServed'   => 'Worldwide',
		'knowsAbout'   => array( 'Petroleum products trading', 'Crude oil', 'Refined fuels', 'Trade finance', 'Charitable giving' ),
		'email'        => 'info@betelenergy.com',
		'contactPoint' => array( '@type' => 'ContactPoint', 'email' => 'info@betelenergy.com', 'contactType' => 'business inquiries', 'availableLanguage' => array( 'English', 'Ukrainian', 'Russian' ) ),
	);

	$blocks = array();
	if ( is_front_page() ) {
		$org['@context'] = 'https://schema.org';
		$blocks[] = $org;
		$blocks[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'name'       => 'Betel Energy',
			'url'        => $home,
			'publisher'  => array( '@id' => $home . '#org' ),
			'inLanguage' => array( 'en', 'uk', 'ru' ),
		);
	} else {
		$slug  = get_post_field( 'post_name', $id );
		$trail = betel_breadcrumb_trail( $slug );
		if ( $trail ) {
			array_unshift( $trail, array( 'Home', $home ) );
			$items = array();
			$pos   = 1;
			foreach ( $trail as $c ) {
				$nm = $c[0];
				if ( function_exists( 'trp_translate' ) ) $nm = trp_translate( $nm, null, false );
				$items[] = array( '@type' => 'ListItem', 'position' => $pos++, 'name' => $nm, 'item' => $c[1] );
			}
			$blocks[] = array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items );
		}
	}
	foreach ( $blocks as $b ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $b, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 1 );

/* In the Elementor editor preview iframe, GSAP ScrollTrigger never fires (no real
   scroll) so every [data-reveal] section stays opacity:0 and the design looks blank
   ("не грузит"). Force the reveal-state visible while editing so the real design
   shows and click-to-edit works. Frontend is untouched. */
add_action( 'wp_head', function () {
	if ( ! is_page_template( 'tpl-betel.php' ) ) return;
	$pv = class_exists( '\\Elementor\\Plugin' ) ? ( \Elementor\Plugin::$instance->preview ?? null ) : null;
	$in_editor = $pv && method_exists( $pv, 'is_preview_mode' ) && $pv->is_preview_mode();
	if ( $in_editor ) {
		echo '<style id="betel-editor-fix">html [data-reveal],html [data-reveal] *{opacity:1!important;transform:none!important;visibility:visible!important}.hero{min-height:auto!important}</style>' . "\n";
	}
}, 99 );

/* ---- Betel: keep render robust when Elementor wipes the page-template slug ----
   Editing a Betel page in Elementor resets _wp_page_template to "default". These
   hooks (a) force the Betel renderer for any page that still has a
   betel/{slug}.(php|html) source regardless of the stored slug, and (b) re-pin the
   slug on save so SEO head + is_page_template() keep working. */

if ( ! function_exists( 'betel_source_file_exists' ) ) {
	function betel_source_file_exists( $post_id ) {
		$slug = get_post_field( 'post_name', $post_id );
		if ( ! $slug ) return false;
		$map  = array( 'home' => 'index' );
		$file = isset( $map[ $slug ] ) ? $map[ $slug ] : $slug;
		$dir  = get_stylesheet_directory() . '/betel/';
		return file_exists( $dir . $file . '.php' ) || file_exists( $dir . $file . '.html' );
	}
}

add_filter( 'template_include', function ( $template ) {
	$id = get_queried_object_id();
	if ( $id && is_page() && betel_source_file_exists( $id ) ) {
		$betel = get_stylesheet_directory() . '/tpl-betel.php';
		if ( file_exists( $betel ) ) return $betel;
	}
	return $template;
}, 100000 );

$betel_repin = function ( $post_id ) {
	if ( is_object( $post_id ) ) {
		$post_id = method_exists( $post_id, 'get_main_id' ) ? (int) $post_id->get_main_id() : ( isset( $post_id->ID ) ? (int) $post_id->ID : 0 );
	}
	$post_id = (int) $post_id;
	if ( $post_id <= 0 ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( wp_is_post_revision( $post_id ) ) return;
	if ( get_post_type( $post_id ) !== 'page' ) return;
	if ( ! betel_source_file_exists( $post_id ) ) return;
	if ( get_page_template_slug( $post_id ) !== 'tpl-betel.php' ) {
		update_post_meta( $post_id, '_wp_page_template', 'tpl-betel.php' );
	}
};
add_action( 'save_post_page', $betel_repin, 100 );
add_action( 'elementor/document/after_save', $betel_repin, 100 );
