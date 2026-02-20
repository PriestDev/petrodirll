<?php
/**
 * Template for displaying the home page
 *
 * @package Petro_Drill_Theme
 */

get_header(); ?>

<section id="sp-slider-wrapper">
    <div class="slider-container">
        <div class="slider-wrapper">
            <div class="slider-track" id="sliderTrack">
                <div class="slider-slide slide-1">
                    <div class="slide-content">
                        <h2 class="slide-title"><?php esc_html_e( 'Welcome to Petrodrill', 'petrodrill-theme' ); ?></h2>
                        <p class="slide-text"><?php esc_html_e( 'PETRO-DRILL GLOBAL CONCEPTS is a multinational energy servicing company with a global approach to a world leading state of the art oil and gas upstream exploration services.', 'petrodrill-theme' ); ?></p>
                        <a href="#" class="slide-btn"><?php esc_html_e( 'Read More', 'petrodrill-theme' ); ?></a>
                    </div>
                </div>

                <div class="slider-slide slide-2">
                    <div class="slide-content">
                        <h2 class="slide-title"><?php esc_html_e( 'Hydroscan / Orescan', 'petrodrill-theme' ); ?></h2>
                        <p class="slide-text"><?php esc_html_e( 'An Innovative helicopter-based passive seismo-electromagnetic exploration technology which is used to detect hydrocarbon(HC).', 'petrodrill-theme' ); ?></p>
                        <a href="#" class="slide-btn"><?php esc_html_e( 'See More', 'petrodrill-theme' ); ?></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="slider-controls">
            <button class="slider-btn-prev" id="prevBtn" aria-label="<?php esc_attr_e( 'Previous slide', 'petrodrill-theme' ); ?>">
                <i class="fas fa-angle-left"></i>
            </button>
            <button class="slider-btn-next" id="nextBtn" aria-label="<?php esc_attr_e( 'Next slide', 'petrodrill-theme' ); ?>">
                <i class="fas fa-angle-right"></i>
            </button>
        </div>

        <div class="slider-dots" id="sliderDots"></div>
    </div>
</section>

<section id="sp-feature-wrapper">
    <div class="container">
        <div class="feature-header">
            <h2 class="module-title"><?php esc_html_e( 'Our Divisions', 'petrodrill-theme' ); ?></h2>
            <p class="feature-subtitle"><?php esc_html_e( 'Comprehensive solutions across multiple service areas', 'petrodrill-theme' ); ?></p>
        </div>

        <div class="features-grid">
            <?php
            $features = array(
                array(
                    'title'       => __( 'Exploration and Production Services', 'petrodrill-theme' ),
                    'description' => __( 'Consultants of an innovative Exploration and Production Services such as Hydroscan, Orescan, and a Hi-tech Enhanced Oil Recovery Technique called EPM', 'petrodrill-theme' ),
                    'icon'        => 'fa-bitbucket',
                ),
                array(
                    'title'       => __( 'Drill Rig Sales and Support Services', 'petrodrill-theme' ),
                    'description' => __( 'Integrated Project Management, Onshore and Offshore Oil Rig Procurement and Purchase Facilitation', 'petrodrill-theme' ),
                    'icon'        => 'fa-briefcase',
                ),
                array(
                    'title'       => __( 'Oilfields Equipment Logistics/Shipping', 'petrodrill-theme' ),
                    'description' => __( 'We facilitate Oilfield service delivery packages which cover shipping and Oil tool and equipment transfer', 'petrodrill-theme' ),
                    'icon'        => 'fa-tasks',
                ),
                array(
                    'title'       => __( 'Support', 'petrodrill-theme' ),
                    'description' => __( 'Our technical unit is readily available to handle your issues from product support to solution design.', 'petrodrill-theme' ),
                    'icon'        => 'fa-envelope',
                ),
            );

            foreach ( $features as $feature ) {
                ?>
                <article class="feature-card">
                    <div class="card-top">
                        <div class="feature-icon icon-box">
                            <i class="fas <?php echo esc_attr( $feature['icon'] ); ?>"></i>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3><?php echo esc_html( $feature['title'] ); ?></h3>
                        <p><?php echo esc_html( $feature['description'] ); ?></p>
                    </div>
                </article>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<section id="sp-tab-wrapper">
    <div class="container">
        <div class="about-featured-grid">
            <article class="about-section">
                <div class="section-header">
                    <h2 class="section-title"><?php esc_html_e( 'Get to Know Us', 'petrodrill-theme' ); ?></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="about-content">
                    <p class="about-intro"><strong><?php esc_html_e( 'Petro-Drill Global', 'petrodrill-theme' ); ?></strong> <?php esc_html_e( 'is a multinational energy support company with a global approach to multidimensional solutions in oil and gas upstream, mid-stream and downstream integrated project management and service delivery.', 'petrodrill-theme' ); ?></p>
                    <p class="about-text"><?php esc_html_e( 'We are the leading Drill Rig consultants in Texas with extensive resources for brokering the right type and specification of both Land and Offshore Drill rigs.', 'petrodrill-theme' ); ?></p>
                    <p class="about-text"><?php esc_html_e( 'Our business is to provide quality service delivery to meet today\'s complex energy challenges.', 'petrodrill-theme' ); ?></p>
                    <a href="<?php echo esc_url( get_page_link( get_page_by_title( 'About' ) ) ); ?>" class="about-link"><?php esc_html_e( 'Learn More →', 'petrodrill-theme' ); ?></a>
                </div>
            </article>

            <article class="featured-section">
                <div class="section-header">
                    <h2 class="section-title"><?php esc_html_e( 'Featured Partnerships', 'petrodrill-theme' ); ?></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="featured-content">
                    <div class="featured-card">
                        <div class="featured-icon"><i class="fas fa-book"></i></div>
                        <h3 class="featured-title"><?php esc_html_e( 'Drilling Rig Partnerships', 'petrodrill-theme' ); ?></h3>
                        <p class="featured-text"><?php esc_html_e( 'Petro-Drill consults and brokers great deals in the sales and purchase of new or used Land Rigs, mobile rigs, and offshore Jack-up, Barge, Semi-Subs rigs and Drill Ships.', 'petrodrill-theme' ); ?></p>
                        <a href="https://www.baywaterdrilling.com/services/drilling-services/" class="featured-link" target="_blank"><?php esc_html_e( 'Visit Partners →', 'petrodrill-theme' ); ?></a>
                    </div>
                    <div class="featured-card">
                        <div class="featured-icon"><i class="fas fa-lightbulb"></i></div>
                        <h3 class="featured-title"><?php esc_html_e( 'Enhanced Oil Recovery', 'petrodrill-theme' ); ?></h3>
                        <p class="featured-text"><?php esc_html_e( 'In partnership with Geo-Exploration Technologies in Germany, we promote state-of-the-art EOR services (EPM) for Exploration and Production companies with zero environmental impact.', 'petrodrill-theme' ); ?></p>
                        <a href="http://www.geo-exploration-technologies.com/" class="featured-link" target="_blank"><?php esc_html_e( 'Explore Technology →', 'petrodrill-theme' ); ?></a>
                    </div>
                    <div class="featured-card">
                        <div class="featured-icon"><i class="fas fa-shield-alt"></i></div>
                        <h3 class="featured-title"><?php esc_html_e( 'HSE Training Programs', 'petrodrill-theme' ); ?></h3>
                        <p class="featured-text"><?php esc_html_e( 'We run extensive Health, Safety and Environment (HSE) training with hands-on Drill Rig Operations and Handling courses.', 'petrodrill-theme' ); ?></p>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="sp-call-to-action-wrapper">
    <div class="cta-container">
        <div class="cta-content">
            <div class="cta-text">
                <h2 class="cta-title"><?php esc_html_e( 'Our Mission', 'petrodrill-theme' ); ?></h2>
                <p class="cta-description"><?php esc_html_e( 'To be an evolutionary force to foster innovative technologies to achieve world-class performance for our customer satisfaction.', 'petrodrill-theme' ); ?></p>
            </div>
            <div class="cta-button-group">
                <a href="#" class="cta-btn cta-btn-primary"><?php esc_html_e( 'Learn More', 'petrodrill-theme' ); ?></a>
                <a href="#" class="cta-btn cta-btn-secondary"><?php esc_html_e( 'Contact Us', 'petrodrill-theme' ); ?></a>
            </div>
        </div>
        <div class="cta-accent"></div>
    </div>
</section>

<section id="sp-testimonial-wrapper">
    <div class="clients-container">
        <div class="clients-header">
            <h2 class="clients-title"><?php esc_html_e( 'Trusted by Industry Leaders', 'petrodrill-theme' ); ?></h2>
            <p class="clients-subtitle"><?php esc_html_e( 'We partner with the world\'s leading energy companies and organizations', 'petrodrill-theme' ); ?></p>
        </div>

        <div class="clients-grid">
            <?php
            // Display client custom posts or placeholder
            $clients = get_posts( array(
                'post_type'      => 'any',
                'posts_per_page' => -1,
                'meta_key'       => '_petrodrill_client',
                'meta_value'     => true,
            ) );

            if ( $clients ) {
                foreach ( $clients as $client ) {
                    $image = wp_get_attachment_image_src( get_post_thumbnail_id( $client->ID ), 'medium' );
                    if ( $image ) {
                        ?>
                        <a href="<?php echo esc_url( get_permalink( $client ) ); ?>" class="client-logo-card" target="_blank">
                            <img src="<?php echo esc_attr( $image[0] ); ?>" alt="<?php echo esc_attr( $client->post_title ); ?>" />
                        </a>
                        <?php
                    }
                }
            }
            ?>
        </div>
    </div>
</section>

<div id="sp-go-to-top"><a class="sp-totop" href="#" title="<?php esc_attr_e( 'Back to Top', 'petrodrill-theme' ); ?>" rel="nofollow"><i class="fas fa-angle-up"></i></a></div>

<?php get_footer();
