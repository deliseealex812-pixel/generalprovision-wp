<?php /* Template Name: About */ ?>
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
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/about.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css">

<div class="page-container">
    <?php get_template_part('page-templates/template-parts/shared/shared', 'navbar'); ?>

    <div id="primary" class="content-area mission container-fluid">

        <?php get_template_part('page-templates/template-parts/about/about', 'header' ); ?>
        <?php get_template_part('page-templates/template-parts/shared/shared', 'email'); ?>
        <?php get_template_part('page-templates/template-parts/about/about', 'leadership'); ?>
        <?php get_template_part('page-templates/template-parts/about/about', 'community'); ?>
        <?php get_template_part('page-templates/template-parts/about/about', 'partners'); ?>
        
    </div><!-- #primary -->
</div><!-- page-container -->

<?php get_template_part('page-templates/template-parts/shared/shared', 'wire'); ?>

<?php get_footer(); ?>

<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.easing.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.scrollTo-1.4.3.1-min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/jquery.localscroll-1.2.7-min.js"></script>

<script type="text/javascript">
    jQuery(function($) {
        $('#main_btn_list').localScroll({hash:true, offset: {top: 0}, duration: 1000, easing:'easeInOutExpo'});

        $('.section-button').on('click', function(e) {
            e.preventDefault();
            var href = $(this).attr('href');
            $(this).fadeOut();
            $(href).fadeIn();
        });

        // $('.feed-info').on('click', function(e) {
        //     var href = $(this).attr('href');
        //     if(href != undefined) location.href = href;
        // });

        // $('.fts-tweeter-wrap').addClass('col-lg-3 col-md-6 col-sm-6 col-xs-12');

        // $('#twitter-feed-genprovision').css('max-width', '1210px');

        $('.leader-content').on('hover', function() {
           $(this).find('.leader-bio').slideToggle();
        });

    });
</script>
