<?php
/**
 * Template Name: Splash Page Template
 *
 * Description: Splash Page Template
 */

get_header(); ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css">

<?php // Loads HTML5 JavaScript file to add support for HTML5 elements in older IE versions. ?>
    <!--[if lt IE 9]>
    <script src="<?php echo get_template_directory_uri(); ?>/js/html5.js" type="text/javascript"></script>
    <![endif]-->
    </head>

<body>

    <header id="header">
        <div class="header-overlay">
            <div class="container">
                <p class="heading">Designed, Crafted, and Curated to outfit the needs of a creative <br>community. This space was</p></br>
                <div class="logo">
                    BUILT NOT BOUGHT.
                </div>
                <ul class="social">
                    <li><a href="#" data-original-title=""><img src="<?php echo get_template_directory_uri(); ?>/images/icon.png" alt=""></a></li>
                    <li><a href="#" data-original-title=""><img src="<?php echo get_template_directory_uri(); ?>/images/icon2.png" alt=""></a></li>
                    <li><a href="#" data-original-title=""><img src="<?php echo get_template_directory_uri(); ?>/images/icon3.png" alt=""></a></li>
                </ul>
                <p class="heading">Built with our own capable hands, creative minds, and the talents of our community,<br> General Provision is an inclusive space that outfits creative professionals with a vehicle <br> for community, craft, and commerce. We are a coworking, productivity, and innovation<br>  space that seeks inspiring people to call this place “home.”  </p>
                <p class="small"><strong>Launching June 2014.</strong></p>
                <div class="header-btn" style="">
                    <form method="post" id="subscribe-form" class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 auto">
                            <input type="text" name="email_id" class="input-medium" id="mail" placeholder="Email Address">
                            <input type="submit" name="submit" value="LETS CREATE TOGETHER" class="btn btn-medium" onClick="return validate()">
                        </div>
                    </form>
                </div>
                <div class="logo"><img src="<?php echo get_template_directory_uri(); ?>/images/splash-logo.png"/></div>
            </div> <!-- End container -->
        </div> <!-- End header-overlay -->
    </header> <!-- End header -->

    <!-- End main -->


    <!-- JavaScript -->
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.easing.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/main.js"></script>

    <script type="text/javascript">
        function validate()
        {
            var email=document.getElementById("mail").value;
            var atpos=email.indexOf('@');
            var dotpos=email.indexOf('.');

            if(atpos==-1 || dotpos==-1 || email.length<5)
            {
                alert("Please Enter Correct Email Address");
                return false;
            }

            return true;

        }
    </script>
<?php
if(isset($_POST['submit']))
{
    $con=mysql_connect('localhost','trimserv_landing','Linuxbean@123','trimserv_landing_page') or die(mysql_errno());
    mysql_select_db('trimserv_landing_page');
    $email=$_POST['email_id'];
    $res=mysql_query("insert into Email_id (User_Email) values('$email') ");
    if(($res)>0)
    {

        echo "<script type='text/javascript'>alert('Your Subscription is Successfull')</script>";

    }
}
?>

<?php get_footer(); ?>