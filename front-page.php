<?php
/* front-page.php — Betel home. Overrides parent theme front-page.php so the
   static front page uses our render instead of the empty the_content(). */
if ( ! defined( 'ABSPATH' ) ) exit;
$GLOBALS['betel_force_file'] = 'index';
include get_stylesheet_directory() . '/tpl-betel.php';
