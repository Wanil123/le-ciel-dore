<?php
/**
 * Template : Page À Propos — Bilingue FR/EN
 *
 * @package LeCielDore
 */

get_header(); ?>

<!-- HERO À PROPOS -->
<section class="lcd-hero lcd-hero-short">
    <div class="lcd-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=1920&h=900&fit=crop&q=80');"></div>
    <div class="lcd-hero-overlay"></div>
    <div class="lcd-hero-content">
        <div class="lcd-hero-subtitle"><?php echo esc_html( lcd_t( 'about_hero_overline' ) ); ?></div>
        <h1 class="lcd-animate-shimmer"><?php echo esc_html( lcd_t( 'about_hero_title' ) ); ?></h1>
        <p class="lcd-hero-description"><?php echo esc_html( lcd_t( 'about_hero_desc' ) ); ?></p>
    </div>
</section>

<!-- NOTRE HISTOIRE -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'about_story_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'about_story_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-chef-section">
            <div class="lcd-chef-image lcd-animate-slideLeft">
                <img src="https://images.unsplash.com/photo-1550966871-3ed3cdb51f3a?w=600&h=750&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_story_title' ) ); ?>" />
            </div>
            <div class="lcd-chef-body lcd-animate-slideRight">
                <h3 class="lcd-chef-name"><?php echo esc_html( lcd_t( 'about_story_subtitle' ) ); ?></h3>
                <span class="lcd-chef-role"><?php echo esc_html( lcd_t( 'about_story_since' ) ); ?></span>
                <p><?php echo esc_html( lcd_t( 'about_story_p1' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'about_story_p2' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'about_story_p3' ) ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- NOS VALEURS -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'about_values_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'about_values_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-info-grid">
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-1">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'about_value_1_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'about_value_1_desc' ) ); ?></p>
            </div>
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-2">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'about_value_2_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'about_value_2_desc' ) ); ?></p>
            </div>
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-3">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'about_value_3_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'about_value_3_desc' ) ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- L'ÉQUIPE -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'about_team_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'about_team_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'about_team_desc' ) ); ?></p>
        </div>
        <div class="lcd-team-grid">
            <!-- Chef Exécutif -->
            <div class="lcd-team-card lcd-animate-fadeInUp lcd-stagger-1">
                <div class="lcd-team-image lcd-img-zoom">
                    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400&h=500&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'team_chef_name' ) ); ?>" />
                </div>
                <div class="lcd-team-body">
                    <h3><?php echo esc_html( lcd_t( 'team_chef_name' ) ); ?></h3>
                    <span class="lcd-team-role"><?php echo esc_html( lcd_t( 'team_chef_role' ) ); ?></span>
                    <p><?php echo esc_html( lcd_t( 'team_chef_bio' ) ); ?></p>
                </div>
            </div>

            <!-- Sous-Chef -->
            <div class="lcd-team-card lcd-animate-fadeInUp lcd-stagger-2">
                <div class="lcd-team-image lcd-img-zoom">
                    <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?w=400&h=500&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'team_souschef_name' ) ); ?>" />
                </div>
                <div class="lcd-team-body">
                    <h3><?php echo esc_html( lcd_t( 'team_souschef_name' ) ); ?></h3>
                    <span class="lcd-team-role"><?php echo esc_html( lcd_t( 'team_souschef_role' ) ); ?></span>
                    <p><?php echo esc_html( lcd_t( 'team_souschef_bio' ) ); ?></p>
                </div>
            </div>

            <!-- Sommelier -->
            <div class="lcd-team-card lcd-animate-fadeInUp lcd-stagger-3">
                <div class="lcd-team-image lcd-img-zoom">
                    <img src="https://images.unsplash.com/photo-1542190891-2093d38760f2?w=400&h=500&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'team_sommelier_name' ) ); ?>" />
                </div>
                <div class="lcd-team-body">
                    <h3><?php echo esc_html( lcd_t( 'team_sommelier_name' ) ); ?></h3>
                    <span class="lcd-team-role"><?php echo esc_html( lcd_t( 'team_sommelier_role' ) ); ?></span>
                    <p><?php echo esc_html( lcd_t( 'team_sommelier_bio' ) ); ?></p>
                </div>
            </div>

            <!-- Maître d'Hôtel -->
            <div class="lcd-team-card lcd-animate-fadeInUp lcd-stagger-4">
                <div class="lcd-team-image lcd-img-zoom">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=500&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'team_maitre_name' ) ); ?>" />
                </div>
                <div class="lcd-team-body">
                    <h3><?php echo esc_html( lcd_t( 'team_maitre_name' ) ); ?></h3>
                    <span class="lcd-team-role"><?php echo esc_html( lcd_t( 'team_maitre_role' ) ); ?></span>
                    <p><?php echo esc_html( lcd_t( 'team_maitre_bio' ) ); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GALERIE -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'about_gallery_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'about_gallery_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-gallery-grid">
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-1">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_1' ) ); ?>" />
            </div>
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-2">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_2' ) ); ?>" />
            </div>
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-3">
                <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_3' ) ); ?>" />
            </div>
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-4">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_4' ) ); ?>" />
            </div>
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-1">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_5' ) ); ?>" />
            </div>
            <div class="lcd-gallery-item lcd-img-zoom lcd-animate-fadeInUp lcd-stagger-2">
                <img src="https://images.unsplash.com/photo-1551218808-94e220e084d2?w=400&h=400&fit=crop&q=80" alt="<?php echo esc_attr( lcd_t( 'about_gallery_alt_6' ) ); ?>" />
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
