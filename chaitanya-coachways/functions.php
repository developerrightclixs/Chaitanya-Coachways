<?php
/**
 * Chaitanya Coachways — theme bootstrap.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

define( 'CC_THEME_VERSION', '1.2.5' );
define( 'CC_THEME_DIR', get_template_directory() );
define( 'CC_THEME_URI', get_template_directory_uri() );

require_once CC_THEME_DIR . '/inc/setup.php';
require_once CC_THEME_DIR . '/inc/enqueue.php';
require_once CC_THEME_DIR . '/inc/nav-walker.php';
require_once CC_THEME_DIR . '/inc/template-tags.php';
require_once CC_THEME_DIR . '/inc/customizer.php';
require_once CC_THEME_DIR . '/inc/elementor.php';
require_once CC_THEME_DIR . '/inc/schema.php';
require_once CC_THEME_DIR . '/inc/festivals.php';
require_once CC_THEME_DIR . '/inc/starter.php';
