<?php
/**
 * Custom Post Type : Événements (Events)
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_register_cpt_evenements() {
    $labels = array(
        'name'               => 'Événements',
        'singular_name'      => 'Événement',
        'menu_name'          => 'Événements',
        'name_admin_bar'     => 'Événement',
        'add_new'            => 'Ajouter un événement',
        'add_new_item'       => 'Ajouter un nouvel événement',
        'new_item'           => 'Nouvel événement',
        'edit_item'          => 'Modifier l\'événement',
        'view_item'          => 'Voir l\'événement',
        'all_items'          => 'Tous les événements',
        'search_items'       => 'Rechercher un événement',
        'not_found'          => 'Aucun événement trouvé.',
        'not_found_in_trash' => 'Aucun événement dans la corbeille.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'evenement', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
    );

    register_post_type( 'lcd_evenement', $args );
}
add_action( 'init', 'lcd_register_cpt_evenements' );
