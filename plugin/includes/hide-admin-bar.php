<?php
/**
 * Masquer la barre d'administration pour les non-administrateurs
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_hide_admin_bar_for_non_admins( $show_admin_bar ) {
    if ( ! current_user_can( 'administrator' ) ) {
        return false;
    }
    return $show_admin_bar;
}
add_filter( 'show_admin_bar', 'lcd_hide_admin_bar_for_non_admins' );
