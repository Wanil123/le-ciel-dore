<?php
/**
 * Template : Page Réservations — Bilingue FR/EN
 *
 * @package LeCielDore
 */

get_header(); ?>

<!-- HERO RÉSERVATIONS -->
<section class="lcd-hero lcd-hero-short">
    <div class="lcd-hero-bg" style="background-image: url('https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1920&h=900&fit=crop&q=80');"></div>
    <div class="lcd-hero-overlay"></div>
    <div class="lcd-hero-content">
        <div class="lcd-hero-subtitle"><?php echo esc_html( lcd_t( 'reservations_hero_overline' ) ); ?></div>
        <h1 class="lcd-animate-shimmer"><?php echo esc_html( lcd_t( 'reservations_hero_title' ) ); ?></h1>
        <p class="lcd-hero-description"><?php echo esc_html( lcd_t( 'reservations_hero_desc' ) ); ?></p>
    </div>
</section>

<!-- FORMULAIRE DE RÉSERVATION -->
<section class="lcd-section">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'reservations_form_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'reservations_form_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
            <p><?php echo esc_html( lcd_t( 'reservations_form_desc' ) ); ?></p>
        </div>

        <div class="lcd-reservation-wrapper lcd-animate-fadeInUp lcd-stagger-2">
            <form class="lcd-reservation-form" action="#" method="post" id="lcd-reservation-form">
                <div class="lcd-form-grid">
                    <!-- Nom -->
                    <div class="lcd-form-group">
                        <label for="lcd-name"><?php echo esc_html( lcd_t( 'form_name_label' ) ); ?></label>
                        <input type="text" id="lcd-name" name="lcd_name" placeholder="<?php echo esc_attr( lcd_t( 'form_name_placeholder' ) ); ?>" required />
                    </div>

                    <!-- Email -->
                    <div class="lcd-form-group">
                        <label for="lcd-email"><?php echo esc_html( lcd_t( 'form_email_label' ) ); ?></label>
                        <input type="email" id="lcd-email" name="lcd_email" placeholder="<?php echo esc_attr( lcd_t( 'form_email_placeholder' ) ); ?>" required />
                    </div>

                    <!-- Téléphone -->
                    <div class="lcd-form-group">
                        <label for="lcd-phone"><?php echo esc_html( lcd_t( 'form_phone_label' ) ); ?></label>
                        <input type="tel" id="lcd-phone" name="lcd_phone" placeholder="<?php echo esc_attr( lcd_t( 'form_phone_placeholder' ) ); ?>" required />
                    </div>

                    <!-- Date -->
                    <div class="lcd-form-group">
                        <label for="lcd-date"><?php echo esc_html( lcd_t( 'form_date_label' ) ); ?></label>
                        <input type="date" id="lcd-date" name="lcd_date" required />
                    </div>

                    <!-- Heure -->
                    <div class="lcd-form-group">
                        <label for="lcd-time"><?php echo esc_html( lcd_t( 'form_time_label' ) ); ?></label>
                        <select id="lcd-time" name="lcd_time" required>
                            <option value=""><?php echo esc_html( lcd_t( 'form_time_placeholder' ) ); ?></option>
                            <option value="11:30">11:30</option>
                            <option value="12:00">12:00</option>
                            <option value="12:30">12:30</option>
                            <option value="13:00">13:00</option>
                            <option value="13:30">13:30</option>
                            <option value="17:30">17:30</option>
                            <option value="18:00">18:00</option>
                            <option value="18:30">18:30</option>
                            <option value="19:00">19:00</option>
                            <option value="19:30">19:30</option>
                            <option value="20:00">20:00</option>
                            <option value="20:30">20:30</option>
                            <option value="21:00">21:00</option>
                        </select>
                    </div>

                    <!-- Nombre de convives -->
                    <div class="lcd-form-group">
                        <label for="lcd-guests"><?php echo esc_html( lcd_t( 'form_guests_label' ) ); ?></label>
                        <select id="lcd-guests" name="lcd_guests" required>
                            <option value=""><?php echo esc_html( lcd_t( 'form_guests_placeholder' ) ); ?></option>
                            <option value="1">1 <?php echo esc_html( lcd_t( 'form_guest_singular' ) ); ?></option>
                            <option value="2">2 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="3">3 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="4">4 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="5">5 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="6">6 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="7">7 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="8">8 <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                            <option value="9+">9+ <?php echo esc_html( lcd_t( 'form_guests_plural' ) ); ?></option>
                        </select>
                    </div>
                </div>

                <!-- Occasion spéciale -->
                <div class="lcd-form-group lcd-form-full">
                    <label for="lcd-occasion"><?php echo esc_html( lcd_t( 'form_occasion_label' ) ); ?></label>
                    <select id="lcd-occasion" name="lcd_occasion">
                        <option value=""><?php echo esc_html( lcd_t( 'form_occasion_none' ) ); ?></option>
                        <option value="birthday"><?php echo esc_html( lcd_t( 'form_occasion_birthday' ) ); ?></option>
                        <option value="anniversary"><?php echo esc_html( lcd_t( 'form_occasion_anniversary' ) ); ?></option>
                        <option value="business"><?php echo esc_html( lcd_t( 'form_occasion_business' ) ); ?></option>
                        <option value="romantic"><?php echo esc_html( lcd_t( 'form_occasion_romantic' ) ); ?></option>
                        <option value="other"><?php echo esc_html( lcd_t( 'form_occasion_other' ) ); ?></option>
                    </select>
                </div>

                <!-- Message -->
                <div class="lcd-form-group lcd-form-full">
                    <label for="lcd-message"><?php echo esc_html( lcd_t( 'form_message_label' ) ); ?></label>
                    <textarea id="lcd-message" name="lcd_message" rows="4" placeholder="<?php echo esc_attr( lcd_t( 'form_message_placeholder' ) ); ?>"></textarea>
                </div>

                <button type="submit" class="lcd-btn lcd-btn-primary lcd-btn-full"><?php echo esc_html( lcd_t( 'form_submit_button' ) ); ?></button>
            </form>

            <div class="lcd-form-success" id="lcd-form-success" style="display:none;">
                <div class="lcd-success-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'form_success_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'form_success_desc' ) ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- INFORMATIONS PRATIQUES -->
<section class="lcd-section lcd-section-cream">
    <div class="lcd-container">
        <div class="lcd-section-header lcd-animate-fadeInUp">
            <span class="lcd-overline"><?php echo esc_html( lcd_t( 'reservations_info_overline' ) ); ?></span>
            <h2><?php echo esc_html( lcd_t( 'reservations_info_title' ) ); ?></h2>
            <div class="lcd-divider"></div>
        </div>
        <div class="lcd-info-grid">
            <!-- Horaires -->
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-1">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'info_hours_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'info_hours_lunch' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'info_hours_dinner' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'info_hours_closed' ) ); ?></p>
            </div>

            <!-- Adresse -->
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-2">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'info_address_title' ) ); ?></h3>
                <p><?php echo esc_html( lcd_t( 'info_address_line1' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'info_address_line2' ) ); ?></p>
                <p><?php echo esc_html( lcd_t( 'info_address_parking' ) ); ?></p>
            </div>

            <!-- Contact -->
            <div class="lcd-info-card lcd-animate-fadeInUp lcd-stagger-3">
                <div class="lcd-info-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <h3><?php echo esc_html( lcd_t( 'info_contact_title' ) ); ?></h3>
                <p><a href="tel:+15149876543"><?php echo esc_html( lcd_t( 'info_contact_phone' ) ); ?></a></p>
                <p><a href="mailto:reservations@le-ciel-dore.com"><?php echo esc_html( lcd_t( 'info_contact_email' ) ); ?></a></p>
                <p><?php echo esc_html( lcd_t( 'info_contact_response' ) ); ?></p>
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
