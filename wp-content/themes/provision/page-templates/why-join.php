
<?php 
/* Template Name: Why Join */ 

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
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/membership.css">
  
<div class="page-container">
  <?php get_template_part('page-templates/template-parts/shared/shared', 'navbar'); ?>

  <div id="primary" class="content-area container-fluid">
    <?php
      get_template_part('page-templates/template-parts/why-join/why-join', 'header');
      get_template_part('page-templates/template-parts/shared/shared', 'email'); 
    ?>

    <div class="row">
      <div id="content" role="main">

        <div class="col-md-12 membership-level-content">
          <div class="membership-levels-wrap row">

            <?php if( have_rows('columns') ):
              while ( have_rows('columns') ) : the_row();
                get_template_part('page-templates/template-parts/why-join/why-join', 'columns');
              endwhile; 
            endif; ?>
              
          </div>
        </div>
				
				<?php get_template_part('page-templates/template-parts/membership/member', 'amenities'); ?>

				<div class="membership-cta-wrap">
        	<a href="<?php the_field('membership_cta_url'); ?>" class="membership-cta"><?php the_field('membership_cta_text'); ?></a>
        </div>

      </div>
    </div>

	</div><!-- #primary -->
</div><!-- #main-content -->
<?php wp_footer(); ?>