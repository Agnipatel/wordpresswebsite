<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<div class="row">
    <div class="col-lg-8">
        <header class="search-header mb-4">
            <span class="badge bg-primary-light text-primary mb-2">Search Catalog</span>
            <h1 class="page-title border-bottom pb-2 font-weight-bold text-white">
                <?php
                /* translators: %s: search query. */
                printf( esc_html__( 'Search Results for: %s', 'ecommerce-theme' ), '<span>' . get_search_query() . '</span>' );
                ?>
            </h1>
        </header>

        <?php
        if ( have_posts() ) :
            ?>
            <div class="row g-4">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();

                    // If it is a WooCommerce product, render product card, otherwise standard result
                    if ( get_post_type() === 'product' ) {
                        // Mock product array representation for compatibility
                        $product = array(
                            'id' => get_the_ID(),
                            'title' => get_the_title(),
                            'price' => get_post_meta( get_the_ID(), '_price', true ) ?: '0.00',
                            'image' => get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ?: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=400&q=80',
                            'category' => 'Product',
                            'badge' => ''
                        );
                        set_query_var( 'product_data', $product );
                        get_template_part( 'template-parts/product-card' );
                    } else {
                        ?>
                        <div class="col-12">
                            <article id="post-<?php the_ID(); ?>" <?php post_class( 'card glassmorphism p-4 border-0' ); ?>>
                                <h3 class="font-weight-bold"><a href="<?php the_permalink(); ?>" class="text-white text-decoration-none"><?php the_title(); ?></a></h3>
                                <p class="text-muted mb-0"><?php the_excerpt(); ?></p>
                            </article>
                        </div>
                        <?php
                    }
                endwhile;

                the_posts_navigation();
                ?>
            </div>
            <?php
        else :
            ?>
            <article class="no-results not-found card glassmorphism p-5 text-center border-0">
                <i class="fa-solid fa-magnifying-glass-minus text-muted fs-1 mb-3"></i>
                <h3 class="font-weight-bold text-white">No Catalog Matches</h3>
                <p class="text-muted">We couldn't find anything matching your search term. Try searching for other terms like Headphones, Keyboard, or Slate.</p>
                <form role="search" method="get" class="search-form max-width-400 mx-auto mt-4" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <div class="input-group">
                        <input type="search" class="form-control glass-input" placeholder="Search products..." value="<?php echo get_search_query(); ?>" name="s" />
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form>
            </article>
            <?php
        endif;
        ?>
    </div>
    <div class="col-lg-4">
        <?php get_sidebar(); ?>
    </div>
</div>

<?php
get_footer();
