<?php
/**
 * Template Name: Inner Page Template
 *
 * Description: Inner Page Template
 */

get_header(); ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/inner.css">

</head>

<body>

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
    <div class="inner-page-container">
        <?php
        while ( have_posts() ) : the_post();
            $bottom_bg_image = get_field("bottom_bg_image");
            $right_logo_text = get_field("right_logo_text");

            ?>
            <div class="row">
                <div class="col-md-offset-1 col-md-7 primary-content">
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); ?>
                    <hr />
                </div>
                <div class="col-md-3 second-content">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        <?php endwhile; ?>
        <div class="subscribe-content">
            <img src="<?php echo $bottom_bg_image; ?>" />
            <h2>Sign Up for the latest</h2>
            <div class="gp-form">
                <?php
                // contact form shortcode
                echo do_shortcode('[contact-form-7 id="54" title="Contact form 1"]');
                ?>
            </div>
        </div>

    </div>
</div>

<?php get_footer(); ?>