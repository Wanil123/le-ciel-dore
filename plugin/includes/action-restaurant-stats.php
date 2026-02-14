<?php
/**
 * Action Hook : Statistiques du restaurant dans le pied de page
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_display_restaurant_stats() {
    $plats_count = wp_count_posts( 'lcd_plat' );
    $total_plats = isset( $plats_count->publish ) ? $plats_count->publish : 0;

    $categories = wp_count_terms( array( 'taxonomy' => 'lcd_categorie', 'hide_empty' => false ) );
    $cuisines   = wp_count_terms( array( 'taxonomy' => 'lcd_cuisine', 'hide_empty' => false ) );
    $total_tax  = ( is_wp_error( $categories ) ? 0 : $categories ) + ( is_wp_error( $cuisines ) ? 0 : $cuisines );

    $lang = function_exists( 'lcd_get_lang' ) ? lcd_get_lang() : 'fr';
    ?>
    <section class="lcd-product-stats">
        <div class="lcd-container">
            <div class="lcd-stats-grid">
                <div class="lcd-stat-item lcd-animate-fadeInUp lcd-stagger-1">
                    <span class="lcd-stat-number" data-count="<?php echo esc_attr( $total_plats ); ?>">0</span>
                    <span class="lcd-stat-label"><?php echo $lang === 'en' ? 'Signature Dishes' : 'Plats Signature'; ?></span>
                </div>
                <div class="lcd-stat-divider"></div>
                <div class="lcd-stat-item lcd-animate-fadeInUp lcd-stagger-2">
                    <span class="lcd-stat-number" data-count="15">0</span>
                    <span class="lcd-stat-label"><?php echo $lang === 'en' ? 'Years of Excellence' : 'Années d\'Excellence'; ?></span>
                </div>
                <div class="lcd-stat-divider"></div>
                <div class="lcd-stat-item lcd-animate-fadeInUp lcd-stagger-3">
                    <span class="lcd-stat-number" data-count="<?php echo esc_attr( $total_tax ); ?>">0</span>
                    <span class="lcd-stat-label"><?php echo $lang === 'en' ? 'Culinary Categories' : 'Catégories Culinaires'; ?></span>
                </div>
                <div class="lcd-stat-divider"></div>
                <div class="lcd-stat-item lcd-animate-fadeInUp lcd-stagger-4">
                    <span class="lcd-stat-number" data-count="5">0</span>
                    <span class="lcd-stat-label"><?php echo $lang === 'en' ? 'Michelin Stars' : 'Étoiles Michelin'; ?></span>
                </div>
            </div>
        </div>
    </section>
    <?php
}
add_action( 'wp_footer', 'lcd_display_restaurant_stats', 5 );
