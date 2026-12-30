<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="wrap top" id="top">
    <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
    <?php endif; ?>
    <nav aria-label="Primary">
        <?php if ( has_nav_menu( 'primary' ) ) :
            wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'links', 'container' => false, 'depth' => 1 ) );
        else : ?>
            <div class="links">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>
                    <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Services</a>
                    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact ↗</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </nav>
</header>
