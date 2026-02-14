<?php
/**
 * Taxonomie : Catégorie de plat (Entrée, Plat, Dessert, Vin...)
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_register_taxonomy_categorie() {
    $labels = array(
        'name'              => 'Catégories',
        'singular_name'     => 'Catégorie',
        'search_items'      => 'Rechercher une catégorie',
        'all_items'         => 'Toutes les catégories',
        'parent_item'       => 'Catégorie parente',
        'parent_item_colon' => 'Catégorie parente :',
        'edit_item'         => 'Modifier la catégorie',
        'update_item'       => 'Mettre à jour la catégorie',
        'add_new_item'      => 'Ajouter une catégorie',
        'new_item_name'     => 'Nouvelle catégorie',
        'menu_name'         => 'Catégories',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'categorie' ),
    );

    register_taxonomy( 'lcd_categorie', array( 'lcd_plat' ), $args );
}
add_action( 'init', 'lcd_register_taxonomy_categorie' );

function lcd_create_default_categories() {
    if ( get_option( 'lcd_categorie_terms_created' ) ) {
        return;
    }

    $terms = array(
        'entrees' => array(
            'name'        => 'Entrées',
            'description' => 'Nos entrées raffinées pour éveiller vos papilles avec des saveurs méditerranéennes délicates.',
        ),
        'plats-principaux' => array(
            'name'        => 'Plats Principaux',
            'description' => 'Des créations gastronomiques sublimant les meilleurs produits de la Méditerranée.',
        ),
        'desserts' => array(
            'name'        => 'Desserts',
            'description' => 'Des desserts d\'exception pour une finale sucrée inoubliable.',
        ),
        'fromages-charcuteries' => array(
            'name'        => 'Fromages & Charcuteries',
            'description' => 'Une sélection artisanale de fromages affinés et charcuteries nobles.',
        ),
        'carte-des-vins' => array(
            'name'        => 'Carte des Vins',
            'description' => 'Notre cave prestigieuse, des grands crus aux découvertes méditerranéennes.',
        ),
    );

    foreach ( $terms as $slug => $data ) {
        if ( ! term_exists( $data['name'], 'lcd_categorie' ) ) {
            wp_insert_term( $data['name'], 'lcd_categorie', array(
                'slug'        => $slug,
                'description' => $data['description'],
            ) );
        }
    }

    update_option( 'lcd_categorie_terms_created', true );
}
add_action( 'init', 'lcd_create_default_categories', 20 );
