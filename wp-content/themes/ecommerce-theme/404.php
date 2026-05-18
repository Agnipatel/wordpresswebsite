<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package E-Commerce_Theme
 */

get_header();
?>

<div class="row justify-content-center text-center my-5">
    <div class="col-lg-8">
        <section class="error-404 not-found card glassmorphism p-5 border-0 shadow-lg py-5 my-5">
            <div class="glow-sphere left-glow"></div>
            <div class="glow-sphere right-glow"></div>
            
            <div class="error-code font-weight-bold text-white mb-2" style="font-size: 7rem; line-height: 1; letter-spacing: -0.05em; background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">404</div>
            
            <h2 class="font-weight-bold text-white mb-3">Lost in Transition</h2>
            <p class="text-muted mx-auto max-width-500 mb-4">The catalog link you followed may be outdated, or the premium product item has been moved. Let's redirect you back to active collections.</p>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary font-weight-bold px-4 py-2"><i class="fa-solid fa-house mr-2"></i> Go to Homepage</a>
                <a href="#" class="btn btn-secondary-light font-weight-bold px-4 py-2" onclick="window.history.back();"><i class="fa-solid fa-arrow-left mr-2"></i> Go Back</a>
            </div>
        </section>
    </div>
</div>

<?php
get_footer();
