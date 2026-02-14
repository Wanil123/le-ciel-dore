<?php
/**
 * Le Ciel Doré — Fonctions du thème enfant
 *
 * @package LeCielDore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'LCD_THEME_VERSION', '1.0.0' );

/**
 * Fallback stubs — Empêche le thème de crasher si le plugin est désactivé
 */
if ( ! function_exists( 'lcd_get_lang' ) ) {
    function lcd_get_lang() {
        return 'fr';
    }
}
if ( ! function_exists( 'lcd_t' ) ) {
    function lcd_t( $key ) {
        return $key;
    }
}

/**
 * Enqueue les styles du thème parent et enfant + Google Fonts
 */
function lcd_enqueue_styles() {
    wp_enqueue_style(
        'lcd-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'botiga-style',
        get_template_directory_uri() . '/style.css',
        array(),
        LCD_THEME_VERSION
    );

    wp_enqueue_style(
        'le-ciel-dore-style',
        get_stylesheet_uri(),
        array( 'botiga-style', 'lcd-google-fonts' ),
        LCD_THEME_VERSION
    );

    wp_enqueue_style(
        'lcd-animations',
        get_stylesheet_directory_uri() . '/assets/css/animations.css',
        array( 'le-ciel-dore-style' ),
        LCD_THEME_VERSION
    );

    wp_enqueue_script(
        'lcd-main-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        array(),
        LCD_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'lcd_enqueue_styles', 20 );

/**
 * Setup du thème
 */
function lcd_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    add_image_size( 'lcd-card', 600, 450, true );
    add_image_size( 'lcd-hero', 1920, 1080, true );
    add_image_size( 'lcd-gallery', 400, 400, true );

    register_nav_menus( array(
        'lcd-primary'  => 'Navigation Principale — Le Ciel Doré',
        'lcd-footer'   => 'Navigation Footer — Le Ciel Doré',
    ) );

    add_theme_support( 'editor-color-palette', array(
        array( 'name' => 'Bleu Nuit', 'slug' => 'lcd-noir', 'color' => '#0B0F1A' ),
        array( 'name' => 'Or Chaud', 'slug' => 'lcd-or', 'color' => '#C9A96E' ),
        array( 'name' => 'Blanc Chaud', 'slug' => 'lcd-blanc', 'color' => '#FBF8F3' ),
        array( 'name' => 'Gris Charbon', 'slug' => 'lcd-gris', 'color' => '#2A2A2A' ),
        array( 'name' => 'Crème', 'slug' => 'lcd-creme', 'color' => '#F3EDE3' ),
        array( 'name' => 'Bordeaux', 'slug' => 'lcd-vin', 'color' => '#722F37' ),
    ) );

    add_theme_support( 'editor-font-sizes', array(
        array( 'name' => 'Petit', 'size' => 14, 'slug' => 'small' ),
        array( 'name' => 'Normal', 'size' => 16, 'slug' => 'normal' ),
        array( 'name' => 'Grand', 'size' => 24, 'slug' => 'large' ),
        array( 'name' => 'Très Grand', 'size' => 36, 'slug' => 'huge' ),
    ) );

    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'lcd_theme_setup' );

/**
 * Helper bilingue : Récupère le titre du plat selon la langue
 */
function lcd_post_title( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    $lang = lcd_get_lang();
    if ( $lang === 'en' ) {
        $en = get_post_meta( $post_id, 'lcd_title_en', true );
        if ( $en ) {
            return $en;
        }
    }
    return get_the_title( $post_id );
}

/**
 * Helper bilingue : Récupère l'extrait du plat selon la langue
 */
function lcd_post_excerpt( $post_id = null, $words = 12 ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    $lang = lcd_get_lang();
    if ( $lang === 'en' ) {
        $en = get_post_meta( $post_id, 'lcd_content_en', true );
        if ( $en ) {
            return wp_trim_words( $en, $words );
        }
    }
    return wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), $words );
}

/**
 * Helper : Vérifie qu'un post a une image à la une ET que le fichier existe
 */
function lcd_has_valid_thumbnail( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    if ( ! has_post_thumbnail( $post_id ) ) {
        return false;
    }
    $thumb_id = get_post_thumbnail_id( $post_id );
    $file = get_attached_file( $thumb_id );
    return $file && file_exists( $file );
}

/**
 * Shortcode pour la section newsletter
 */
function lcd_newsletter_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'title'       => 'Restez Informé',
        'description' => 'Inscrivez-vous pour recevoir nos menus saisonniers et invitations exclusives.',
    ), $atts );

    ob_start();
    ?>
    <section class="lcd-newsletter" id="newsletter">
        <div class="lcd-container">
            <div class="lcd-section-header lcd-animate-fadeInUp">
                <span class="lcd-overline">Infolettre</span>
                <h2><?php echo esc_html( $atts['title'] ); ?></h2>
                <div class="lcd-divider"></div>
                <p><?php echo esc_html( $atts['description'] ); ?></p>
            </div>
            <form class="lcd-newsletter-form lcd-animate-fadeInUp lcd-stagger-2" action="#newsletter" method="post">
                <input type="email" name="lcd_newsletter_email" placeholder="Votre adresse courriel" aria-label="Adresse courriel" required />
                <button type="submit">S'inscrire</button>
            </form>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode( 'lcd_newsletter', 'lcd_newsletter_shortcode' );
