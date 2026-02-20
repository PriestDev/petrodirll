<?php
/**
 * Template for displaying single posts/pages
 *
 * @package Petro_Drill_Theme
 */

get_header(); ?>

<main id="sp-main-body-wrapper" role="main">
    <div class="container">
        <div id="main-body">
            <div id="sp-component-area">
                <?php
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'item-page' ); ?>>
                        <div class="entry-content">
                            <?php
                            the_content();
                            wp_link_pages( array(
                                'before' => '<div class="page-links">',
                                'after'  => '</div>',
                            ) );
                            ?>
                        </div>

                        <?php
                        if ( comments_open() || get_comments_number() ) {
                            comments_template();
                        }
                        ?>
                    </article>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</main>

<section id="sp-breadcrumb-wrapper">
    <div class="container">
        <div id="breadcrumb">
            <div id="sp-breadcrumb">
                <ul class="breadcrumb">
                    <li class="active"><span class="divider"><i class="fas fa-map-marker-alt"></i></span></li>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pathway"><?php esc_html_e( 'Home', 'petrodrill-theme' ); ?></a></li>
                    <li><span class="divider">/</span><span><?php the_title(); ?></span></li>
                </ul>
            </div>

            <div id="sp-go-to-top"><a class="sp-totop" href="#" title="<?php esc_attr_e( 'Back to Top', 'petrodrill-theme' ); ?>" rel="nofollow"><i class="fas fa-angle-up"></i></a></div>
        </div>
    </div>
</section>

<?php get_footer();
