<?php
/**
 * Taxonomie : Type de cuisine (Méditerranéenne, Française, etc.)
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_register_taxonomy_cuisine() {
    $labels = array(
        'name'              => 'Cuisines',
        'singular_name'     => 'Cuisine',
        'search_items'      => 'Rechercher une cuisine',
        'all_items'         => 'Toutes les cuisines',
        'parent_item'       => 'Cuisine parente',
        'parent_item_colon' => 'Cuisine parente :',
        'edit_item'         => 'Modifier la cuisine',
        'update_item'       => 'Mettre à jour la cuisine',
        'add_new_item'      => 'Ajouter une cuisine',
        'new_item_name'     => 'Nouvelle cuisine',
        'menu_name'         => 'Cuisines',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'cuisine' ),
    );

    register_taxonomy( 'lcd_cuisine', array( 'lcd_plat' ), $args );
}
add_action( 'init', 'lcd_register_taxonomy_cuisine' );

function lcd_create_default_cuisines() {
    if ( get_option( 'lcd_cuisine_terms_created' ) ) {
        return;
    }

    $terms = array(
        'mediterraneenne' => array(
            'name'        => 'Méditerranéenne',
            'description' => 'L\'essence de la Méditerranée — des saveurs ensoleillées, des huiles d\'olive dorées et des herbes aromatiques.',
        ),
        'francaise' => array(
            'name'        => 'Française',
            'description' => 'L\'art culinaire français dans sa plus pure expression — technique, élégance et tradition.',
        ),
        'italienne' => array(
            'name'        => 'Italienne',
            'description' => 'La dolce vita à table — des pâtes artisanales aux risottos onctueux, l\'Italie dans chaque bouchée.',
        ),
        'grecque' => array(
            'name'        => 'Grecque',
            'description' => 'Les trésors de la Grèce — fraîcheur, simplicité et produits de la mer Égée.',
        ),
    );

    foreach ( $terms as $slug => $data ) {
        if ( ! term_exists( $data['name'], 'lcd_cuisine' ) ) {
            wp_insert_term( $data['name'], 'lcd_cuisine', array(
                'slug'        => $slug,
                'description' => $data['description'],
            ) );
        }
    }

    update_option( 'lcd_cuisine_terms_created', true );
}
add_action( 'init', 'lcd_create_default_cuisines', 20 );
