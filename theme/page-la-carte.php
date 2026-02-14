<?php
/**
 * Template Name: La Carte
 * Description: Page du menu — Bilingue FR/EN
 *
 * @package LeCielDore
 */

get_header(); ?>

<!-- HERO -->
<section class="lcd-hero" style="min-height:70vh;">
    <div class="lcd-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1920&h=1080&fit=crop&q=80');"></div>
    <div class="lcd-hero-overlay"></div>
    <div class="lcd-hero-content">
        <div class="lcd-hero-subtitle"><?php echo esc_html( lcd_t( 'menu_hero_overline' ) ); ?></div>
        <h1><?php echo esc_html( lcd_t( 'menu_hero_title' ) ); ?></h1>
        <p class="lcd-hero-description"><?php echo esc_html( lcd_t( 'menu_hero_desc' ) ); ?></p>
        <div class="lcd-hero-buttons">
            <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="lcd-btn lcd-btn-primary"><?php echo esc_html( lcd_t( 'menu_cta_reserve' ) ); ?></a>
            <a href="#newsletter" class="lcd-btn lcd-btn-outline"><?php echo esc_html( lcd_t( 'menu_cta_newsletter' ) ); ?></a>
        </div>
    </div>
</section>

<!-- ENTRÉES -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'entrees_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'entrees_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'entrees_desc' ) ); ?></p>
        </div>
        <div class="lcd-products-grid lcd-products-grid-3">
            <?php
            $entrees = new WP_Query( array( 'post_type' => 'lcd_plat', 'posts_per_page' => 6, 'tax_query' => array( array( 'taxonomy' => 'lcd_categorie', 'field' => 'slug', 'terms' => 'entrees' ) ) ) );
            $st = 1;
            if ( $entrees->have_posts() ) : while ( $entrees->have_posts() ) : $entrees->the_post();
                $prix = get_post_meta( get_the_ID(), 'lcd_prix', true );
                $ingr = get_post_meta( get_the_ID(), 'lcd_ingredients', true );
                $allr = get_post_meta( get_the_ID(), 'lcd_allergenes', true );
                $chef = get_post_meta( get_the_ID(), 'lcd_chef_recommande', true );
                $cats = get_the_terms( get_the_ID(), 'lcd_categorie' );
                $cuis = get_the_terms( get_the_ID(), 'lcd_cuisine' );
                ?>
                <article class="lcd-product-card lcd-animate-fadeInUp lcd-stagger-<?php echo min( $st, 4 ); ?>">
                    <div class="lcd-card-image lcd-img-zoom">
                        <?php
                        $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'lcd-card' );
                        $fallback  = 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=600&h=450&fit=crop&q=80';
                        ?>
                        <img src="<?php echo esc_url( $thumb_url ? $thumb_url : $fallback ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.onerror=null;this.src='<?php echo esc_url( $fallback ); ?>';" />
                        <?php if ( $chef === '1' ) : ?><span class="lcd-card-badge"><?php echo esc_html( lcd_t( 'chef_recommande_label' ) ); ?></span><?php endif; ?>
                    </div>
                    <div class="lcd-card-body">
                        <h3 class="lcd-card-title"><?php echo esc_html( lcd_post_title() ); ?></h3>
                        <p class="lcd-card-excerpt"><?php echo esc_html( lcd_post_excerpt( get_the_ID(), 12 ) ); ?></p>
                        <?php if ( $ingr ) : ?><p class="lcd-card-ingredients"><?php echo esc_html( wp_trim_words( $ingr, 10 ) ); ?></p><?php endif; ?>
                        <?php if ( $prix ) : ?><span class="lcd-card-price"><?php echo number_format( (float) $prix, 0, ',', ' ' ); ?> $</span><?php endif; ?>
                        <?php if ( $allr ) : ?><p class="lcd-card-allergenes"><?php echo esc_html( $allr ); ?></p><?php endif; ?>
                        <div class="lcd-card-meta">
                            <?php if ( $cuis && ! is_wp_error( $cuis ) ) : foreach ( $cuis as $cu ) : ?><span class="lcd-card-tag"><?php echo esc_html( $cu->name ); ?></span><?php endforeach; endif; ?>
                        </div>
                    </div>
                </article>
                <?php $st++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- PLATS PRINCIPAUX -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'plats_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'plats_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'plats_desc' ) ); ?></p>
        </div>
        <div class="lcd-products-grid lcd-products-grid-3">
            <?php
            $plats = new WP_Query( array( 'post_type' => 'lcd_plat', 'posts_per_page' => 6, 'tax_query' => array( array( 'taxonomy' => 'lcd_categorie', 'field' => 'slug', 'terms' => 'plats-principaux' ) ) ) );
            $st = 1;
            if ( $plats->have_posts() ) : while ( $plats->have_posts() ) : $plats->the_post();
                $prix = get_post_meta( get_the_ID(), 'lcd_prix', true );
                $ingr = get_post_meta( get_the_ID(), 'lcd_ingredients', true );
                $allr = get_post_meta( get_the_ID(), 'lcd_allergenes', true );
                $chef = get_post_meta( get_the_ID(), 'lcd_chef_recommande', true );
                $cuis = get_the_terms( get_the_ID(), 'lcd_cuisine' );
                ?>
                <article class="lcd-product-card lcd-animate-fadeInUp lcd-stagger-<?php echo min( $st, 4 ); ?>">
                    <div class="lcd-card-image lcd-img-zoom">
                        <?php
                        $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'lcd-card' );
                        $fallback  = 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=450&fit=crop&q=80';
                        ?>
                        <img src="<?php echo esc_url( $thumb_url ? $thumb_url : $fallback ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.onerror=null;this.src='<?php echo esc_url( $fallback ); ?>';" />
                        <?php if ( $chef === '1' ) : ?><span class="lcd-card-badge"><?php echo esc_html( lcd_t( 'chef_recommande_label' ) ); ?></span><?php endif; ?>
                    </div>
                    <div class="lcd-card-body">
                        <h3 class="lcd-card-title"><?php echo esc_html( lcd_post_title() ); ?></h3>
                        <p class="lcd-card-excerpt"><?php echo esc_html( lcd_post_excerpt( get_the_ID(), 12 ) ); ?></p>
                        <?php if ( $ingr ) : ?><p class="lcd-card-ingredients"><?php echo esc_html( wp_trim_words( $ingr, 10 ) ); ?></p><?php endif; ?>
                        <?php if ( $prix ) : ?><span class="lcd-card-price"><?php echo number_format( (float) $prix, 0, ',', ' ' ); ?> $</span><?php endif; ?>
                        <?php if ( $allr ) : ?><p class="lcd-card-allergenes"><?php echo esc_html( $allr ); ?></p><?php endif; ?>
                        <div class="lcd-card-meta">
                            <?php if ( $cuis && ! is_wp_error( $cuis ) ) : foreach ( $cuis as $cu ) : ?><span class="lcd-card-tag"><?php echo esc_html( $cu->name ); ?></span><?php endforeach; endif; ?>
                        </div>
                    </div>
                </article>
                <?php $st++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- DESSERTS -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'desserts_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'desserts_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'desserts_desc' ) ); ?></p>
        </div>
        <div class="lcd-products-grid lcd-products-grid-3">
            <?php
            $desserts = new WP_Query( array( 'post_type' => 'lcd_plat', 'posts_per_page' => 6, 'tax_query' => array( array( 'taxonomy' => 'lcd_categorie', 'field' => 'slug', 'terms' => 'desserts' ) ) ) );
            $st = 1;
            if ( $desserts->have_posts() ) : while ( $desserts->have_posts() ) : $desserts->the_post();
                $prix = get_post_meta( get_the_ID(), 'lcd_prix', true );
                $ingr = get_post_meta( get_the_ID(), 'lcd_ingredients', true );
                $cuis = get_the_terms( get_the_ID(), 'lcd_cuisine' );
                ?>
                <article class="lcd-product-card lcd-animate-fadeInUp lcd-stagger-<?php echo min( $st, 4 ); ?>">
                    <div class="lcd-card-image lcd-img-zoom">
                        <?php
                        $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'lcd-card' );
                        $fallback  = 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600&h=450&fit=crop&q=80';
                        ?>
                        <img src="<?php echo esc_url( $thumb_url ? $thumb_url : $fallback ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.onerror=null;this.src='<?php echo esc_url( $fallback ); ?>';" />
                    </div>
                    <div class="lcd-card-body">
                        <h3 class="lcd-card-title"><?php echo esc_html( lcd_post_title() ); ?></h3>
                        <p class="lcd-card-excerpt"><?php echo esc_html( lcd_post_excerpt( get_the_ID(), 12 ) ); ?></p>
                        <?php if ( $ingr ) : ?><p class="lcd-card-ingredients"><?php echo esc_html( wp_trim_words( $ingr, 10 ) ); ?></p><?php endif; ?>
                        <?php if ( $prix ) : ?><span class="lcd-card-price"><?php echo number_format( (float) $prix, 0, ',', ' ' ); ?> $</span><?php endif; ?>
                        <div class="lcd-card-meta">
                            <?php if ( $cuis && ! is_wp_error( $cuis ) ) : foreach ( $cuis as $cu ) : ?><span class="lcd-card-tag"><?php echo esc_html( $cu->name ); ?></span><?php endforeach; endif; ?>
                        </div>
                    </div>
                </article>
                <?php $st++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- CARTE DES VINS -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'vins_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'vins_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'vins_desc' ) ); ?></p>
        </div>
        <div class="lcd-products-grid lcd-products-grid-2">
            <?php
            $vins = new WP_Query( array( 'post_type' => 'lcd_plat', 'posts_per_page' => 4, 'tax_query' => array( array( 'taxonomy' => 'lcd_categorie', 'field' => 'slug', 'terms' => 'carte-des-vins' ) ) ) );
            $st = 1;
            if ( $vins->have_posts() ) : while ( $vins->have_posts() ) : $vins->the_post();
                $prix = get_post_meta( get_the_ID(), 'lcd_prix', true );
                $ingr = get_post_meta( get_the_ID(), 'lcd_ingredients', true );
                ?>
                <article class="lcd-product-card lcd-animate-fadeInUp lcd-stagger-<?php echo min( $st, 4 ); ?>">
                    <div class="lcd-card-image lcd-img-zoom">
                        <?php
                        $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'lcd-card' );
                        $fallback  = 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=600&h=450&fit=crop&q=80';
                        ?>
                        <img src="<?php echo esc_url( $thumb_url ? $thumb_url : $fallback ); ?>" alt="<?php the_title_attribute(); ?>" onerror="this.onerror=null;this.src='<?php echo esc_url( $fallback ); ?>';" />
                    </div>
                    <div class="lcd-card-body">
                        <h3 class="lcd-card-title"><?php echo esc_html( lcd_post_title() ); ?></h3>
                        <p class="lcd-card-excerpt"><?php echo esc_html( lcd_post_excerpt( get_the_ID(), 15 ) ); ?></p>
                        <?php if ( $ingr ) : ?><p class="lcd-card-ingredients"><?php echo esc_html( wp_trim_words( $ingr, 12 ) ); ?></p><?php endif; ?>
                        <?php if ( $prix ) : ?><span class="lcd-card-price"><?php echo number_format( (float) $prix, 0, ',', ' ' ); ?> $</span><?php endif; ?>
                    </div>
                </article>
                <?php $st++;
            endwhile; wp_reset_postdata(); endif; ?>
        </div>
    </div>
</section>

<!-- CTA RÉSERVATION -->
<section class="lcd-section lcd-section-dark" style="text-align:center;">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'reserve_hero_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'menu_cta_reserve' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>" class="lcd-btn lcd-btn-primary lcd-animate-fadeInUp"><?php echo esc_html( lcd_t( 'menu_cta_reserve' ) ); ?></a>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="lcd-newsletter" id="newsletter">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'newsletter_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'newsletter_title_menu' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'newsletter_desc_menu' ) ); ?></p>
        </div>
        <form class="lcd-newsletter-form lcd-animate-fadeInUp lcd-stagger-2" action="#newsletter" method="post">
            <input type="email" name="lcd_newsletter_email" placeholder="<?php echo esc_attr( lcd_t( 'newsletter_placeholder' ) ); ?>" aria-label="Email" required />
            <button type="submit"><?php echo esc_html( lcd_t( 'newsletter_button' ) ); ?></button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
