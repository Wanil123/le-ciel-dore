<?php
/**
 * Template : Page d'accueil (Front Page) — Bilingue FR/EN
 *
 * @package LeCielDore
 */

get_header(); ?>

<!-- HERO -->
<section class="lcd-hero">
    <div class="lcd-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1920&h=1080&fit=crop&q=80');"></div>
    <div class="lcd-hero-overlay"></div>
    <div class="lcd-hero-content">
        <div class="lcd-hero-subtitle"><?php echo esc_html( lcd_t( 'hero_welcome' ) ); ?></div>
        <h1 class="lcd-animate-shimmer"><?php bloginfo( 'name' ); ?></h1>
        <p class="lcd-hero-description"><?php echo esc_html( lcd_t( 'hero_description' ) ); ?></p>
        <div class="lcd-hero-buttons">
            <a href="<?php echo esc_url( home_url( '/la-carte/' ) ); ?>" class="lcd-btn lcd-btn-primary"><?php echo esc_html( lcd_t( 'hero_cta_menu' ) ); ?></a>
            <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="lcd-btn lcd-btn-outline"><?php echo esc_html( lcd_t( 'hero_cta_reserve' ) ); ?></a>
        </div>
    </div>
</section>

<!-- PLATS VEDETTES -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'featured_dishes_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'featured_dishes_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'featured_dishes_desc' ) ); ?></p>
        </div>
        <div class="lcd-products-grid lcd-products-grid-3">
            <?php
            $featured = new WP_Query( array(
                'post_type'      => 'lcd_plat',
                'posts_per_page' => 3,
                'meta_key'       => 'lcd_chef_recommande',
                'meta_value'     => '1',
                'orderby'        => 'date',
                'order'          => 'DESC',
            ) );
            $stagger = 1;
            if ( $featured->have_posts() ) :
                while ( $featured->have_posts() ) : $featured->the_post();
                    $prix    = get_post_meta( get_the_ID(), 'lcd_prix', true );
                    $ingr    = get_post_meta( get_the_ID(), 'lcd_ingredients', true );
                    $cats    = get_the_terms( get_the_ID(), 'lcd_categorie' );
                    $cuiss   = get_the_terms( get_the_ID(), 'lcd_cuisine' );
                    ?>
                    <article class="lcd-product-card lcd-animate-fadeInUp lcd-stagger-<?php echo $stagger; ?>">
                        <div class="lcd-card-image lcd-img-zoom">
                            <?php
                            $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'lcd-card' );
                            $fallback  = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&h=450&fit=crop&q=80';
                            ?>
                            <img src="<?php echo esc_url( $thumb_url ? $thumb_url : $fallback ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.onerror=null;this.src='<?php echo esc_url( $fallback ); ?>';" />
                            <span class="lcd-card-badge"><?php echo esc_html( lcd_t( 'chef_recommande_label' ) ); ?></span>
                        </div>
                        <div class="lcd-card-body">
                            <h3 class="lcd-card-title"><?php echo esc_html( lcd_post_title() ); ?></h3>
                            <p class="lcd-card-excerpt"><?php echo esc_html( lcd_post_excerpt( get_the_ID(), 12 ) ); ?></p>
                            <?php if ( $ingr ) : ?><p class="lcd-card-ingredients"><?php echo esc_html( wp_trim_words( $ingr, 10 ) ); ?></p><?php endif; ?>
                            <?php if ( $prix ) : ?><span class="lcd-card-price"><?php echo number_format( (float) $prix, 0, ',', ' ' ); ?> $</span><?php endif; ?>
                            <div class="lcd-card-meta">
                                <?php if ( $cats && ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?><span class="lcd-card-tag"><?php echo esc_html( $c->name ); ?></span><?php endforeach; endif; ?>
                                <?php if ( $cuiss && ! is_wp_error( $cuiss ) ) : foreach ( $cuiss as $cu ) : ?><span class="lcd-card-tag"><?php echo esc_html( $cu->name ); ?></span><?php endforeach; endif; ?>
                            </div>
                        </div>
                    </article>
                    <?php $stagger++;
                endwhile; wp_reset_postdata();
            else : ?>
                <p style="text-align:center;color:var(--lcd-gris-light);grid-column:1/-1;"><?php echo esc_html( lcd_t( 'coming_soon_dishes' ) ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- LE CHEF -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'chef_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'chef_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-chef-section">
            <div class="lcd-chef-image lcd-animate-slideLeft">
                <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=750&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'chef_name' ) ); ?>" />
            </div>
            <div class="lcd-chef-body lcd-animate-slideRight">
                <h3 class="lcd-chef-name"><?php echo esc_html( lcd_t( 'chef_name' ) ); ?></h3>
                <span class="lcd-chef-role"><?php echo esc_html( lcd_t( 'chef_role' ) ); ?></span>
                <p><?php echo esc_html( lcd_t( 'chef_bio_1' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'chef_bio_2' ) ); ?></p>
                <p class="lcd-chef-quote">&laquo; <?php echo esc_html( lcd_t( 'chef_quote' ) ); ?> &raquo;</p>
            </div>
        </div>
    </div>
</section>

<!-- TÉMOIGNAGES -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'testimonials_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'testimonials_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-testimonials-grid">
            <div class="lcd-testimonial-card lcd-animate-fadeInUp lcd-stagger-1">
                <div class="lcd-testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="lcd-testimonial-text">&laquo; <?php echo esc_html( lcd_t( 'testimonial_1_text' ) ); ?> &raquo;</p>
                <p class="lcd-testimonial-author"><?php echo esc_html( lcd_t( 'testimonial_1_author' ) ); ?></p>
                <p class="lcd-testimonial-role"><?php echo esc_html( lcd_t( 'testimonial_1_role' ) ); ?></p>
            </div>
            <div class="lcd-testimonial-card lcd-animate-fadeInUp lcd-stagger-2">
                <div class="lcd-testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="lcd-testimonial-text">&laquo; <?php echo esc_html( lcd_t( 'testimonial_2_text' ) ); ?> &raquo;</p>
                <p class="lcd-testimonial-author"><?php echo esc_html( lcd_t( 'testimonial_2_author' ) ); ?></p>
                <p class="lcd-testimonial-role"><?php echo esc_html( lcd_t( 'testimonial_2_role' ) ); ?></p>
            </div>
            <div class="lcd-testimonial-card lcd-animate-fadeInUp lcd-stagger-3">
                <div class="lcd-testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p class="lcd-testimonial-text">&laquo; <?php echo esc_html( lcd_t( 'testimonial_3_text' ) ); ?> &raquo;</p>
                <p class="lcd-testimonial-author"><?php echo esc_html( lcd_t( 'testimonial_3_author' ) ); ?></p>
                <p class="lcd-testimonial-role"><?php echo esc_html( lcd_t( 'testimonial_3_role' ) ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="lcd-newsletter" id="newsletter">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'newsletter_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'newsletter_title_home' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'newsletter_desc_home' ) ); ?></p>
        </div>
        <form class="lcd-newsletter-form lcd-animate-fadeInUp lcd-stagger-2" action="#newsletter" method="post">
            <input type="email" name="lcd_newsletter_email" placeholder="<?php echo esc_attr( lcd_t( 'newsletter_placeholder' ) ); ?>" aria-label="Email" required />
            <button type="submit"><?php echo esc_html( lcd_t( 'newsletter_button' ) ); ?></button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
