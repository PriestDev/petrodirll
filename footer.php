<?php
/**
 * The footer template file
 *
 * @package Petro_Drill_Theme
 */
?>

        </div><!-- .body-innerwrapper -->

        <section id="sp-bottom-wrapper">
            <div class="footer-container">
                <div class="footer-content">
                    <?php
                    if ( is_active_sidebar( 'footer-1' ) ) {
                        echo '<div class="footer-column">';
                        dynamic_sidebar( 'footer-1' );
                        echo '</div>';
                    }

                    if ( is_active_sidebar( 'footer-2' ) ) {
                        echo '<div class="footer-column">';
                        dynamic_sidebar( 'footer-2' );
                        echo '</div>';
                    }

                    if ( is_active_sidebar( 'footer-3' ) ) {
                        echo '<div class="footer-column">';
                        dynamic_sidebar( 'footer-3' );
                        echo '</div>';
                    }

                    if ( is_active_sidebar( 'footer-4' ) ) {
                        echo '<div class="footer-column newsletter-column">';
                        dynamic_sidebar( 'footer-4' );
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <footer id="sp-footer-wrapper">
            <div class="container">
                <div id="footer">
                    <div id="sp-footer1" class="footer-bottom">
                        <span class="copyright"><?php echo esc_html( get_theme_mod( 'copyright_text', sprintf( __( 'Copyright &copy; %d - PetroDrill Global Limited.', 'petrodrill-theme' ), gmdate( 'Y' ) ) ) ); ?></span>
                        <span class="designed-by"><?php echo esc_html( get_theme_mod( 'designed_by_text', 'Designed by Dawn Global' ) ); ?></span>
                    </div>
                </div>
            </div>
        </footer>

        <a class="hidden-desktop btn btn-inverse sp-main-menu-toggler" href="#" data-toggle="collapse" data-target=".nav-collapse">
            <i class="fas fa-align-justify"></i>
        </a>

        <div class="hidden-desktop sp-mobile-menu nav-collapse collapse">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'mobile-menu',
                'menu_class'     => '',
                'container'      => false,
                'fallback_cb'    => 'wp_page_menu',
            ) );
            ?>
        </div>

    <?php wp_footer(); ?>
</body>
</html>
