<?php
/**
 * Champs personnalisés pour les plats
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_register_meta_fields() {
    $fields = array(
        'lcd_prix' => array(
            'type'              => 'number',
            'sanitize_callback' => 'absint',
        ),
        'lcd_ingredients' => array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
        ),
        'lcd_allergenes' => array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ),
        'lcd_chef_recommande' => array(
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
        ),
        'lcd_title_en' => array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ),
        'lcd_content_en' => array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_textarea_field',
        ),
    );

    foreach ( $fields as $key => $config ) {
        register_meta( 'post', $key, array(
            'show_in_rest'      => true,
            'single'            => true,
            'type'              => $config['type'],
            'sanitize_callback' => $config['sanitize_callback'],
        ) );
    }
}
add_action( 'init', 'lcd_register_meta_fields' );

function lcd_add_plat_meta_box() {
    add_meta_box(
        'lcd_plat_details',
        'Détails du Plat — Le Ciel Doré',
        'lcd_render_plat_meta_box',
        array( 'lcd_plat' ),
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'lcd_add_plat_meta_box' );

function lcd_render_plat_meta_box( $post ) {
    wp_nonce_field( 'lcd_save_plat_fields', 'lcd_plat_nonce' );

    $prix         = get_post_meta( $post->ID, 'lcd_prix', true );
    $ingredients  = get_post_meta( $post->ID, 'lcd_ingredients', true );
    $allergenes   = get_post_meta( $post->ID, 'lcd_allergenes', true );
    $chef_rec     = get_post_meta( $post->ID, 'lcd_chef_recommande', true );
    $title_en     = get_post_meta( $post->ID, 'lcd_title_en', true );
    $content_en   = get_post_meta( $post->ID, 'lcd_content_en', true );
    ?>
    <style>
        .lcd-meta-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; padding: 15px 0; }
        .lcd-meta-grid.lcd-meta-grid-2 { grid-template-columns: 1fr 1fr; }
        .lcd-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; color: #1d2327; }
        .lcd-meta-field input[type="text"],
        .lcd-meta-field input[type="number"],
        .lcd-meta-field textarea { width: 100%; padding: 8px 12px; border: 1px solid #c3c4c7; border-radius: 4px; }
        .lcd-meta-field textarea { min-height: 80px; resize: vertical; }
        .lcd-meta-checkbox { display: flex; align-items: center; gap: 8px; margin-top: 24px; }
        .lcd-meta-separator { border-top: 1px solid #e0e0e0; margin: 15px 0; padding-top: 15px; }
        .lcd-meta-separator h4 { margin: 0 0 15px; color: #C9A96E; font-size: 13px; text-transform: uppercase; letter-spacing: 0.1em; }
    </style>

    <div class="lcd-meta-grid">
        <div class="lcd-meta-field">
            <label for="lcd_prix">Prix ($ CAD)</label>
            <input type="number" id="lcd_prix" name="lcd_prix" value="<?php echo esc_attr( $prix ); ?>" min="0" step="0.01" placeholder="45" />
        </div>
        <div class="lcd-meta-field">
            <label for="lcd_allergenes">Allergènes</label>
            <input type="text" id="lcd_allergenes" name="lcd_allergenes" value="<?php echo esc_attr( $allergenes ); ?>" placeholder="Ex: Gluten, Noix, Lactose" />
        </div>
        <div class="lcd-meta-checkbox">
            <input type="checkbox" id="lcd_chef_recommande" name="lcd_chef_recommande" value="1" <?php checked( $chef_rec, '1' ); ?> />
            <label for="lcd_chef_recommande" style="text-transform:none;font-size:13px;">Recommandation du Chef</label>
        </div>
    </div>

    <div class="lcd-meta-field" style="padding-bottom:15px;">
        <label for="lcd_ingredients">Ingrédients Principaux</label>
        <textarea id="lcd_ingredients" name="lcd_ingredients" placeholder="Ex: Filet de bar de ligne, émulsion de safran, légumes de saison grillés, huile d'olive extra vierge"><?php echo esc_textarea( $ingredients ); ?></textarea>
    </div>

    <div class="lcd-meta-separator">
        <h4>Traduction Anglaise (English)</h4>
        <div class="lcd-meta-grid lcd-meta-grid-2">
            <div class="lcd-meta-field">
                <label for="lcd_title_en">Title (EN)</label>
                <input type="text" id="lcd_title_en" name="lcd_title_en" value="<?php echo esc_attr( $title_en ); ?>" placeholder="English title" />
            </div>
            <div class="lcd-meta-field">
                <label for="lcd_content_en">Description (EN)</label>
                <textarea id="lcd_content_en" name="lcd_content_en" placeholder="English description"><?php echo esc_textarea( $content_en ); ?></textarea>
            </div>
        </div>
    </div>
    <?php
}

function lcd_save_plat_fields( $post_id ) {
    if ( ! isset( $_POST['lcd_plat_nonce'] ) || ! wp_verify_nonce( $_POST['lcd_plat_nonce'], 'lcd_save_plat_fields' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['lcd_prix'] ) ) {
        update_post_meta( $post_id, 'lcd_prix', absint( $_POST['lcd_prix'] ) );
    }
    if ( isset( $_POST['lcd_ingredients'] ) ) {
        update_post_meta( $post_id, 'lcd_ingredients', sanitize_textarea_field( $_POST['lcd_ingredients'] ) );
    }
    if ( isset( $_POST['lcd_allergenes'] ) ) {
        update_post_meta( $post_id, 'lcd_allergenes', sanitize_text_field( $_POST['lcd_allergenes'] ) );
    }
    update_post_meta( $post_id, 'lcd_chef_recommande', isset( $_POST['lcd_chef_recommande'] ) ? '1' : '0' );
    if ( isset( $_POST['lcd_title_en'] ) ) {
        update_post_meta( $post_id, 'lcd_title_en', sanitize_text_field( $_POST['lcd_title_en'] ) );
    }
    if ( isset( $_POST['lcd_content_en'] ) ) {
        update_post_meta( $post_id, 'lcd_content_en', sanitize_textarea_field( $_POST['lcd_content_en'] ) );
    }
}
add_action( 'save_post', 'lcd_save_plat_fields' );
