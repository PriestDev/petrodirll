<?php
/**
 * Template part for displaying content
 *
 * @package Petro_Drill_Theme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'item-page' ); ?>>
    <?php
    if ( has_post_thumbnail() ) {
        the_post_thumbnail( 'large', array( 'class' => 'img-responsive' ) );
    }
    ?>

    <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

    <div class="entry-meta">
        <span class="posted-on"><?php echo esc_html__( 'Posted on ', 'petrodrill-theme' ); ?><?php the_date(); ?></span>
        <span class="by-author"><?php echo esc_html__( ' by ', 'petrodrill-theme' ); ?><?php the_author(); ?></span>
    </div>

    <div class="entry-content">
        <?php
        the_excerpt();
        ?>
        <a href="<?php the_permalink(); ?>" class="read-more-link"><?php esc_html_e( 'Continue Reading →', 'petrodrill-theme' ); ?></a>
    </div>
</article>
