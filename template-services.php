<?php
/**
 * Template Name: Services
 *
 * @package Petro_Drill_Theme
 */

get_header(); ?>

<main id="sp-main-body-wrapper" role="main">
    <div class="container">
        <div id="main-body">
            <div id="sp-component-area">
                <section id="sp-component-wrapper">
                    <?php
                    while ( have_posts() ) {
                        the_post();
                        ?>
                        <div class="item-page">
                            <h2 class="page-title"><?php the_title(); ?></h2>
                            <div class="service-content">
                                <?php the_content(); ?>
                            </div>
                        </div>
                        <?php
                    }

                    // Display service custom posts
                    $args = array(
                        'post_type'      => 'service',
                        'posts_per_page' => -1,
                    );

                    $services = new WP_Query( $args );

                    if ( $services->have_posts() ) {
                        echo '<div class="services-grid">';
                        while ( $services->have_posts() ) {
                            $services->the_post();
                            ?>
                            <div class="service-card">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'medium', array( 'class' => 'service-image' ) );
                                }
                                ?>
                                <h3><?php the_title(); ?></h3>
                                <div class="service-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="service-link"><?php esc_html_e( 'Learn More →', 'petrodrill-theme' ); ?></a>
                            </div>
                            <?php
                        }
                        echo '</div>';
                        wp_reset_postdata();
                    }
                    ?>
                </section>
            </div>
        </div>
    </div>
</main>

<?php
get_template_part( 'template-parts/breadcrumb' );
get_footer();
