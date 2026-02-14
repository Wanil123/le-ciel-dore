<?php
/**
 * Le Ciel Doré — Script d'installation des données de démonstration
 *
 * Usage : Accéder à /wp-content/themes/le-ciel-dore/setup-restaurant-data.php
 * Ce script crée :
 *   - 4 pages WordPress (Accueil, La Carte, À Propos, Réservations)
 *   - 12 plats avec images Unsplash, prix, ingrédients, allergènes
 *   - Associe les taxonomies et champs personnalisés
 *
 * SUPPRIMER CE FICHIER APRÈS UTILISATION
 *
 * @package LeCielDore
 */

// Charger WordPress
require_once dirname( __FILE__ ) . '/../../../wp-load.php';

if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( 'Accès refusé — Connectez-vous en tant qu\'administrateur.' );
}

// Empêcher l'exécution multiple
if ( get_option( 'lcd_demo_installed' ) ) {
    echo '<h2 style="font-family:sans-serif;color:#C9A96E;">Le Ciel Doré — Données déjà installées !</h2>';
    echo '<p style="font-family:sans-serif;">Supprimez ce fichier pour la sécurité.</p>';
    exit;
}

echo '<pre style="font-family:Consolas,monospace;background:#0B0F1A;color:#C9A96E;padding:30px;line-height:1.8;">';
echo "╔═══════════════════════════════════════════════╗\n";
echo "║   LE CIEL DORÉ — Installation des données    ║\n";
echo "╚═══════════════════════════════════════════════╝\n\n";

/* =============================================================
   1. CRÉER LES PAGES WORDPRESS
   ============================================================= */

$pages = array(
    array(
        'title'    => 'Accueil',
        'slug'     => 'accueil',
        'template' => '',
        'content'  => 'Page d\'accueil du restaurant Le Ciel Doré.',
    ),
    array(
        'title'    => 'La Carte',
        'slug'     => 'la-carte',
        'template' => 'page-la-carte.php',
        'content'  => 'Découvrez notre carte gastronomique méditerranéenne.',
    ),
    array(
        'title'    => 'À Propos',
        'slug'     => 'a-propos',
        'template' => 'page-a-propos.php',
        'content'  => 'Découvrez l\'histoire et l\'équipe du Ciel Doré.',
    ),
    array(
        'title'    => 'Réservations',
        'slug'     => 'reservations',
        'template' => 'page-reservations.php',
        'content'  => 'Réservez votre table au Ciel Doré.',
    ),
);

foreach ( $pages as $page_data ) {
    $existing = get_page_by_path( $page_data['slug'] );
    if ( $existing ) {
        echo "⚠ Page '{$page_data['title']}' existe déjà (ID: {$existing->ID})\n";
        continue;
    }

    $page_id = wp_insert_post( array(
        'post_title'   => $page_data['title'],
        'post_name'    => $page_data['slug'],
        'post_content' => $page_data['content'],
        'post_status'  => 'publish',
        'post_type'    => 'page',
    ) );

    if ( $page_id && ! is_wp_error( $page_id ) ) {
        if ( ! empty( $page_data['template'] ) ) {
            update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
        }
        echo "✓ Page '{$page_data['title']}' créée (ID: {$page_id})\n";
    }
}

// Configurer la page d'accueil
$accueil = get_page_by_path( 'accueil' );
if ( $accueil ) {
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $accueil->ID );
    echo "✓ Page d'accueil configurée\n";
}

echo "\n";

/* =============================================================
   2. CRÉER LES PLATS
   ============================================================= */

$plats = array(
    // === ENTRÉES ===
    array(
        'title'           => 'Carpaccio de Poulpe Grillé',
        'title_en'        => 'Grilled Octopus Carpaccio',
        'content'         => 'Fines tranches de poulpe grillé au charbon de bois, servies sur un lit de roquette sauvage avec vinaigrette aux agrumes et câpres de Pantelleria.',
        'content_en'      => 'Thinly sliced charcoal-grilled octopus served on a bed of wild arugula with citrus vinaigrette and Pantelleria capers.',
        'prix'            => '28',
        'ingredients'     => 'Poulpe, roquette sauvage, agrumes, câpres, huile d\'olive extra vierge',
        'allergenes'      => 'Mollusques',
        'chef_recommande' => '1',
        'categorie'       => 'entrees',
        'cuisine'         => 'mediterraneenne',
        'image'           => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Burrata Crémeuse aux Tomates Anciennes',
        'title_en'        => 'Creamy Burrata with Heirloom Tomatoes',
        'content'         => 'Burrata des Pouilles, tomates anciennes multicolores, basilic frais, réduction de vinaigre balsamique de Modène et huile d\'olive infusée au thym.',
        'content_en'      => 'Apulian burrata, multicolored heirloom tomatoes, fresh basil, aged Modena balsamic reduction, and thyme-infused olive oil.',
        'prix'            => '24',
        'ingredients'     => 'Burrata, tomates anciennes, basilic, vinaigre balsamique, thym',
        'allergenes'      => 'Lait',
        'chef_recommande' => '0',
        'categorie'       => 'entrees',
        'cuisine'         => 'italienne',
        'image'           => 'https://images.unsplash.com/photo-1608897013039-887f21d8c804?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Velouté de Homard au Safran',
        'title_en'        => 'Lobster Velouté with Saffron',
        'content'         => 'Velouté onctueux de homard du Maine, parfumé au safran iranien, crème fouettée à la ciboulette et croûtons dorés.',
        'content_en'      => 'Silky Maine lobster velouté perfumed with Iranian saffron, chive whipped cream, and golden croutons.',
        'prix'            => '32',
        'ingredients'     => 'Homard, safran, crème, ciboulette, croûtons',
        'allergenes'      => 'Crustacés, Lait, Gluten',
        'chef_recommande' => '0',
        'categorie'       => 'entrees',
        'cuisine'         => 'francaise',
        'image'           => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=600&h=450&fit=crop&q=80',
    ),

    // === PLATS PRINCIPAUX ===
    array(
        'title'           => 'Filet de Bar en Croûte d\'Herbes',
        'title_en'        => 'Herb-Crusted Sea Bass Fillet',
        'content'         => 'Bar de ligne en croûte de fines herbes méditerranéennes, purée de céleri-rave truffée, jus de veau corsé et légumes de saison rôtis.',
        'content_en'      => 'Line-caught sea bass in a Mediterranean herb crust, truffle celeriac purée, rich veal jus, and roasted seasonal vegetables.',
        'prix'            => '48',
        'ingredients'     => 'Bar, herbes méditerranéennes, céleri-rave, truffe, veau',
        'allergenes'      => 'Poisson',
        'chef_recommande' => '1',
        'categorie'       => 'plats-principaux',
        'cuisine'         => 'mediterraneenne',
        'image'           => 'https://images.unsplash.com/photo-1534604973900-c43ab4c2e0ab?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Carré d\'Agneau Rôti au Romarin',
        'title_en'        => 'Rosemary Roasted Rack of Lamb',
        'content'         => 'Carré d\'agneau de Sisteron rôti au romarin frais, gratin dauphinois fondant, jus d\'agneau au thym et légumes primeurs glacés.',
        'content_en'      => 'Sisteron rack of lamb roasted with fresh rosemary, melting gratin dauphinois, thyme lamb jus, and glazed baby vegetables.',
        'prix'            => '56',
        'ingredients'     => 'Agneau de Sisteron, romarin, pommes de terre, thym, légumes primeurs',
        'allergenes'      => 'Lait',
        'chef_recommande' => '1',
        'categorie'       => 'plats-principaux',
        'cuisine'         => 'francaise',
        'image'           => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Risotto aux Cèpes et Parmesan',
        'title_en'        => 'Porcini Mushroom and Parmesan Risotto',
        'content'         => 'Risotto crémeux au riz Carnaroli, cèpes frais et séchés, copeaux de Parmigiano Reggiano 36 mois, huile de truffe noire et ciboulette.',
        'content_en'      => 'Creamy Carnaroli rice risotto with fresh and dried porcini mushrooms, 36-month Parmigiano Reggiano shavings, black truffle oil, and chives.',
        'prix'            => '42',
        'ingredients'     => 'Riz Carnaroli, cèpes, Parmigiano Reggiano, truffe noire, ciboulette',
        'allergenes'      => 'Lait',
        'chef_recommande' => '0',
        'categorie'       => 'plats-principaux',
        'cuisine'         => 'italienne',
        'image'           => 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Moussaka Moderne au Confit de Canard',
        'title_en'        => 'Modern Moussaka with Duck Confit',
        'content'         => 'Réinterprétation de la moussaka classique avec confit de canard effiloché, aubergines grillées, béchamel au fromage de chèvre et herbes fraîches.',
        'content_en'      => 'A modern take on classic moussaka with shredded duck confit, grilled eggplant, goat cheese béchamel, and fresh herbs.',
        'prix'            => '44',
        'ingredients'     => 'Confit de canard, aubergines, fromage de chèvre, béchamel, herbes',
        'allergenes'      => 'Lait, Gluten',
        'chef_recommande' => '0',
        'categorie'       => 'plats-principaux',
        'cuisine'         => 'grecque',
        'image'           => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600&h=450&fit=crop&q=80',
    ),

    // === DESSERTS ===
    array(
        'title'           => 'Sphère au Chocolat Valrhona',
        'title_en'        => 'Valrhona Chocolate Sphere',
        'content'         => 'Sphère en chocolat noir Valrhona Guanaja 70%, cœur coulant au caramel salé, glace vanille de Madagascar et éclats de noisettes torréfiées.',
        'content_en'      => 'Dark Valrhona Guanaja 70% chocolate sphere, salted caramel molten center, Madagascar vanilla ice cream, and toasted hazelnut shards.',
        'prix'            => '22',
        'ingredients'     => 'Chocolat Valrhona, caramel salé, vanille de Madagascar, noisettes',
        'allergenes'      => 'Lait, Fruits à coque',
        'chef_recommande' => '0',
        'categorie'       => 'desserts',
        'cuisine'         => 'francaise',
        'image'           => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Panna Cotta à la Fleur d\'Oranger',
        'title_en'        => 'Orange Blossom Panna Cotta',
        'content'         => 'Panna cotta soyeuse parfumée à la fleur d\'oranger, coulis de fruits rouges, pistaches de Bronte concassées et feuille d\'or comestible.',
        'content_en'      => 'Silky panna cotta perfumed with orange blossom, mixed berry coulis, crushed Bronte pistachios, and edible gold leaf.',
        'prix'            => '18',
        'ingredients'     => 'Crème, fleur d\'oranger, fruits rouges, pistaches de Bronte',
        'allergenes'      => 'Lait, Fruits à coque',
        'chef_recommande' => '0',
        'categorie'       => 'desserts',
        'cuisine'         => 'italienne',
        'image'           => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Baklava Revisité au Miel de Lavande',
        'title_en'        => 'Reimagined Baklava with Lavender Honey',
        'content'         => 'Baklava déstructuré aux noix de Grenoble et pistaches, miel de lavande de Provence, crème glacée au yaourt grec et zeste de citron.',
        'content_en'      => 'Deconstructed baklava with Grenoble walnuts and pistachios, Provencal lavender honey, Greek yogurt ice cream, and lemon zest.',
        'prix'            => '20',
        'ingredients'     => 'Filo, noix, pistaches, miel de lavande, yaourt grec',
        'allergenes'      => 'Gluten, Fruits à coque, Lait',
        'chef_recommande' => '0',
        'categorie'       => 'desserts',
        'cuisine'         => 'grecque',
        'image'           => 'https://images.unsplash.com/photo-1519676867240-f03562e64548?w=600&h=450&fit=crop&q=80',
    ),

    // === CARTE DES VINS ===
    array(
        'title'           => 'Château Margaux 2015 — Grand Cru Classé',
        'title_en'        => 'Château Margaux 2015 — Grand Cru Classé',
        'content'         => 'Premier Grand Cru Classé de Margaux, ce millésime 2015 offre des arômes complexes de cassis, violette et cèdre avec des tanins soyeux et une finale persistante.',
        'content_en'      => 'Premier Grand Cru Classé from Margaux, this 2015 vintage offers complex aromas of blackcurrant, violet, and cedar with silky tannins and a persistent finish.',
        'prix'            => '450',
        'ingredients'     => 'Cabernet Sauvignon, Merlot, Petit Verdot, Cabernet Franc',
        'allergenes'      => 'Sulfites',
        'chef_recommande' => '0',
        'categorie'       => 'carte-des-vins',
        'cuisine'         => 'francaise',
        'image'           => 'https://images.unsplash.com/photo-1553361371-9b22f78e8b1d?w=600&h=450&fit=crop&q=80',
    ),
    array(
        'title'           => 'Tignanello 2018 — Antinori',
        'title_en'        => 'Tignanello 2018 — Antinori',
        'content'         => 'Super Toscan emblématique de la maison Antinori. Assemblage de Sangiovese, Cabernet Sauvignon et Cabernet Franc aux notes de cerise noire, épices douces et tabac.',
        'content_en'      => 'Iconic Super Tuscan from the Antinori estate. A blend of Sangiovese, Cabernet Sauvignon, and Cabernet Franc with notes of black cherry, sweet spices, and tobacco.',
        'prix'            => '280',
        'ingredients'     => 'Sangiovese, Cabernet Sauvignon, Cabernet Franc',
        'allergenes'      => 'Sulfites',
        'chef_recommande' => '0',
        'categorie'       => 'carte-des-vins',
        'cuisine'         => 'italienne',
        'image'           => 'https://images.unsplash.com/photo-1586370434639-0fe43b2d32e6?w=600&h=450&fit=crop&q=80',
    ),
);

echo "── Création des plats ──\n\n";

foreach ( $plats as $plat ) {
    // Vérifier si le plat existe déjà
    $existing = get_page_by_title( $plat['title'], OBJECT, 'lcd_plat' );
    if ( $existing ) {
        echo "⚠ Plat '{$plat['title']}' existe déjà (ID: {$existing->ID})\n";
        continue;
    }

    $post_id = wp_insert_post( array(
        'post_title'   => $plat['title'],
        'post_content' => $plat['content'],
        'post_status'  => 'publish',
        'post_type'    => 'lcd_plat',
    ) );

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        // Champs personnalisés
        update_post_meta( $post_id, 'lcd_prix', $plat['prix'] );
        update_post_meta( $post_id, 'lcd_ingredients', $plat['ingredients'] );
        update_post_meta( $post_id, 'lcd_allergenes', $plat['allergenes'] );
        update_post_meta( $post_id, 'lcd_chef_recommande', $plat['chef_recommande'] );
        update_post_meta( $post_id, 'lcd_title_en', $plat['title_en'] );
        update_post_meta( $post_id, 'lcd_content_en', $plat['content_en'] );

        // Taxonomie catégorie
        wp_set_object_terms( $post_id, $plat['categorie'], 'lcd_categorie' );

        // Taxonomie cuisine
        wp_set_object_terms( $post_id, $plat['cuisine'], 'lcd_cuisine' );

        // Image depuis Unsplash
        $image_url = $plat['image'];
        $image_name = sanitize_file_name( $plat['title'] ) . '.jpg';

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $tmp = download_url( $image_url );
        if ( ! is_wp_error( $tmp ) ) {
            $file_array = array(
                'name'     => $image_name,
                'tmp_name' => $tmp,
            );
            $attach_id = media_handle_sideload( $file_array, $post_id );
            if ( ! is_wp_error( $attach_id ) ) {
                set_post_thumbnail( $post_id, $attach_id );
                echo "✓ Plat créé : '{$plat['title']}' (ID: {$post_id}) + image ✓\n";
            } else {
                echo "✓ Plat créé : '{$plat['title']}' (ID: {$post_id}) — image échouée\n";
            }
        } else {
            @unlink( $tmp );
            echo "✓ Plat créé : '{$plat['title']}' (ID: {$post_id}) — téléchargement image échoué\n";
        }
    } else {
        echo "✗ Erreur création plat : '{$plat['title']}'\n";
    }
}

/* =============================================================
   3. CONFIGURER PERMALINKS
   ============================================================= */
echo "\n── Configuration ──\n\n";

// Flush rewrite rules
flush_rewrite_rules();
echo "✓ Permaliens mis à jour\n";

// Marquer comme installé
update_option( 'lcd_demo_installed', true );

echo "\n╔═══════════════════════════════════════════════╗\n";
echo "║   Installation terminée avec succès !         ║\n";
echo "║                                               ║\n";
echo "║   → Activez le plugin : le-ciel-dore-core    ║\n";
echo "║   → Activez le thème  : le-ciel-dore         ║\n";
echo "║   → Visitez votre site !                     ║\n";
echo "║                                               ║\n";
echo "║   ⚠ SUPPRIMEZ CE FICHIER après usage !       ║\n";
echo "╚═══════════════════════════════════════════════╝\n";
echo '</pre>';
