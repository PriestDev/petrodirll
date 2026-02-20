<?php
/**
 * The main template file
 *
 * @package Petro_Drill_Theme
 */

get_header(); ?>

<main id="sp-main-body-wrapper" role="main">
    <div class="container">
        <div id="main-body">
            <div id="sp-component-area">
                <?php
                if ( have_posts() ) {
                    while ( have_posts() ) {
                        the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                    }
                    the_posts_pagination();
                } else {
                    get_template_part( 'template-parts/content', 'none' );
                }
                ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer();
