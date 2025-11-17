<?php
/**
 * The template for displaying the footer
 *
 * Contains footer content and the closing of the #main and #page div elements.
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?>
    <div class="footer">
        <div class="footer-map">
            <div id="googlemap-wrap"></div>
                <div class="map-overlay"></div>
                    <div class="footer-contact-wrap">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/footer.png" />
                        <p>P: <a href="tel:1-954-361-1995">(954) 361-1995</a><br>E: <a href="mailto:Cowork@generalprovision.com">Cowork@generalprovision.com</a></p>
                        <div class="footer-social">
                            <a target="_blank" href="http://facebook.com/generalprovision" class="ico-facebook"></a>
                            <a target="_blank" href="http://www.twitter.com/genprovision" class="ico-twitter"></a>
                            <a target="_blank" href="https://instagram.com/gen_provision/" class="ico-instagram"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="footer-wrap">
            <div class="footer-columns-container">
                <div class="footer-column">
                    <ul>
                        <li class="footer-menu-title">Locations</li>
                        <li>
                            <a target="_blank" href="https://maps.google.com/maps?q=General+Provision+Downtown">
                                Downtown Work Club <br>
                                300 SW 1st Ave, #155<br>
                                Fort Lauderdale, FL 33301
                            </a>
                        </li>
                        <li>
                            <a target="_blank" href="https://maps.google.com/maps?q=General+Provision+FATVillage">
                                FATVillage Work Club<br>
                                525 NW 1st Ave<br>
                                Fort Lauderdale, FL 33301
                            </a>
                        </li>
                        <li><a target="_blank" href="https://www.coworkfromhome.com/">Remote Work Club</a></li>
                        <li><a href="tel:1-954-361-1995">(954) 361-1995</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <ul>
                        <li class="footer-menu-title">Company</li>
                        <li><a href="https://generalprovision.com/news/">News</a></li>
                        <li><a target="_blank" href="https://members.generalprovision.com/en/events">Events</a></li>
                        <li><a href="https://generalprovision.com/swag/">Swag Shop</a></li>
                        <li><a target="_blank" href="https://cafe.generalprovision.com">Coffee Shop</a></li>
                        <li><a href="https://generalprovision.com/coding-bootcamp/">Learn to Code</a></li>
                        <li><a href="https://generalprovision.com/about/">About Us</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <ul>
                        <li class="footer-menu-title">Partners</li>
                        <li><a target="_blank" href="https://trimagency.com/">TRIM</a></li>
                        <li><a target="_blank" href="https://endeavormiami.org/">Endeavor Miami</a></li>
                        <li><a target="_blank" href="https://generalassemb.ly/">General Assembly</a></li>
                        <li><a target="_blank" href="https://fi.co/">Founder Institute</a></li>
                        <li><a target="_blank" href="https://wellscoffees.com/">Wells Coffee</a></li>
                        <li><a target="_blank" href="https://www.startupgrind.com/ft-lauderdale/">Startup Grind</a></li>
                        <li><a target="_blank" href="https://www.ubii.com/">Ubii</a></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
	<?php wp_footer(); ?>
</body>
</html>