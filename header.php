<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="ms-site-shell">
<header class="ms-header">
    <div class="ms-header-inner">
        <a class="ms-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="ms-brand-word">mode<span>studio</span><i>®</i></span>
            <?php endif; ?>
        </a>

        <button class="ms-menu-toggle" aria-label="<?php esc_attr_e( 'Open menu', 'modestudio' ); ?>" aria-expanded="false">
            <span></span><span></span>
        </button>

        <nav class="ms-navigation" aria-label="<?php esc_attr_e( 'Main navigation', 'modestudio' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'ms-menu',
                'fallback_cb'    => 'modestudio_menu_fallback',
                'depth'          => 2,
            ) );
            ?>
        </nav>

        
<form role="search" method="get"
      class="ms-header-search"
      action="<?php echo esc_url( home_url( '/' ) ); ?>">

    <input
        type="search"
        name="s"
        placeholder="Search fashion..."
        aria-label="Search fashion posts"
        value="<?php echo esc_attr( get_search_query() ); ?>"
    >

    <input type="hidden" name="post_type" value="post">

    <button type="submit" aria-label="Search">
        ⌕
    </button>

</form>

    </div>
</header>
