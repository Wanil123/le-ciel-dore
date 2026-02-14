<?php
/**
 * Plugin Name: Le Ciel Doré Core
 * Plugin URI: https://le-ciel-dore.com
 * Description: Extension principale du restaurant Le Ciel Doré — enregistre les types de contenu personnalisés, champs, taxonomies et fonctionnalités pour le site gastronomique haut de gamme.
 * Version: 1.0.0
 * Author: Le Ciel Doré Dev Team
 * Author URI: https://le-ciel-dore.com
 * License: GPL v2 or later
 * Text Domain: le-ciel-dore-core
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit( 'Accès direct interdit.' );
}

define( 'LCD_CORE_VERSION', '1.0.0' );
define( 'LCD_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'LCD_CORE_URL', plugin_dir_url( __FILE__ ) );
define( 'LCD_CORE_MIN_WP', '6.0' );

require_once LCD_CORE_PATH . 'includes/version-check.php';

if ( ! lcd_check_wp_version() ) {
    return;
}

require_once LCD_CORE_PATH . 'includes/direct-access-guard.php';
require_once LCD_CORE_PATH . 'includes/translations.php';
require_once LCD_CORE_PATH . 'includes/hide-admin-bar.php';
require_once LCD_CORE_PATH . 'includes/cpt-plats.php';
require_once LCD_CORE_PATH . 'includes/cpt-evenements.php';
require_once LCD_CORE_PATH . 'includes/custom-fields.php';
require_once LCD_CORE_PATH . 'includes/taxonomy-categorie.php';
require_once LCD_CORE_PATH . 'includes/taxonomy-cuisine.php';
require_once LCD_CORE_PATH . 'includes/action-specials-banner.php';
require_once LCD_CORE_PATH . 'includes/action-restaurant-stats.php';
require_once LCD_CORE_PATH . 'includes/filter-custom-excerpt.php';
require_once LCD_CORE_PATH . 'includes/filter-custom-title.php';
