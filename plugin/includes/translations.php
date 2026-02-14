<?php
/**
 * Système de traduction bilingue FR/EN
 * Détecte automatiquement la langue du navigateur de l'utilisateur
 * Permet de basculer via ?lang=fr ou ?lang=en, stocke le choix en cookie
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enregistre le cookie de langue tôt (avant l'envoi des headers)
 */
if ( ! function_exists( 'lcd_set_lang_cookie' ) ) :
function lcd_set_lang_cookie() {
    if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'fr', 'en' ), true ) ) {
        $lang = sanitize_text_field( $_GET['lang'] );
        setcookie( 'lcd_lang', $lang, time() + ( 365 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN );
        $_COOKIE['lcd_lang'] = $lang;
    }
}
add_action( 'init', 'lcd_set_lang_cookie' );
endif;

if ( ! function_exists( 'lcd_get_lang' ) ) :
/**
 * Détecte et retourne la langue active (fr ou en)
 * Priorité : 1) Paramètre URL  2) Cookie  3) Navigateur  4) Défaut FR
 *
 * @return string 'fr' ou 'en'
 */
function lcd_get_lang() {
    // 1. Paramètre URL ?lang=
    if ( isset( $_GET['lang'] ) && in_array( $_GET['lang'], array( 'fr', 'en' ), true ) ) {
        return sanitize_text_field( $_GET['lang'] );
    }

    // 2. Cookie existant
    if ( isset( $_COOKIE['lcd_lang'] ) && in_array( $_COOKIE['lcd_lang'], array( 'fr', 'en' ), true ) ) {
        return $_COOKIE['lcd_lang'];
    }

    // 3. Détection navigateur (Accept-Language header)
    if ( isset( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) {
        $browser_lang = substr( $_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2 );
        if ( $browser_lang === 'en' ) {
            return 'en';
        }
    }

    // 4. Défaut : français
    return 'fr';
}
endif;

/**
 * Retourne la traduction d'une clé selon la langue active
 *
 * @param string $key La clé de traduction
 * @return string Le texte traduit
 */
if ( ! function_exists( 'lcd_t' ) ) :
function lcd_t( $key ) {
    static $lang = null;
    static $translations = null;

    if ( $lang === null ) {
        $lang = lcd_get_lang();
    }

    if ( $translations === null ) {
        $translations = lcd_get_translations();
    }

    if ( isset( $translations[ $key ][ $lang ] ) ) {
        return $translations[ $key ][ $lang ];
    }

    // Fallback FR
    if ( isset( $translations[ $key ]['fr'] ) ) {
        return $translations[ $key ]['fr'];
    }

    return $key;
}
endif;

/**
 * Retourne l'URL avec le paramètre de langue
 *
 * @param string $lang La langue cible
 * @return string L'URL avec le paramètre lang
 */
function lcd_lang_url( $lang ) {
    return add_query_arg( 'lang', $lang );
}

/**
 * Dictionnaire complet de traductions FR/EN
 *
 * @return array
 */
function lcd_get_translations() {
    return array(

        // ===== GÉNÉRAL =====
        'site_tagline' => array(
            'fr' => 'L\'Art de la Gastronomie Méditerranéenne',
            'en' => 'The Art of Mediterranean Gastronomy',
        ),

        // ===== NAVIGATION =====
        'nav_home' => array(
            'fr' => 'Accueil',
            'en' => 'Home',
        ),
        'nav_menu' => array(
            'fr' => 'La Carte',
            'en' => 'The Menu',
        ),
        'nav_about' => array(
            'fr' => 'À Propos',
            'en' => 'About',
        ),
        'nav_reservations' => array(
            'fr' => 'Réservations',
            'en' => 'Reservations',
        ),

        // ===== PAGE D'ACCUEIL (front-page.php) =====
        'hero_welcome' => array(
            'fr' => 'Bienvenue au',
            'en' => 'Welcome to',
        ),
        'hero_description' => array(
            'fr' => 'Laissez-vous emporter par une expérience culinaire d\'exception, où les saveurs de la Méditerranée se marient à l\'élégance d\'un art de vivre raffiné. Chaque plat est une invitation au voyage.',
            'en' => 'Let yourself be swept away by an exceptional culinary experience, where the flavours of the Mediterranean blend with the elegance of a refined art de vivre. Each dish is an invitation to journey.',
        ),
        'hero_cta_menu' => array(
            'fr' => 'Découvrir la Carte',
            'en' => 'Explore the Menu',
        ),
        'hero_cta_reserve' => array(
            'fr' => 'Réserver une Table',
            'en' => 'Reserve a Table',
        ),

        // --- Section Plats Vedettes ---
        'featured_dishes_overline' => array(
            'fr' => 'Nos Créations',
            'en' => 'Our Creations',
        ),
        'featured_dishes_title' => array(
            'fr' => 'Plats Signatures',
            'en' => 'Signature Dishes',
        ),
        'featured_dishes_desc' => array(
            'fr' => 'Les créations emblématiques de notre Chef, sublimant les plus beaux produits de la Méditerranée avec audace et finesse.',
            'en' => 'The iconic creations of our Chef, elevating the finest Mediterranean ingredients with boldness and finesse.',
        ),
        'coming_soon_dishes' => array(
            'fr' => 'Les plats arrivent bientôt. Restez à l\'écoute.',
            'en' => 'Dishes coming soon. Stay tuned.',
        ),

        // --- Section Chef ---
        'chef_overline' => array(
            'fr' => 'L\'Âme de la Maison',
            'en' => 'The Soul of the House',
        ),
        'chef_title' => array(
            'fr' => 'Notre Chef',
            'en' => 'Our Chef',
        ),
        'chef_name' => array(
            'fr' => 'Antoine Beaumont',
            'en' => 'Antoine Beaumont',
        ),
        'chef_role' => array(
            'fr' => 'Chef Exécutif',
            'en' => 'Executive Chef',
        ),
        'chef_bio_1' => array(
            'fr' => 'Formé dans les plus grandes maisons étoilées de France et d\'Italie, le Chef Antoine Beaumont a consacré plus de vingt ans à perfectionner son art. Sa cuisine, profondément enracinée dans la tradition méditerranéenne, se distingue par une quête perpétuelle de l\'harmonie entre les saveurs, les textures et les saisons.',
            'en' => 'Trained in the most acclaimed starred establishments of France and Italy, Chef Antoine Beaumont has devoted over twenty years to perfecting his craft. His cuisine, deeply rooted in Mediterranean tradition, is distinguished by a perpetual quest for harmony between flavours, textures and seasons.',
        ),
        'chef_bio_2' => array(
            'fr' => 'Au Ciel Doré, il compose chaque plat comme une oeuvre éphémère — un hommage aux producteurs d\'exception et aux terroirs généreux qui l\'inspirent chaque jour.',
            'en' => 'At Le Ciel Doré, he composes each dish as an ephemeral masterpiece — a tribute to the exceptional producers and generous terroirs that inspire him every day.',
        ),
        'chef_quote' => array(
            'fr' => '« La cuisine, c\'est l\'art de transformer la générosité de la terre en émotions à table. »',
            'en' => '"Cuisine is the art of transforming the generosity of the earth into emotions at the table."',
        ),

        // --- Section Témoignages ---
        'testimonials_overline' => array(
            'fr' => 'Ce Qu\'ils Disent',
            'en' => 'What They Say',
        ),
        'testimonials_title' => array(
            'fr' => 'Témoignages',
            'en' => 'Testimonials',
        ),
        'testimonial_1_text' => array(
            'fr' => 'Une soirée inoubliable au Ciel Doré. Chaque plat était une symphonie de saveurs, et le service d\'une élégance rare. Un véritable joyau de la gastronomie montréalaise.',
            'en' => 'An unforgettable evening at Le Ciel Doré. Every dish was a symphony of flavours, and the service was of rare elegance. A true jewel of Montreal\'s gastronomy.',
        ),
        'testimonial_1_author' => array(
            'fr' => 'Élisabeth Moreau',
            'en' => 'Élisabeth Moreau',
        ),
        'testimonial_1_role' => array(
            'fr' => 'Critique Gastronomique',
            'en' => 'Food Critic',
        ),
        'testimonial_2_text' => array(
            'fr' => 'Le Chef Beaumont possède ce don rare de sublimer les ingrédients les plus simples en plats extraordinaires. Le menu dégustation est un voyage sensoriel que je recommande sans réserve.',
            'en' => 'Chef Beaumont possesses the rare gift of transforming the simplest ingredients into extraordinary dishes. The tasting menu is a sensory journey I recommend without reservation.',
        ),
        'testimonial_2_author' => array(
            'fr' => 'Marc-André Pelletier',
            'en' => 'Marc-André Pelletier',
        ),
        'testimonial_2_role' => array(
            'fr' => 'Sommelier Certifié',
            'en' => 'Certified Sommelier',
        ),
        'testimonial_3_text' => array(
            'fr' => 'De l\'accueil chaleureux au dernier macaron, tout était parfait. Le Ciel Doré est bien plus qu\'un restaurant — c\'est une expérience qui marque l\'âme. Nous y retournerons sans hésiter.',
            'en' => 'From the warm welcome to the last macaron, everything was perfect. Le Ciel Doré is much more than a restaurant — it is an experience that touches the soul. We will return without hesitation.',
        ),
        'testimonial_3_author' => array(
            'fr' => 'Catherine et Philippe Duval',
            'en' => 'Catherine & Philippe Duval',
        ),
        'testimonial_3_role' => array(
            'fr' => 'Clients Fidèles',
            'en' => 'Loyal Patrons',
        ),

        // ===== PAGE LA CARTE (page-la-carte.php) =====
        'menu_hero_overline' => array(
            'fr' => 'Le Ciel Doré',
            'en' => 'Le Ciel Doré',
        ),
        'menu_hero_title' => array(
            'fr' => 'La Carte',
            'en' => 'The Menu',
        ),
        'menu_hero_desc' => array(
            'fr' => 'Une carte inspirée par les saisons et les trésors de la Méditerranée, composée avec passion par le Chef Antoine Beaumont. Chaque plat célèbre la noblesse des ingrédients et le raffinement de notre savoir-faire.',
            'en' => 'A menu inspired by the seasons and the treasures of the Mediterranean, composed with passion by Chef Antoine Beaumont. Each dish celebrates the nobility of ingredients and the refinement of our expertise.',
        ),
        'menu_cta_reserve' => array(
            'fr' => 'Réserver une Table',
            'en' => 'Reserve a Table',
        ),
        'menu_cta_newsletter' => array(
            'fr' => 'S\'inscrire à l\'Infolettre',
            'en' => 'Subscribe to Newsletter',
        ),

        // --- Section Entrées ---
        'entrees_overline' => array(
            'fr' => 'Pour Commencer',
            'en' => 'To Begin',
        ),
        'entrees_title' => array(
            'fr' => 'Les Entrées',
            'en' => 'Starters',
        ),
        'entrees_desc' => array(
            'fr' => 'Des compositions délicates qui éveillent les sens et ouvrent le voyage culinaire avec élégance.',
            'en' => 'Delicate compositions that awaken the senses and open the culinary journey with elegance.',
        ),

        // --- Section Plats Principaux ---
        'plats_overline' => array(
            'fr' => 'Le Coeur du Repas',
            'en' => 'The Heart of the Meal',
        ),
        'plats_title' => array(
            'fr' => 'Les Plats',
            'en' => 'Main Courses',
        ),
        'plats_desc' => array(
            'fr' => 'Des créations audacieuses qui célèbrent les plus beaux produits de la mer et de la terre, préparées avec une précision d\'orfèvre.',
            'en' => 'Bold creations that celebrate the finest products of sea and land, prepared with jeweller\'s precision.',
        ),

        // --- Section Desserts ---
        'desserts_overline' => array(
            'fr' => 'La Touche Finale',
            'en' => 'The Final Touch',
        ),
        'desserts_title' => array(
            'fr' => 'Les Desserts',
            'en' => 'Desserts',
        ),
        'desserts_desc' => array(
            'fr' => 'Des douceurs raffinées qui clôturent le repas en apothéose, entre tradition pâtissière et inspiration contemporaine.',
            'en' => 'Refined confections that bring the meal to a glorious close, between pastry tradition and contemporary inspiration.',
        ),

        // --- Section Vins ---
        'vins_overline' => array(
            'fr' => 'La Cave',
            'en' => 'The Cellar',
        ),
        'vins_title' => array(
            'fr' => 'Les Vins',
            'en' => 'Wines',
        ),
        'vins_desc' => array(
            'fr' => 'Une sélection prestigieuse de crus et de cuvées d\'exception, curatée par notre Sommelier pour accompagner chaque plat avec justesse.',
            'en' => 'A prestigious selection of exceptional vintages and cuvées, curated by our Sommelier to complement each dish with precision.',
        ),

        // --- Label Recommandation Chef ---
        'chef_recommande_label' => array(
            'fr' => 'Recommandé par le Chef',
            'en' => 'Chef\'s Recommendation',
        ),

        // ===== PAGE À PROPOS (page-a-propos.php) =====
        'about_hero_overline' => array(
            'fr' => 'Notre Histoire',
            'en' => 'Our Story',
        ),
        'about_hero_title' => array(
            'fr' => 'À Propos',
            'en' => 'About Us',
        ),
        'about_hero_desc' => array(
            'fr' => 'Depuis son ouverture, Le Ciel Doré incarne l\'art de la gastronomie méditerranéenne dans un cadre d\'exception. Chaque détail de notre maison est pensé pour offrir une expérience inoubliable.',
            'en' => 'Since its opening, Le Ciel Doré has embodied the art of Mediterranean gastronomy in an exceptional setting. Every detail of our establishment is designed to offer an unforgettable experience.',
        ),
        'about_cta_home' => array(
            'fr' => 'Retour à l\'Accueil',
            'en' => 'Back to Home',
        ),
        'about_cta_newsletter' => array(
            'fr' => 'S\'inscrire à l\'Infolettre',
            'en' => 'Subscribe to Newsletter',
        ),

        // --- Section Histoire ---
        'histoire_overline' => array(
            'fr' => 'Nos Origines',
            'en' => 'Our Origins',
        ),
        'histoire_title' => array(
            'fr' => 'L\'Histoire du Ciel Doré',
            'en' => 'The Story of Le Ciel Doré',
        ),
        'histoire_text_1' => array(
            'fr' => 'Né de la passion du Chef Antoine Beaumont pour les saveurs authentiques de la Méditerranée, Le Ciel Doré a ouvert ses portes avec une vision claire : créer un lieu où la gastronomie devient un art de vivre. Chaque saison, notre carte se réinvente pour honorer les producteurs locaux et les trésors des terroirs méditerranéens.',
            'en' => 'Born from Chef Antoine Beaumont\'s passion for the authentic flavours of the Mediterranean, Le Ciel Doré opened its doors with a clear vision: to create a place where gastronomy becomes an art de vivre. Each season, our menu reinvents itself to honour local producers and the treasures of Mediterranean terroirs.',
        ),
        'histoire_text_2' => array(
            'fr' => 'Notre engagement envers l\'excellence se manifeste dans le choix minutieux de chaque ingrédient, la maîtrise de techniques culinaires séculaires et la recherche constante de l\'harmonie parfaite entre tradition et innovation. Au Ciel Doré, chaque repas est une célébration des sens.',
            'en' => 'Our commitment to excellence is reflected in the meticulous selection of every ingredient, the mastery of time-honoured culinary techniques and the constant pursuit of perfect harmony between tradition and innovation. At Le Ciel Doré, every meal is a celebration of the senses.',
        ),
        'histoire_quote' => array(
            'fr' => '« Un grand restaurant ne nourrit pas seulement le corps — il nourrit l\'âme. »',
            'en' => '"A great restaurant does not merely nourish the body — it nourishes the soul."',
        ),

        // --- Section Équipe ---
        'equipe_overline' => array(
            'fr' => 'Les Artisans du Goût',
            'en' => 'The Artisans of Taste',
        ),
        'equipe_title' => array(
            'fr' => 'Notre Équipe',
            'en' => 'Our Team',
        ),
        'equipe_desc' => array(
            'fr' => 'Des professionnels passionnés, unis par le même engagement envers l\'excellence et le plaisir de nos convives.',
            'en' => 'Passionate professionals, united by the same commitment to excellence and the delight of our guests.',
        ),
        'team_member_1_name' => array(
            'fr' => 'Antoine Beaumont',
            'en' => 'Antoine Beaumont',
        ),
        'team_member_1_role' => array(
            'fr' => 'Chef Exécutif',
            'en' => 'Executive Chef',
        ),
        'team_member_2_name' => array(
            'fr' => 'Marie-Claire Dubois',
            'en' => 'Marie-Claire Dubois',
        ),
        'team_member_2_role' => array(
            'fr' => 'Sous-Chef',
            'en' => 'Sous Chef',
        ),
        'team_member_3_name' => array(
            'fr' => 'Jean-Philippe Laurent',
            'en' => 'Jean-Philippe Laurent',
        ),
        'team_member_3_role' => array(
            'fr' => 'Sommelier',
            'en' => 'Sommelier',
        ),
        'team_member_4_name' => array(
            'fr' => 'Isabelle Fontaine',
            'en' => 'Isabelle Fontaine',
        ),
        'team_member_4_role' => array(
            'fr' => 'Maître d\'Hôtel',
            'en' => 'Maître d\'Hôtel',
        ),

        // ===== PAGE RÉSERVATIONS (page-reservations.php) =====
        'reserve_hero_overline' => array(
            'fr' => 'Votre Table Vous Attend',
            'en' => 'Your Table Awaits',
        ),
        'reserve_hero_title' => array(
            'fr' => 'Réservations',
            'en' => 'Reservations',
        ),
        'reserve_hero_desc' => array(
            'fr' => 'Réservez votre table au Ciel Doré et laissez-nous composer pour vous une soirée d\'exception. Chaque moment passé dans notre maison est pensé pour émerveiller.',
            'en' => 'Reserve your table at Le Ciel Doré and let us compose an exceptional evening for you. Every moment spent in our establishment is designed to enchant.',
        ),
        'reserve_cta_menu' => array(
            'fr' => 'Voir la Carte',
            'en' => 'View the Menu',
        ),
        'reserve_cta_newsletter' => array(
            'fr' => 'S\'inscrire à l\'Infolettre',
            'en' => 'Subscribe to Newsletter',
        ),

        // --- Section Formulaire ---
        'form_overline' => array(
            'fr' => 'Réservez Maintenant',
            'en' => 'Reserve Now',
        ),
        'form_title' => array(
            'fr' => 'Formulaire de Réservation',
            'en' => 'Reservation Form',
        ),
        'form_desc' => array(
            'fr' => 'Remplissez le formulaire ci-dessous et notre équipe confirmera votre réservation dans les plus brefs délais.',
            'en' => 'Fill out the form below and our team will confirm your reservation as soon as possible.',
        ),
        'form_name' => array(
            'fr' => 'Nom complet',
            'en' => 'Full Name',
        ),
        'form_email' => array(
            'fr' => 'Adresse courriel',
            'en' => 'Email Address',
        ),
        'form_phone' => array(
            'fr' => 'Téléphone',
            'en' => 'Phone Number',
        ),
        'form_date' => array(
            'fr' => 'Date souhaitée',
            'en' => 'Preferred Date',
        ),
        'form_time' => array(
            'fr' => 'Heure souhaitée',
            'en' => 'Preferred Time',
        ),
        'form_guests' => array(
            'fr' => 'Nombre de convives',
            'en' => 'Number of Guests',
        ),
        'form_message' => array(
            'fr' => 'Demandes spéciales ou allergies',
            'en' => 'Special Requests or Allergies',
        ),
        'form_submit' => array(
            'fr' => 'Confirmer la Réservation',
            'en' => 'Confirm Reservation',
        ),
        'form_success_message' => array(
            'fr' => 'Merci pour votre réservation. Notre équipe vous contactera sous peu pour confirmer les détails de votre soirée.',
            'en' => 'Thank you for your reservation. Our team will contact you shortly to confirm the details of your evening.',
        ),

        // --- Section Informations ---
        'info_overline' => array(
            'fr' => 'Informations Pratiques',
            'en' => 'Practical Information',
        ),
        'info_title' => array(
            'fr' => 'Nous Trouver',
            'en' => 'Find Us',
        ),
        'info_hours_title' => array(
            'fr' => 'Heures d\'Ouverture',
            'en' => 'Opening Hours',
        ),
        'info_hours_lunch' => array(
            'fr' => 'Déjeuner : 11 h 30 – 14 h 30',
            'en' => 'Lunch: 11:30 AM – 2:30 PM',
        ),
        'info_hours_dinner' => array(
            'fr' => 'Dîner : 17 h 30 – 22 h 30',
            'en' => 'Dinner: 5:30 PM – 10:30 PM',
        ),
        'info_hours_closed' => array(
            'fr' => 'Fermé le lundi',
            'en' => 'Closed on Mondays',
        ),
        'info_address_title' => array(
            'fr' => 'Adresse',
            'en' => 'Address',
        ),
        'info_address' => array(
            'fr' => '456 Avenue du Mont-Royal, Montréal, QC H2J 1W7',
            'en' => '456 Avenue du Mont-Royal, Montréal, QC H2J 1W7',
        ),
        'info_phone_title' => array(
            'fr' => 'Téléphone',
            'en' => 'Phone',
        ),
        'info_phone' => array(
            'fr' => '+1 (514) 987-6543',
            'en' => '+1 (514) 987-6543',
        ),
        'info_email_address' => array(
            'fr' => 'reservations@le-ciel-dore.com',
            'en' => 'reservations@le-ciel-dore.com',
        ),

        // ===== NEWSLETTER (partagé) =====
        'newsletter_overline' => array(
            'fr' => 'Infolettre',
            'en' => 'Newsletter',
        ),
        'newsletter_title_home' => array(
            'fr' => 'Restez Inspiré',
            'en' => 'Stay Inspired',
        ),
        'newsletter_title_menu' => array(
            'fr' => 'Saveurs en Avant-Première',
            'en' => 'A Preview of Flavours',
        ),
        'newsletter_title_about' => array(
            'fr' => 'Rejoignez la Table',
            'en' => 'Join the Table',
        ),
        'newsletter_title_reserve' => array(
            'fr' => 'Ne Manquez Rien',
            'en' => 'Don\'t Miss a Thing',
        ),
        'newsletter_desc_home' => array(
            'fr' => 'Inscrivez-vous pour recevoir en exclusivité nos menus saisonniers, les événements du Ciel Doré et les inspirations culinaires de notre Chef.',
            'en' => 'Subscribe to receive exclusive seasonal menus, Le Ciel Doré events and culinary inspirations from our Chef.',
        ),
        'newsletter_desc_menu' => array(
            'fr' => 'Recevez en primeur les nouveautés de notre carte, les accords mets-vins de notre Sommelier et les créations éphémères du Chef.',
            'en' => 'Be the first to discover our menu additions, our Sommelier\'s food and wine pairings and the Chef\'s ephemeral creations.',
        ),
        'newsletter_desc_about' => array(
            'fr' => 'Inscrivez-vous pour découvrir les coulisses de notre maison, les portraits de notre équipe et les histoires qui façonnent Le Ciel Doré.',
            'en' => 'Subscribe to discover behind the scenes of our establishment, portraits of our team and the stories that shape Le Ciel Doré.',
        ),
        'newsletter_desc_reserve' => array(
            'fr' => 'Rejoignez notre cercle privilégié pour être informé de nos soirées spéciales, dégustations privées et événements exclusifs.',
            'en' => 'Join our privileged circle to be informed of our special evenings, private tastings and exclusive events.',
        ),
        'newsletter_placeholder' => array(
            'fr' => 'Votre adresse courriel',
            'en' => 'Your email address',
        ),
        'newsletter_button' => array(
            'fr' => 'S\'inscrire',
            'en' => 'Subscribe',
        ),

        // ===== FOOTER =====
        'footer_tagline' => array(
            'fr' => 'L\'Art de la Gastronomie Méditerranéenne',
            'en' => 'The Art of Mediterranean Gastronomy',
        ),
        'footer_nav_title' => array(
            'fr' => 'Navigation',
            'en' => 'Navigation',
        ),
        'footer_services_title' => array(
            'fr' => 'Services',
            'en' => 'Services',
        ),
        'footer_contact_title' => array(
            'fr' => 'Contact',
            'en' => 'Contact',
        ),
        'footer_service_newsletter' => array(
            'fr' => 'Infolettre',
            'en' => 'Newsletter',
        ),
        'footer_service_private_events' => array(
            'fr' => 'Événements Privés',
            'en' => 'Private Events',
        ),
        'footer_service_catering' => array(
            'fr' => 'Service Traiteur',
            'en' => 'Catering Service',
        ),
        'footer_service_wine_cellar' => array(
            'fr' => 'Cave à Vins',
            'en' => 'Wine Cellar',
        ),
        'footer_address' => array(
            'fr' => '456 Avenue du Mont-Royal, Montréal, QC H2J 1W7',
            'en' => '456 Avenue du Mont-Royal, Montréal, QC H2J 1W7',
        ),
        'footer_email' => array(
            'fr' => 'reservations@le-ciel-dore.com',
            'en' => 'reservations@le-ciel-dore.com',
        ),
        'footer_phone' => array(
            'fr' => '+1 (514) 987-6543',
            'en' => '+1 (514) 987-6543',
        ),
        'footer_copyright' => array(
            'fr' => 'Tous droits réservés.',
            'en' => 'All rights reserved.',
        ),

        // ===== BANNIÈRE =====
        'banner_close' => array(
            'fr' => 'Fermer',
            'en' => 'Close',
        ),

        // ===== CLÉS TEMPLATES — À PROPOS (page-a-propos.php) =====
        'about_story_overline' => array(
            'fr' => 'Nos Origines',
            'en' => 'Our Origins',
        ),
        'about_story_title' => array(
            'fr' => 'L\'Histoire du Ciel Doré',
            'en' => 'The Story of Le Ciel Doré',
        ),
        'about_story_subtitle' => array(
            'fr' => 'Une Passion Méditerranéenne',
            'en' => 'A Mediterranean Passion',
        ),
        'about_story_since' => array(
            'fr' => 'Depuis 2010 à Montréal',
            'en' => 'Since 2010 in Montréal',
        ),
        'about_story_p1' => array(
            'fr' => 'Né de la passion du Chef Antoine Beaumont pour les saveurs authentiques de la Méditerranée, Le Ciel Doré a ouvert ses portes avec une vision claire : créer un lieu où la gastronomie devient un art de vivre.',
            'en' => 'Born from Chef Antoine Beaumont\'s passion for the authentic flavours of the Mediterranean, Le Ciel Doré opened its doors with a clear vision: to create a place where gastronomy becomes an art de vivre.',
        ),
        'about_story_p2' => array(
            'fr' => 'Chaque saison, notre carte se réinvente pour honorer les producteurs locaux et les trésors des terroirs méditerranéens. Notre engagement envers l\'excellence se manifeste dans le choix minutieux de chaque ingrédient.',
            'en' => 'Each season, our menu reinvents itself to honour local producers and the treasures of Mediterranean terroirs. Our commitment to excellence is reflected in the meticulous selection of every ingredient.',
        ),
        'about_story_p3' => array(
            'fr' => 'Au Ciel Doré, la maîtrise de techniques culinaires séculaires et la recherche constante de l\'harmonie parfaite entre tradition et innovation font de chaque repas une célébration des sens.',
            'en' => 'At Le Ciel Doré, the mastery of time-honoured culinary techniques and the constant pursuit of perfect harmony between tradition and innovation make every meal a celebration of the senses.',
        ),

        // --- Valeurs ---
        'about_values_overline' => array(
            'fr' => 'Notre Philosophie',
            'en' => 'Our Philosophy',
        ),
        'about_values_title' => array(
            'fr' => 'Nos Valeurs',
            'en' => 'Our Values',
        ),
        'about_value_1_title' => array(
            'fr' => 'Excellence',
            'en' => 'Excellence',
        ),
        'about_value_1_desc' => array(
            'fr' => 'Chaque détail compte. De la sélection des ingrédients au dressage de l\'assiette, nous recherchons la perfection dans chaque geste.',
            'en' => 'Every detail matters. From selecting ingredients to plating, we pursue perfection in every gesture.',
        ),
        'about_value_2_title' => array(
            'fr' => 'Authenticité',
            'en' => 'Authenticity',
        ),
        'about_value_2_desc' => array(
            'fr' => 'Nous honorons les traditions culinaires méditerranéennes tout en les réinterprétant avec créativité et respect des savoir-faire ancestraux.',
            'en' => 'We honour Mediterranean culinary traditions while reinterpreting them with creativity and respect for ancestral expertise.',
        ),
        'about_value_3_title' => array(
            'fr' => 'Hospitalité',
            'en' => 'Hospitality',
        ),
        'about_value_3_desc' => array(
            'fr' => 'L\'accueil chaleureux est au cœur de notre identité. Chaque convive est reçu comme un invité d\'honneur dans notre maison.',
            'en' => 'Warm hospitality is at the heart of our identity. Every guest is welcomed as an honoured visitor in our establishment.',
        ),

        // --- Équipe ---
        'about_team_overline' => array(
            'fr' => 'Les Artisans du Goût',
            'en' => 'The Artisans of Taste',
        ),
        'about_team_title' => array(
            'fr' => 'Notre Équipe',
            'en' => 'Our Team',
        ),
        'about_team_desc' => array(
            'fr' => 'Des professionnels passionnés, unis par le même engagement envers l\'excellence et le plaisir de nos convives.',
            'en' => 'Passionate professionals, united by the same commitment to excellence and the delight of our guests.',
        ),
        'team_chef_name' => array(
            'fr' => 'Antoine Beaumont',
            'en' => 'Antoine Beaumont',
        ),
        'team_chef_role' => array(
            'fr' => 'Chef Exécutif',
            'en' => 'Executive Chef',
        ),
        'team_chef_bio' => array(
            'fr' => 'Formé dans les plus grandes maisons étoilées de France et d\'Italie, le Chef Beaumont apporte 20 ans d\'expertise culinaire méditerranéenne.',
            'en' => 'Trained in the finest starred establishments of France and Italy, Chef Beaumont brings 20 years of Mediterranean culinary expertise.',
        ),
        'team_souschef_name' => array(
            'fr' => 'Marie-Claire Dubois',
            'en' => 'Marie-Claire Dubois',
        ),
        'team_souschef_role' => array(
            'fr' => 'Sous-Chef',
            'en' => 'Sous Chef',
        ),
        'team_souschef_bio' => array(
            'fr' => 'Spécialiste de la pâtisserie fine et des desserts d\'exception, Marie-Claire apporte une touche de douceur et de créativité à chaque service.',
            'en' => 'Specialist in fine pastry and exceptional desserts, Marie-Claire brings a touch of sweetness and creativity to every service.',
        ),
        'team_sommelier_name' => array(
            'fr' => 'Jean-Philippe Laurent',
            'en' => 'Jean-Philippe Laurent',
        ),
        'team_sommelier_role' => array(
            'fr' => 'Sommelier',
            'en' => 'Sommelier',
        ),
        'team_sommelier_bio' => array(
            'fr' => 'Avec sa connaissance encyclopédique des vins méditerranéens, Jean-Philippe compose des accords mets-vins qui subliment chaque plat.',
            'en' => 'With his encyclopedic knowledge of Mediterranean wines, Jean-Philippe creates food and wine pairings that elevate every dish.',
        ),
        'team_maitre_name' => array(
            'fr' => 'Isabelle Fontaine',
            'en' => 'Isabelle Fontaine',
        ),
        'team_maitre_role' => array(
            'fr' => 'Maître d\'Hôtel',
            'en' => 'Maître d\'Hôtel',
        ),
        'team_maitre_bio' => array(
            'fr' => 'Garante de l\'excellence du service, Isabelle veille à ce que chaque détail de votre expérience soit parfait et mémorable.',
            'en' => 'Guardian of service excellence, Isabelle ensures that every detail of your experience is perfect and memorable.',
        ),

        // --- Galerie ---
        'about_gallery_overline' => array(
            'fr' => 'En Images',
            'en' => 'In Pictures',
        ),
        'about_gallery_title' => array(
            'fr' => 'Notre Univers',
            'en' => 'Our World',
        ),
        'about_gallery_alt_1' => array(
            'fr' => 'Plat gastronomique',
            'en' => 'Gourmet dish',
        ),
        'about_gallery_alt_2' => array(
            'fr' => 'Table dressée',
            'en' => 'Set table',
        ),
        'about_gallery_alt_3' => array(
            'fr' => 'Cuisine en action',
            'en' => 'Kitchen in action',
        ),
        'about_gallery_alt_4' => array(
            'fr' => 'Intérieur du restaurant',
            'en' => 'Restaurant interior',
        ),
        'about_gallery_alt_5' => array(
            'fr' => 'Ingrédients frais',
            'en' => 'Fresh ingredients',
        ),
        'about_gallery_alt_6' => array(
            'fr' => 'Ambiance du soir',
            'en' => 'Evening ambiance',
        ),

        // ===== CHEF (front-page.php) =====
        'chef_bio_1' => array(
            'fr' => 'Avec plus de 20 ans d\'expérience dans les plus grandes maisons étoilées de France, d\'Italie et de Grèce, le Chef Beaumont a développé un style culinaire unique qui marie la rigueur française à la générosité méditerranéenne.',
            'en' => 'With over 20 years of experience in the finest starred establishments of France, Italy, and Greece, Chef Beaumont has developed a unique culinary style that combines French rigour with Mediterranean generosity.',
        ),
        'chef_bio_2' => array(
            'fr' => 'Sa philosophie : des ingrédients d\'exception, des techniques maîtrisées et une passion sans limite pour créer des plats qui racontent une histoire à chaque bouchée.',
            'en' => 'His philosophy: exceptional ingredients, mastered techniques, and boundless passion to create dishes that tell a story with every bite.',
        ),

        // ===== TÉMOIGNAGES (front-page.php) =====
        'testimonial_1_text' => array(
            'fr' => 'Une expérience gastronomique exceptionnelle. Le carpaccio de poulpe et le carré d\'agneau étaient tout simplement divins. Le service est impeccable et l\'ambiance feutrée transporte dans un autre monde.',
            'en' => 'An exceptional gastronomic experience. The octopus carpaccio and rack of lamb were simply divine. The service is impeccable and the intimate ambiance transports you to another world.',
        ),
        'testimonial_1_author' => array(
            'fr' => 'Catherine Moreau',
            'en' => 'Catherine Moreau',
        ),
        'testimonial_1_role' => array(
            'fr' => 'Critique gastronomique',
            'en' => 'Food Critic',
        ),
        'testimonial_2_text' => array(
            'fr' => 'Nous avons célébré notre anniversaire au Ciel Doré et chaque détail était parfait. Du champagne d\'accueil au dessert spectaculaire, une soirée inoubliable que nous recommandons à tous.',
            'en' => 'We celebrated our anniversary at Le Ciel Doré and every detail was perfect. From the welcome champagne to the spectacular dessert, an unforgettable evening that we recommend to everyone.',
        ),
        'testimonial_2_author' => array(
            'fr' => 'Pierre & Hélène Dubois',
            'en' => 'Pierre & Hélène Dubois',
        ),
        'testimonial_2_role' => array(
            'fr' => 'Clients fidèles',
            'en' => 'Loyal Guests',
        ),
        'testimonial_3_text' => array(
            'fr' => 'Les accords mets-vins proposés par le sommelier sont remarquables. Le Tignanello avec le risotto aux cèpes était une révélation. Un restaurant qui mérite amplement ses étoiles.',
            'en' => 'The food and wine pairings suggested by the sommelier are remarkable. The Tignanello with the porcini risotto was a revelation. A restaurant that fully deserves its stars.',
        ),
        'testimonial_3_author' => array(
            'fr' => 'Marc-André Tremblay',
            'en' => 'Marc-André Tremblay',
        ),
        'testimonial_3_role' => array(
            'fr' => 'Œnophile passionné',
            'en' => 'Passionate Oenophile',
        ),

        // ===== RÉSERVATIONS (page-reservations.php) =====
        'reservations_hero_overline' => array(
            'fr' => 'Votre Table Vous Attend',
            'en' => 'Your Table Awaits',
        ),
        'reservations_hero_title' => array(
            'fr' => 'Réservations',
            'en' => 'Reservations',
        ),
        'reservations_hero_desc' => array(
            'fr' => 'Réservez votre table au Ciel Doré et laissez-nous composer pour vous une soirée d\'exception.',
            'en' => 'Reserve your table at Le Ciel Doré and let us compose an exceptional evening for you.',
        ),
        'reservations_form_overline' => array(
            'fr' => 'Réservez Maintenant',
            'en' => 'Reserve Now',
        ),
        'reservations_form_title' => array(
            'fr' => 'Formulaire de Réservation',
            'en' => 'Reservation Form',
        ),
        'reservations_form_desc' => array(
            'fr' => 'Remplissez le formulaire ci-dessous et notre équipe confirmera votre réservation dans les plus brefs délais.',
            'en' => 'Fill out the form below and our team will confirm your reservation as soon as possible.',
        ),
        'reservations_info_overline' => array(
            'fr' => 'Informations Pratiques',
            'en' => 'Practical Information',
        ),
        'reservations_info_title' => array(
            'fr' => 'Nous Trouver',
            'en' => 'Find Us',
        ),

        // --- Formulaire ---
        'form_name_label' => array(
            'fr' => 'Nom complet',
            'en' => 'Full Name',
        ),
        'form_name_placeholder' => array(
            'fr' => 'Votre nom complet',
            'en' => 'Your full name',
        ),
        'form_email_label' => array(
            'fr' => 'Adresse courriel',
            'en' => 'Email Address',
        ),
        'form_email_placeholder' => array(
            'fr' => 'votre@courriel.com',
            'en' => 'your@email.com',
        ),
        'form_phone_label' => array(
            'fr' => 'Téléphone',
            'en' => 'Phone Number',
        ),
        'form_phone_placeholder' => array(
            'fr' => '+1 (514) 000-0000',
            'en' => '+1 (514) 000-0000',
        ),
        'form_date_label' => array(
            'fr' => 'Date souhaitée',
            'en' => 'Preferred Date',
        ),
        'form_time_label' => array(
            'fr' => 'Heure souhaitée',
            'en' => 'Preferred Time',
        ),
        'form_time_placeholder' => array(
            'fr' => 'Choisir une heure',
            'en' => 'Select a time',
        ),
        'form_guests_label' => array(
            'fr' => 'Nombre de convives',
            'en' => 'Number of Guests',
        ),
        'form_guests_placeholder' => array(
            'fr' => 'Choisir',
            'en' => 'Select',
        ),
        'form_guest_singular' => array(
            'fr' => 'personne',
            'en' => 'guest',
        ),
        'form_guests_plural' => array(
            'fr' => 'personnes',
            'en' => 'guests',
        ),
        'form_occasion_label' => array(
            'fr' => 'Occasion spéciale',
            'en' => 'Special Occasion',
        ),
        'form_occasion_none' => array(
            'fr' => 'Aucune occasion particulière',
            'en' => 'No special occasion',
        ),
        'form_occasion_birthday' => array(
            'fr' => 'Anniversaire',
            'en' => 'Birthday',
        ),
        'form_occasion_anniversary' => array(
            'fr' => 'Anniversaire de mariage',
            'en' => 'Wedding Anniversary',
        ),
        'form_occasion_business' => array(
            'fr' => 'Repas d\'affaires',
            'en' => 'Business Dinner',
        ),
        'form_occasion_romantic' => array(
            'fr' => 'Soirée romantique',
            'en' => 'Romantic Evening',
        ),
        'form_occasion_other' => array(
            'fr' => 'Autre',
            'en' => 'Other',
        ),
        'form_message_label' => array(
            'fr' => 'Demandes spéciales ou allergies',
            'en' => 'Special Requests or Allergies',
        ),
        'form_message_placeholder' => array(
            'fr' => 'Allergies, régimes alimentaires, préférences de table...',
            'en' => 'Allergies, dietary requirements, table preferences...',
        ),
        'form_submit_button' => array(
            'fr' => 'Confirmer la Réservation',
            'en' => 'Confirm Reservation',
        ),
        'form_success_title' => array(
            'fr' => 'Réservation Confirmée',
            'en' => 'Reservation Confirmed',
        ),
        'form_success_desc' => array(
            'fr' => 'Merci pour votre réservation. Notre équipe vous contactera sous peu pour confirmer les détails de votre soirée.',
            'en' => 'Thank you for your reservation. Our team will contact you shortly to confirm the details of your evening.',
        ),

        // --- Infos pratiques ---
        'info_address_line1' => array(
            'fr' => '456 Avenue du Mont-Royal',
            'en' => '456 Avenue du Mont-Royal',
        ),
        'info_address_line2' => array(
            'fr' => 'Montréal, QC H2J 1W7',
            'en' => 'Montréal, QC H2J 1W7',
        ),
        'info_address_parking' => array(
            'fr' => 'Stationnement disponible à proximité',
            'en' => 'Parking available nearby',
        ),
        'info_contact_title' => array(
            'fr' => 'Contactez-Nous',
            'en' => 'Contact Us',
        ),
        'info_contact_phone' => array(
            'fr' => '+1 (514) 987-6543',
            'en' => '+1 (514) 987-6543',
        ),
        'info_contact_email' => array(
            'fr' => 'reservations@le-ciel-dore.com',
            'en' => 'reservations@le-ciel-dore.com',
        ),
        'info_contact_response' => array(
            'fr' => 'Réponse sous 24 heures',
            'en' => 'Response within 24 hours',
        ),
    );
}
