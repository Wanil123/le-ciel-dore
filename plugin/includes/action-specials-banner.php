<?php
/**
 * Action Hook : Bannière des spécialités du jour
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function lcd_display_specials_banner() {
    $month = (int) date( 'n' );

    $messages_fr = array(
        1  => 'Janvier — Menu Truffe Noire du Périgord',
        2  => 'Février — Soirée Saint-Valentin Gastronomique',
        3  => 'Mars — Festival des Saveurs Printanières',
        4  => 'Avril — Carte Méditerranéenne Renouvelée',
        5  => 'Mai — Terrasse Éphémère Ouverte',
        6  => 'Juin — Menu Homard & Fruits de Mer',
        7  => 'Juillet — Soirées Estivales sous les Étoiles',
        8  => 'Août — Menu Dégustation 8 Services',
        9  => 'Septembre — Vendanges & Accords Mets-Vins',
        10 => 'Octobre — Saison du Gibier Noble',
        11 => 'Novembre — Menu Champignons Sauvages',
        12 => 'Décembre — Menu des Fêtes Prestige',
    );

    $messages_en = array(
        1  => 'January — Black Truffle Tasting Menu',
        2  => 'February — Valentine\'s Gourmet Evening',
        3  => 'March — Spring Flavors Festival',
        4  => 'April — Renewed Mediterranean Menu',
        5  => 'May — Rooftop Terrace Now Open',
        6  => 'June — Lobster & Seafood Menu',
        7  => 'July — Summer Evenings Under the Stars',
        8  => 'August — 8-Course Tasting Menu',
        9  => 'September — Harvest Wine Pairing',
        10 => 'October — Noble Game Season',
        11 => 'November — Wild Mushroom Menu',
        12 => 'December — Holiday Prestige Menu',
    );

    $lang = function_exists( 'lcd_get_lang' ) ? lcd_get_lang() : 'fr';
    $message = ( $lang === 'en' ) ? $messages_en[ $month ] : $messages_fr[ $month ];

    $plats_count = wp_count_posts( 'lcd_plat' );
    $total = isset( $plats_count->publish ) ? $plats_count->publish : 0;

    $count_text = ( $lang === 'en' )
        ? $total . ' dishes on our menu'
        : $total . ' plats à notre carte';

    ?>
    <div class="lcd-luxury-banner">
        <div class="lcd-banner-content">
            <span class="lcd-banner-icon">&#10022;</span>
            <span class="lcd-banner-text"><?php echo esc_html( $message ); ?></span>
            <span class="lcd-banner-sep">|</span>
            <span class="lcd-banner-count"><?php echo esc_html( $count_text ); ?></span>
        </div>
        <button class="lcd-banner-close" aria-label="Fermer">&times;</button>
    </div>
    <?php
}
// Bannière désactivée
// add_action( 'wp_body_open', 'lcd_display_specials_banner' );
