<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<div class="row">
    <div class="col-lg-8">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'card glassmorphism p-5 border-0 shadow-sm text-light mb-4' ); ?>>
                <header class="entry-header mb-4">
                    <span class="badge bg-primary-light text-primary mb-2"><?php the_category(', '); ?></span>
                    <h1 class="entry-title font-weight-bold text-white"><?php the_title(); ?></h1>
                    <div class="entry-meta text-muted fs-7 mt-2">
                        Written by <?php the_author(); ?> on <?php the_date(); ?>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail mb-4 overflow-hidden rounded-lg">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content leading-relaxed">
                    <?php
                    the_content();
                    ?>
                </div>

                <hr class="border-secondary my-4">

                <div class="post-navigation d-flex justify-content-between">
                    <div class="prev-post">
                        <?php previous_post_link( '%link', '<i class="fa-solid fa-arrow-left"></i> Previous Article' ); ?>
                    </div>
                    <div class="next-post">
                        <?php next_post_link( '%link', 'Next Article <i class="fa-solid fa-arrow-right"></i>' ); ?>
                    </div>
                </div>
            </article>
            <?php
        endwhile; // End of the loop.
        ?>
    </div>
    <div class="col-lg-4">
        <?php get_sidebar(); ?>
    </div>
</div>

<?php
get_footer();
