<?php
/**
 * Template Name: Main Page Template
 *
 * Description: Main Page Template
 */

get_header();

$hero_copy              = get_field('hero_copy');
$main_copy_pre_divider  = get_field('main_copy_pre');
$main_copy_post_divider = get_field('main_copy_post');
?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css">
<meta name="google-site-verification" content="AuP1pT3-JG6TyzCv7TG1SpM9fRpDvSmEaiWkmQyu6XY" />
</head>

<body>

<div class="page-container">
    <div class="top-menu-content">
        <button class="navbar-toggle collapsed sidebar-navbar-collapse" data-target=".navbar-collapse" data-toggle="collapse" type="button">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home" class="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg">
        </a>
        <?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'nav-menu navbar-collapse collapse' ) ); ?>
    </div>

    <section id="section1">
        <div class="video-wrap">
            <div class="video-overlay"></div>
            <video src="<?php echo get_template_directory_uri(); ?>/videos/splash.mp4" type="video/mp4" autoplay loop>
            </video>
        </div>
        <div class="section-content">
            <div class="top-logo marginB30">
                <img src="<?php echo get_template_directory_uri(); ?>/images/gp-logo.png" />
            </div>
            <p class="marginB20"><?php echo $hero_copy; ?></p>
            <div class="gp-form">
                <a href="https://generalprovision.com/free-day-pass/"><button class="daypass">CLAIM YOUR DAY PASS</button></a>
            </div>
            <!-- contact form end -->
            <div class="clearfix"></div>
        </div>
    </section>
    <section id="as-featured-section">
        <div class="section-content">
            <?php get_template_part('page-templates/template-parts/main/as-featured-in', ''); ?>
        </div>
    </section>
    <section id="location">
        <div class="section-content">
            <?php get_template_part('page-templates/template-parts/main/location', ''); ?>
        </div>
    </section>
    <section id="section2">
        <div class="section-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <p><?php echo $main_copy_pre_divider; ?></p>
                        <div class="divider"></div>
                        <p><?php echo $main_copy_post_divider; ?></p>
                        <a href="/join" class="btn">JOIN US</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="section3">
        <div class="section-content">
            <ul id="main_btn_list">
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/section3-left.png" />
                </li>
                <li>
                    <a href="#section3" class="community">
                        <img class="main-btn-bg" src="<?php echo get_template_directory_uri(); ?>/images/section3-1.png" />
                        <img class="main-btn-bg-hover" src="<?php echo get_template_directory_uri(); ?>/images/section3-1-hover.png" />
                        <div class="icon-content">
                            <img class="main-btn-icon" src="<?php echo get_template_directory_uri(); ?>/images/community.png" />
                            <img class="main-btn-icon-hover" src="<?php echo get_template_directory_uri(); ?>/images/community-hover.png" />
                        </div>
                    </a>
                </li>
                <li>
                    <a href="#section3" class="craft">
                        <img class="main-btn-bg" src="<?php echo get_template_directory_uri(); ?>/images/section3-2.png" />
                        <img class="main-btn-bg-hover" src="<?php echo get_template_directory_uri(); ?>/images/section3-2-hover.png" />
                        <div class="icon-content">
                            <img class="main-btn-icon" src="<?php echo get_template_directory_uri(); ?>/images/craft.png" />
                            <img class="main-btn-icon-hover" src="<?php echo get_template_directory_uri(); ?>/images/craft-hover.png" />
                        </div>
                    </a>
                </li>
                <li>
                    <a href="#section3" class="commerce">
                        <img class="main-btn-bg" src="<?php echo get_template_directory_uri(); ?>/images/section3-3.png" />
                        <img class="main-btn-bg-hover" src="<?php echo get_template_directory_uri(); ?>/images/section3-3-hover.png" />
                        <div class="icon-content">
                            <img class="main-btn-icon" src="<?php echo get_template_directory_uri(); ?>/images/commerce.png" />
                            <img class="main-btn-icon-hover" src="<?php echo get_template_directory_uri(); ?>/images/commerce-hover.png" />
                        </div>
                    </a>
                </li>
                <li>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/section3-right.png" />
                </li>
            </ul>
        </div>
    </section>
    <section id="member-review-section">
        <div class="section-content">
            <?php get_template_part('page-templates/template-parts/main/member-review', ''); ?>
        </div>
    </section>
    <section id="section7">
        <div class="section-content">
            <div class="footer-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/images/footer-logo.png" />
            </div>
            <div class="divider start"></div>
            <div class="footer-content">
                <p>A private work club for founders, makers, and creators.</p>
                <p>We're all building something at GP.</p>
            </div>
            <div class="divider end"></div>
        </div>
    </section>

    <?php get_template_part('page-templates/template-parts/shared/shared', 'wire'); ?>


</div>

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

        // $('.fts-instagram-wrapper').addClass('col-lg-3 col-md-6 col-sm-6 col-xs-12');
        // $('#twitter-feed-genprovision').css('max-width', '1210px');

    });
</script>

<?php get_footer(); ?>
