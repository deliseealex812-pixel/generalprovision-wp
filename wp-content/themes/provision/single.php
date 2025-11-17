<?php
/**
 * The Template for displaying all single posts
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

	<div id="primary" class="content-area">
        <div class="row">
            <div id="content" class="site-content col-md-offset-1 col-md-7" role="main">
                <?php
                // Start the Loop.
                while ( have_posts() ) : the_post();

                    /*
                     * Include the post format-specific template for the content. If you want to
                     * use this in a child theme, then include a file called called content-___.php
                     * (where ___ is the post format) and that will be used instead.
                     */
                    get_template_part( 'content', get_post_format() );

                    // Previous/next post navigation.
                    twentyfourteen_post_nav();

                    // If comments are open or we have at least one comment, load up the comment template.
                    if ( comments_open() || get_comments_number() ) {
                        comments_template();
                    }
                endwhile;
                ?>
            </div><!-- #content -->
            <div class="col-md-3 second-content">
                <?php
                    get_sidebar();
                    get_sidebar( 'content' );
                ?>
            </div>
        </div> 
	</div><!-- #primary -->
</div>
<?php
get_footer();
