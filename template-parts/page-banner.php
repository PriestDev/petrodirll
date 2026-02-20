<?php
/**
 * Template part for displaying the page banner
 *
 * @package Petro_Drill_Theme
 */
?>

<section class="page-banner-section">
    <div class="banner-overlay"></div>
    <div class="container">
        <div class="banner-content">
            <h1 class="banner-title"><?php the_title(); ?></h1>
            <?php
            if ( ! is_front_page() && ! is_home() ) {
                $page_subtitle = get_post_meta( get_the_ID(), '_page_subtitle', true );
                if ( $page_subtitle ) {
                    echo '<p class="banner-subtitle">' . esc_html( $page_subtitle ) . '</p>';
                }
            }
            ?>
        </div>
    </div>
</section>
