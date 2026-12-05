<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Saltar al contenido', 'drmejia' ); ?></a>

<header class="site-header" role="banner">
    <div class="container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php echo esc_attr( sprintf( __( 'Inicio — %s', 'drmejia' ), DRMEJIA_NAME ) ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php // Right-sized copies of the custom logo (displayed at 150–184px), see assets/img. ?>
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-principal-368.webp' ); ?>"
                     srcset="<?php echo esc_attr( drmejia_img_srcset( 'logo-principal', array( 184, 368, 552 ) ) ); ?>"
                     sizes="(max-width: 1160px) 154px, 184px" width="184" height="105"
                     class="brand-logo-image" alt="<?php echo esc_attr( DRMEJIA_NAME . ' — Genética médica y pediatría' ); ?>"
                     loading="eager" decoding="async" fetchpriority="high">
            <?php else : ?>
                <span class="monogram" aria-hidden="true">GM</span>
                <span><?php echo esc_html( DRMEJIA_NAME_SHORT ); ?></span>
            <?php endif; ?>
        </a>

        <nav class="site-nav" role="navigation" aria-label="<?php esc_attr_e( 'Navegación principal', 'drmejia' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-links',
                'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'fallback_cb'    => 'drmejia_default_nav',
                'depth'          => 1,
            ) );
            ?>
        </nav>

        <div class="nav-actions">
            <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Agendar cita', 'drmejia' ); ?></a>
            <button class="nav-toggle" type="button" aria-label="<?php esc_attr_e( 'Abrir menú', 'drmejia' ); ?>" aria-expanded="false">
                <?php echo drmejia_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
            </button>
        </div>
    </div>
</header>

<main id="main-content">
<?php

/**
 * Fallback nav when no menu is assigned (so the page doesn't render empty before user creates a menu).
 */
function drmejia_default_nav() {
    $items = array(
        home_url( '/' )          => __( 'Inicio', 'drmejia' ),
        drmejia_service_url( 'servicios/asesoria-genetica', '/servicios/' ) => __( 'Consulta genética', 'drmejia' ),
        home_url( '/tamizaje/' ) => __( 'Tamizaje neonatal', 'drmejia' ),
        home_url( '/adn-fetal/' ) => __( 'ADN fetal', 'drmejia' ),
        home_url( '/contacto/' ) => __( 'Contacto', 'drmejia' ),
    );
    echo '<ul class="nav-links">';
    foreach ( $items as $url => $label ) {
        printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
    }
    echo '</ul>';
}
