<?php
/**
 * Template Name: About
 *
 * @package Petro_Drill_Theme
 */

get_header(); ?>

<main id="sp-main-body-wrapper" role="main">
    <div class="container">
        <div id="main-body">
            <div id="sp-component-area" class="about-main-content">
                <section id="sp-component-wrapper">
                    <?php
                    while ( have_posts() ) {
                        the_post();
                        ?>
                        <div class="item-page">
                            <div class="about-content-main">
                                <div class="about-section-intro">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </section>
            </div>

            <aside id="sp-right" class="about-sidebar">
                <div class="module">
                    <div class="mod-wrapper clearfix">
                        <div class="mod-content clearfix">
                            <div class="mod-inner clearfix">
                                <div class="custom">
                                    <h3><?php esc_html_e( 'Our Solutions', 'petrodrill-theme' ); ?></h3>
                                    <div class="accordion" id="sc-accordion">
                                        <?php
                                        $solutions = array(
                                            array(
                                                'title'       => __( 'Hydroscan', 'petrodrill-theme' ),
                                                'description' => __( 'An Innovative helicopter-based passive seismo-electromagnetic exploration technology which is used to detect hydrocarbon(HC)', 'petrodrill-theme' ),
                                                'icon'        => 'fa-file-alt',
                                            ),
                                            array(
                                                'title'       => __( 'Nuclear Magnetic Resonance', 'petrodrill-theme' ),
                                                'description' => __( 'Advanced 3D satellite technology is a remote sensing method which allows us to directly explore for different kind of minerals', 'petrodrill-theme' ),
                                                'icon'        => 'fa-cube',
                                            ),
                                        );

                                        foreach ( $solutions as $index => $solution ) {
                                            $active = 0 === $index ? ' in' : '';
                                            ?>
                                            <div class="accordion-group">
                                                <div class="accordion-heading">
                                                    <a class="accordion-toggle<?php echo esc_attr( $active ); ?>" data-toggle="collapse" data-parent="#sc-accordion" href="#accordion-<?php echo intval( $index ); ?>">
                                                        <span class="number"><i class="fas <?php echo esc_attr( $solution['icon'] ); ?>"></i></span>
                                                        <?php echo esc_html( $solution['title'] ); ?>
                                                        <i class="fas fa-plus pull-right"></i>
                                                    </a>
                                                </div>
                                                <div id="accordion-<?php echo intval( $index ); ?>" class="accordion-body collapse<?php echo esc_attr( $active ); ?>">
                                                    <div class="accordion-inner">
                                                        <?php echo esc_html( $solution['description'] ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php
get_template_part( 'template-parts/breadcrumb' );
get_footer();
