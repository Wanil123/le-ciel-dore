<?php
/**
 * Custom Post Type : Plats (Dishes)
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_register_cpt_plats() {
    $labels = array(
        'name'               => 'Plats',
        'singular_name'      => 'Plat',
        'menu_name'          => 'Plats',
        'name_admin_bar'     => 'Plat',
        'add_new'            => 'Ajouter un plat',
        'add_new_item'       => 'Ajouter un nouveau plat',
        'new_item'           => 'Nouveau plat',
        'edit_item'          => 'Modifier le plat',
        'view_item'          => 'Voir le plat',
        'all_items'          => 'Tous les plats',
        'search_items'       => 'Rechercher un plat',
        'not_found'          => 'Aucun plat trouvé.',
        'not_found_in_trash' => 'Aucun plat dans la corbeille.',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'plat', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
    );

    register_post_type( 'lcd_plat', $args );
}
add_action( 'init', 'lcd_register_cpt_plats' );
