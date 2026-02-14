<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Le Ciel Doré — Restaurant gastronomique méditerranéen 5 étoiles à Montréal" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- PAGE LOADER -->
<div class="lcd-page-loader">
    <span>Le Ciel Doré</span>
</div>

<!-- HEADER -->
<header class="lcd-header">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lcd-logo">
        <span class="lcd-logo-icon">
            <svg viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 2 L23.5 14.5 L36 14.5 L26 22 L29.5 35 L20 27 L10.5 35 L14 22 L4 14.5 L16.5 14.5 Z"/>
            </svg>
        </span>
        <span class="lcd-logo-text"><?php bloginfo( 'name' ); ?></span>
    </a>

    <nav class="lcd-nav">
        <ul>
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_home' ) ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/la-carte/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_menu' ) ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_about' ) ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/reservations/' ) ); ?>"><?php echo esc_html( lcd_t( 'nav_reservations' ) ); ?></a></li>
        </ul>
        <div class="lcd-lang-switcher">
            <?php $lang = lcd_get_lang(); ?>
            <a href="?lang=fr" class="lcd-lang-option <?php echo $lang === 'fr' ? 'active' : ''; ?>">FR</a>
            <span class="lcd-lang-sep">|</span>
            <a href="?lang=en" class="lcd-lang-option <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
        </div>
    </nav>

    <button class="lcd-menu-toggle" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
</header>
