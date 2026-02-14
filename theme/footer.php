<!-- FOOTER -->
<footer class="lcd-footer">
    <div class="lcd-container">
        <div class="lcd-footer-grid">
            <!-- Brand -->
            <div class="lcd-footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lcd-logo">
                    <span class="lcd-logo-icon">
                        <svg viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 2 L23.5 14.5 L36 14.5 L26 22 L29.5 35 L20 27 L10.5 35 L14 22 L4 14.5 L16.5 14.5 Z" fill="#C9A96E"/>
                        </svg>
                    </span>
                    <span class="lcd-logo-text"><?php bloginfo( 'name' ); ?></span>
                </a>
                <p><?php echo esc_html( lcd_t( 'footer_tagline' ) ); ?></p>
                <div class="lcd-footer-social">
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.5"/></svg>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="TripAdvisor">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="6.5" cy="13.5" r="3"/><circle cx="17.5" cy="13.5" r="3"/><path d="M3 13.5A3.5 3.5 0 0 1 6.5 10h11a3.5 3.5 0 0 1 3.5 3.5"/><path d="M12 6v4"/><path d="M9 3h6"/></svg>
                    </a>
                </div>
            </div>

            <!-- Navigation -->
            <div class="lcd-footer-col">
                <h4><?php echo esc_html( lcd_t( 'footer_nav_title' ) ); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_home' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/la-carte/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_menu' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_about' ) ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_reservations' ) ); ?></a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="lcd-footer-col">
                <h4><?php echo esc_html( lcd_t( 'footer_services_title' ) ); ?></h4>
                <ul>
                    <li><a href="#newsletter"><?php echo esc_html( lcd_t( 'footer_service_newsletter' ) ); ?></a></li>
                    <li><a href="#"><?php echo esc_html( lcd_t( 'footer_service_private_events' ) ); ?></a></li>
                    <li><a href="#"><?php echo esc_html( lcd_t( 'footer_service_catering' ) ); ?></a></li>
                    <li><a href="#"><?php echo esc_html( lcd_t( 'footer_service_wine_cellar' ) ); ?></a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="lcd-footer-col">
                <h4><?php echo esc_html( lcd_t( 'footer_contact_title' ) ); ?></h4>
                <p><?php echo esc_html( lcd_t( 'footer_address' ) ); ?></p>
                <p><a href="mailto:reservations@le-ciel-dore.com"><?php echo esc_html( lcd_t( 'footer_email' ) ); ?></a></p>
                <p><a href="tel:+15149876543"><?php echo esc_html( lcd_t( 'footer_phone' ) ); ?></a></p>
            </div>
        </div>

        <div class="lcd-footer-bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> Le Ciel Doré — <?php echo esc_html( lcd_t( 'footer_copyright' ) ); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
