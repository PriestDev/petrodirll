<?php
/**
 * Template part for displaying breadcrumb navigation
 *
 * @package Petro_Drill_Theme
 */
?>

<section id="sp-breadcrumb-wrapper">
    <div class="container">
        <div id="breadcrumb">
            <div id="sp-breadcrumb">
                <ul class="breadcrumb">
                    <li class="active"><span class="divider"><i class="fas fa-map-marker-alt"></i></span></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pathway"><?php esc_html_e( 'Home', 'petrodrill-theme' ); ?></a></li>
                    <?php
                    if ( is_single() || is_page() ) {
                        echo '<li><span class="divider">/</span><span>' . esc_html( get_the_title() ) . '</span></li>';
                    }
                    ?>
                </ul>
            </div>

            <div id="sp-go-to-top"><a class="sp-totop" href="#" title="<?php esc_attr_e( 'Back to Top', 'petrodrill-theme' ); ?>" rel="nofollow"><i class="fas fa-angle-up"></i></a></div>
        </div>
    </div>
</section>
