<?php
/**
 * Filter Hook : Extrait personnalisé avec prix et ingrédients
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_custom_excerpt( $excerpt ) {
    if ( is_admin() || is_page() || is_front_page() || is_single() ) {
        return $excerpt;
    }

    $post_type = get_post_type();
    if ( ! in_array( $post_type, array( 'lcd_plat', 'lcd_evenement' ), true ) ) {
        return $excerpt;
    }

    $post_id = get_the_ID();
    $details = '';

    $prix = get_post_meta( $post_id, 'lcd_prix', true );
    if ( $prix ) {
        $details .= '<span class="lcd-excerpt-price">' . number_format( (float) $prix, 0, ',', ' ' ) . ' $</span>';
    }

    $ingredients = get_post_meta( $post_id, 'lcd_ingredients', true );
    if ( $ingredients ) {
        $details .= '<span class="lcd-excerpt-ingredients">' . esc_html( wp_trim_words( $ingredients, 10 ) ) . '</span>';
    }

    $allergenes = get_post_meta( $post_id, 'lcd_allergenes', true );
    if ( $allergenes ) {
        $details .= '<span class="lcd-excerpt-allergenes">Allergènes : ' . esc_html( $allergenes ) . '</span>';
    }

    if ( $details ) {
        $excerpt .= '<div class="lcd-excerpt-details">' . $details . '</div>';
    }

    return $excerpt;
}
add_filter( 'the_excerpt', 'lcd_custom_excerpt' );
