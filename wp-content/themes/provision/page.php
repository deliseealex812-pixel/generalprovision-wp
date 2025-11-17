<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other 'pages' on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<div class="page-container">
    <div class="top-menu-content">
        <button class="navbar-toggle collapsed sidebar-navbar-collapse" data-target="#menu-main" data-toggle="collapse" type="button">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home" class="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg">
        </a>
        <?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'nav-menu navbar-collapse collapse' ) ); ?>
    </div>
<?php
	if ( is_front_page() && twentyfourteen_has_featured_posts() ) {
		// Include the featured content template.
		get_template_part( 'featured-content' );
	}
?>
	<div id="primary" class="content-area container-fluid">
        <div class="row">
            <div class="col-md-offset-1 col-md-7 primary-content">
                <div id="content" role="main">

                    <?php
                        // Start the Loop.
                        while ( have_posts() ) : the_post();

                            // Include the page content template.
                            get_template_part( 'content', 'page' );

                            // If comments are open or we have at least one comment, load up the comment template.
                            if ( comments_open() || get_comments_number() ) {
                                comments_template();
                            }
                        endwhile;
                    ?>

                </div><!-- #content -->
            </div>
            <div class="col-md-3 second-content">
                <?php get_sidebar(); ?>
            </div>
        </div>

       
	</div><!-- #primary -->
</div><!-- #main-content -->

<?php
get_footer();
