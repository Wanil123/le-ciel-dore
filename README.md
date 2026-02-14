# Le Ciel Dore - Restaurant Gastronomique 5 Etoiles

Site WordPress pour un restaurant gastronomique mediterraneen fictif haut de gamme.

## Architecture

- **Theme** : `le-ciel-dore` (enfant Botiga)
- **Plugin** : `le-ciel-dore-core`
- **Pages** : Accueil, La Carte, A Propos, Reservations
- **Bilingue** : FR / EN
- **CPT** : Plats (`lcd_plat`), Evenements (`lcd_evenement`)
- **Taxonomies** : Categories (Entrees, Plats Principaux, Desserts, Vins), Cuisines (Mediterraneenne, Francaise, Italienne, Grecque)

## Technologies

- WordPress 6.9+
- PHP 8.0+
- Botiga (theme parent)
- CSS Custom Properties
- Intersection Observer API
- Google Fonts (Playfair Display, Montserrat, Cormorant Garamond)

## Installation

1. Installer WordPress et le theme Botiga
2. Copier `plugin/` dans `wp-content/plugins/le-ciel-dore-core/`
3. Copier `theme/` dans `wp-content/themes/le-ciel-dore/`
4. Activer le plugin puis le theme dans wp-admin
5. Executer `theme/setup-restaurant-data.php` pour inserer les donnees demo

## Site en ligne

http://le-ciel-dore.kesug.com

## Auteur

Projet academique - Synthese WordPress
