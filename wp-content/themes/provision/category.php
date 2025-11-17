<?php
/**
 * The template for displaying Category pages
 *
 * @link http://codex.wordpress.org/Template_Hierarchy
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

                    <?php if ( have_posts() ) : ?>

                        <h1 class="archive-title"><?php printf( single_cat_title( '', false ) ); ?></h1>

                        <?php
                        // Show an optional term description.
                        $term_description = term_description();
                        if ( ! empty( $term_description ) ) :
                            printf( '<div class="taxonomy-description">%s</div>', $term_description );
                        endif;
                        ?>

                        <?php
                        // Start the Loop.
                        while ( have_posts() ) : the_post();

                            /*
                             * Include the post format-specific template for the content. If you want to
                             * use this in a child theme, then include a file called called content-___.php
                             * (where ___ is the post format) and that will be used instead.
                             */
                            get_template_part( 'content', get_post_format() );

                        endwhile;
                        // Previous/next page navigation.
                        twentyfourteen_paging_nav();

                    else :
                        // If no content, include the "No posts found" template.
                        get_template_part( 'content', 'none' );

                    endif;
                    ?>

                    <?php
                    // Start the Loop.
                    while ( have_posts() ) : the_post();

                        /*
                         * Include the post format-specific template for the content. If you want to
                         * use this in a child theme, then include a file called called content-___.php
                         * (where ___ is the post format) and that will be used instead.
                         */
                        get_template_part( 'content', get_post_format() );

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