<?php
/**
 * Vérification de la version WordPress
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_check_wp_version() {
    global $wp_version;

    if ( version_compare( $wp_version, LCD_CORE_MIN_WP, '<' ) ) {
        add_action( 'admin_notices', 'lcd_wp_version_notice' );
        add_action( 'admin_init', 'lcd_deactivate_plugin' );
        return false;
    }

    return true;
}

function lcd_wp_version_notice() {
    $message = sprintf(
        '<strong>Le Ciel Doré Core</strong> nécessite WordPress %s ou supérieur. Votre version actuelle est %s.',
        LCD_CORE_MIN_WP,
        get_bloginfo( 'version' )
    );
    echo '<div class="notice notice-error"><p>' . wp_kses_post( $message ) . '</p></div>';
}

function lcd_deactivate_plugin() {
    deactivate_plugins( plugin_basename( LCD_CORE_PATH . 'le-ciel-dore-core.php' ) );
    if ( isset( $_GET['activate'] ) ) {
        unset( $_GET['activate'] );
    }
}
