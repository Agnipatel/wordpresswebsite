<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<div class="row">
    <div class="col-lg-8">
        <header class="page-header mb-4">
            <h1 class="page-title border-bottom pb-2 font-weight-bold">Store Journal</h1>
        </header>

        <?php
        if ( have_posts() ) :

            /* Start the Loop */
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'card glassmorphism mb-4 p-4 border-0 shadow-sm' ); ?>>
                    <header class="entry-header mb-2">
                        <span class="badge bg-secondary-light text-secondary mb-2"><?php the_category(', '); ?></span>
                        <h2 class="entry-title font-weight-bold"><a href="<?php the_permalink(); ?>" class="text-white text-decoration-none"><?php the_title(); ?></a></h2>
                        <div class="entry-meta text-muted fs-7">
                            Posted on <?php the_date(); ?> by <?php the_author(); ?>
                        </div>
                    </header>

                    <div class="entry-content text-muted my-3">
                        <?php the_excerpt(); ?>
                    </div>

                    <footer class="entry-footer">
                        <a href="<?php the_permalink(); ?>" class="btn btn-secondary-light btn-sm font-weight-bold text-decoration-none">Read Full Article</a>
                    </footer>
                </article>
                <?php
            endwhile;

            the_posts_navigation();

        else :
            ?>
            <article class="no-results not-found card glassmorphism p-5 text-center border-0">
                <i class="fa-solid fa-file-circle-xmark text-muted fs-1 mb-3"></i>
                <h3 class="font-weight-bold text-white">No Articles Found</h3>
                <p class="text-muted">It seems we haven't published anything in this section yet. Check back soon!</p>
            </article>
            <?php
        endif;
        ?>
    </div>

    <!-- Theme Sidebar Integration -->
    <div class="col-lg-4">
        <?php get_sidebar(); ?>
    </div>
</div>

<?php
get_footer();
