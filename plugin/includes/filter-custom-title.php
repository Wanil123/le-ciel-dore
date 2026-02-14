<?php
/**
 * Filter Hook : Titre de page personnalisé
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_custom_document_title( $title_parts ) {
    if ( is_singular( 'lcd_plat' ) ) {
        $title_parts['title'] .= ' — Création Gastronomique';
    } elseif ( is_singular( 'lcd_evenement' ) ) {
        $title_parts['title'] .= ' — Événement Exclusif';
    } elseif ( is_post_type_archive( 'lcd_plat' ) ) {
        $count = wp_count_posts( 'lcd_plat' );
        $total = isset( $count->publish ) ? $count->publish : 0;
        $title_parts['title'] = 'La Carte — ' . $total . ' Créations Gastronomiques';
    }

    $title_parts['tagline'] = 'L\'Art de la Gastronomie Méditerranéenne';

    return $title_parts;
}
add_filter( 'document_title_parts', 'lcd_custom_document_title' );

function lcd_custom_title_separator( $sep ) {
    return '—';
}
add_filter( 'document_title_separator', 'lcd_custom_title_separator' );
