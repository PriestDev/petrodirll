<?php
/**
 * Template part for displaying content when no posts are found
 *
 * @package Petro_Drill_Theme
 */
?>

<section class="no-results not-found">
    <header class="page-header">
        <h2 class="page-title"><?php esc_html_e( 'Nothing here', 'petrodrill-theme' ); ?></h2>
    </header>

    <div class="page-content">
        <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'petrodrill-theme' ); ?></p>
        <?php get_search_form(); ?>
    </div>
</section>
