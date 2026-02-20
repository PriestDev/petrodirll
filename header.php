<?php
/**
 * The header template file
 *
 * @package Petro_Drill_Theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
</head>

<body <?php body_class( 'responsive bg hfeed clearfix' ); ?>>
    <?php wp_body_open(); ?>

    <div class="body-innerwrapper">
        <header id="sp-header-wrapper">
            <div class="container">
                <div id="sp-logo">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-wrapper">
                        <?php petrodrill_get_logo(); ?>
                    </a>
                </div>

                <div id="sp-top-info">
                    <ul class="social-icons">
                        <li><a target="_blank" href="https://www.facebook.com/petrodrillglobal" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a target="_blank" href="https://twitter.com/petrodrillglobal" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                        <li><a target="_blank" href="https://plus.google.com/u/0/104959331757126810588/posts" title="Google+"><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a target="_blank" href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                        <li><a target="_blank" href="#" title="YouTube"><i class="fab fa-youtube"></i></a></li>
                    </ul>
                </div>
            </div>
        </header>

        <section id="sp-menu-wrapper">
            <div class="container">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav id="sp-main-menu">
                    <?php
                    wp_nav_menu( array(
                        'theme_location'  => 'main-menu',
                        'menu_class'      => 'sp-menu',
                        'container'       => false,
                        'fallback_cb'     => 'wp_page_menu',
                        'walker'          => new Custom_Nav_Walker(),
                    ) );
                    ?>
                </nav>

                <div id="sp-search">
                    <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" class="search-form">
                        <div class="search-wrapper">
                            <input type="text" name="s" id="mod-search-searchword" placeholder="<?php esc_attr_e( 'Search...', 'petrodrill-theme' ); ?>" class="search-input" />
                            <button type="submit" class="search-btn" title="<?php esc_attr_e( 'Search', 'petrodrill-theme' ); ?>">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <?php
        // Show page banner if it's not the home page
        if ( ! is_home() && ! is_front_page() ) {
            get_template_part( 'template-parts/page-banner' );
        }
        ?>
