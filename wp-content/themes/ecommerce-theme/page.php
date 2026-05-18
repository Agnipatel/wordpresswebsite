<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header text-center mb-5">
                    <h1 class="entry-title font-weight-bold text-white"><?php the_title(); ?></h1>
                    <hr class="border-secondary mx-auto max-width-100">
                </header>

                <div class="entry-content card glassmorphism p-5 border-0 shadow-sm text-light">
                    <?php
                    the_content();

                    wp_link_pages(
                        array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'ecommerce-theme' ),
                            'after'  => '</div>',
                        )
                    );
                    ?>
                </div>
            </article>
            <?php
        endwhile; // End of the loop.
        ?>
    </div>
</div>

<?php
get_footer();
