<footer>

<div class="container">

    <div class="row footer-link">

        <div class="col-md-5">

            <h4>Range of Services We Offer</h4>

            <div class="row">

                <ul class="topylink col-md-6">

                <li><a href="logo-design.php">Logo Design</a></li>

                <li><a href="website-development.php">Website Development</a></li>

                <li><a href="ecommerce-solutions.php">Ecommerce Web Solutions</a></li>

                <li><a href="motion-graphics.php">Motion Graphics</a></li>

                <li><a href="app-design-and-development.php">App Design</a></li>

                </ul>

                <ul class="topylink  col-md-6">

                 <li><a href="creative-copywriting.php">Creative Copywriting</a></li>

                <li><a href="digital-marketing.php">Digital Marketing</a></li>

                <li><a href="illustration-design.php">Illustration Design</a></li>

                <li><a href="social-media-marketing.php">Social Media Marketing</a></li>

                <li><a href="seo-services.php">SEO Services</a></li>

                </ul>

            </div>

        </div>

        <div class="col-md-2">

            <h4>Salient Web Solutions</h4>

            <ul class="topylink">

               <li><a href="testimonials.php">Testimonial</a></li> 

                <li><a href="packages.php">Packages</a></li>

                <li><a href="combo-package.php">Combo Package</a></li>

                

            </ul>

        </div>

        <div class="col-md-2">

            <h4>Quick Links</h4>

            <ul>

                <li><a href="terms-and-conditions.php">Terms of Use</a></li>

                <li><a href="privacy-policy.php">Privacy Policy</a></li>

                <li><a href="contact-us.php">Contact us</a>-</li>

                <li><a href="refund-policy.php">Refund Policy</a></li>
                
                <li><a href="payment-merchant.php">Payment Merchant</a></li>

            </ul>

        </div>

        <div class="col-md-3">

            <h4>Reach Us At</h4>

            <ul class="contact-link">

                <li><a class="telicon" href="tel:+44 7360 277541"><i class="fa fa-phone"></i>+44 7360 277541</a></li>

                <li><a class="mailicon" href="mailto:info@salientwebsolutions.co.uk"><i class="fa fa-envelope"></i>  info@salientwebsolutions.co.uk</a></li>
                
                <?php if (1 == 0) {?>
                    <li><a class="mailicon" href="javascript:;"><i class="fa fa-map-marker"></i>  28 Farnell Road, Isleworth, England, TW7 6EX.</a></li>
                    
                    <li><a class="mailicon" href="javascript:;"><i class="fa fa-map-marker"></i>  15 Crowland Ave, Hayes UB3 4JN</a></li>
                    
                    <li><a class="mailicon" href="javascript:;"><i class="fa fa-map-marker"></i>  2nd Floor 31 Great St Sutton London EC1V 0NA</a></li>
                <?}?>
                
                <li><a class="mailicon" href="javascript:;"><i class="fa fa-map-marker"></i>  Suite S7 Rays House North Circular Road London, NW10 7XP</a></li>
                


            </ul>

        </div>

    </div>

</div>

<div class="copyright">

    <div class="container">

        <div class="row">

            <div class="col-md-8 copy-left">

                <address> Copyright &copy; <a title="Salient Web Solutions" href="index.php">Salient Web Solutions</a> - All Rights Reserved <?php echo date("Y"); ?>    | Company Registration No. <b>13511342</b>        </address>

                <p></p>

            </div>

            <div class="col-md-4 social-links">

                <div class="social-link">

                    <h4>Follow us on</h4>

                    <ul class="footer-social">

                        <li><a href="https://www.facebook.com/salientwebsite/" class="facebook" target="_blank"><i class="fa fa-facebook-f"></i></a></li>

                        <!-- <li><a href="https://twitter.com/affinity_logo/" class="twitter" target="_blank"><i class="fa fa-twitter"></i></a></li> -->

                        <li><a href="https://www.instagram.com/salientwebsolutions/" class="instagram" target="_blank"><i class="fa fa-instagram"></i></a></li>

                        <!-- <li><a href="https://www.pinterest.com/affinity_logo/" class="pinterest" target="_blank"><i class="fa fa-pinterest"></i></a></li> -->

                        <li><a href="https://www.linkedin.com/company/87385588/" class="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a></li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

</footer>



<div style="display: none;" class="popupform" id="popupformWebsite">

<h2>We are here to help!</h2>

<p>Providing you the perfect solution for your business needs. Let's work together and unlock doors to success.</p>

    <form action="sendmail.php" method="post" class="validate-popupform">
         <!-- Honeypot - spam protection -->
         <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">

         <?php

                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                ?>

        <div class="row">

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-user" aria-hidden="true"></i>

                        <input type="text" class="required placeholder1" required="" placeholder="Full Name *" name="Name">

                         <input type="hidden" name="form-name" value="Order Form Query">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-envelope" aria-hidden="true"></i>

                        <input type="email" class="required email placeholder1" required="" placeholder="Email Address *" name="Email">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <input type="text" class="required number placeholder1" minlength="10" maxlength="15" required="" placeholder="Phone No. *" name="Number" onkeypress="validate(event)">

                    </li>

                </ul>

            </div>

             <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                       <select name="package" id="packages" class="valid safari_only form-control" aria-invalid="false" required="">

                            <option value="">Select Package</option>

                            <optgroup class="pack_select" label="&nbsp;&nbsp;&nbsp;&nbsp;----------------------------------------">

                            <option>Select Package</option>

                            <option value="Basic Logo Package - £35.00">Basic Logo Package - £35.00</option>

                            <option value="STARTUP LOGO Package - £65.00">STARTUP LOGO Package - £65.00</option>

                            <option value="PROFESSIONAL LOGO  Package - £99.99">PROFESSIONAL LOGO  Package - £99.99</option>

                            <option value="BUSINESS LOGO PACKAGE - £149.99">BUSINESS LOGO PACKAGE - £149.99</option>

                            <option value="LOGO & WEB PACKAGE - £249.99">LOGO & WEB PACKAGE - £249.99</option>

                            <option value="START UP WEBSITE PACKAGE £299">START UP WEBSITE PACKAGE £299</option>

                            <option value="PROFESSIONAL WEBSITE PACKAGE - £544">PROFESSIONAL WEBSITE PACKAGE - £544</option>

                            <option value="IDENTITY WEB PACKAGE - £924">IDENTITY WEB PACKAGE - £924</option>

                            <option value="ELITE WEB PACKAGE - £1,324">ELITE WEB PACKAGE - £1,324</option>

                            <option value="BUSINESS WEB PACKAGE - £1,824">BUSINESS WEB PACKAGE - £1,824</option>

                            <option value="2D BASIC VIDEO PACKAGE - £329.00">2D BASIC VIDEO PACKAGE - £329.00</option>

                            <option value="2D STARTUP VIDEO PACKAGE - £829.00">2D STARTUP VIDEO PACKAGE - £829.00</option>

                            <option value="2D PROFESSIONAL VIDEO PACKAGE - £1,329.00">2D PROFESSIONAL VIDEO PACKAGE - £1,329.00</option>

                            <option value="2D ELITE VIDEO PACKAGE - £2,029.00">2D ELITE VIDEO PACKAGE - £2,029.00</option>

                            <option value="2D CORPORATE VIDEO PACKAGE - £2,729.00">2D CORPORATE VIDEO PACKAGE - £2,729.00</option>

                            

                            <option value="3D BASIC VIDEO PACKAGE - £3,229.00">3D BASIC VIDEO PACKAGE - £3,229.00</option>

                            <option value="3D STARTUP VIDEO PACKAGE - £4,459.00">3D STARTUP VIDEO PACKAGE - £4,459.00</option>

                            

                            <option value="3D PROFESSIONAL VIDEO PACKAGE - £5,459.00">3D PROFESSIONAL VIDEO PACKAGE - £5,459.00</option>

                            <option value="3D ELITE VIDEO PACKAGE - £6,659.00">3D ELITE VIDEO PACKAGE - £6,659.00</option>

                            <option value="WEB CONTENT BASIC PACKAGE - £129.00">WEB CONTENT BASIC PACKAGE - £129.00</option>

                            

                            <option value="WEB CONTENT STARTER PACKAGE - £499.00">WEB CONTENT STARTER PACKAGE - £499.00</option>

                            <option value="WEB CONTENT PROFESSIONAL PACKAGE - £849.00">WEB CONTENT PROFESSIONAL PACKAGE - £849.00</option>

                            <option value="WEB CONTENT IDENTITY PACKAGE - £1849.00">WEB CONTENT IDENTITY PACKAGE - £1849.00</option>

                            <option value="ARTICLE WRITING PACKAGE - £149.00">ARTICLE WRITING PACKAGE - £149.00</option>

                            <option value="BLOG WRITING PACKAGE - £129.00">BLOG WRITING PACKAGE - £129.00</option>

                            <option value="BEGINNERS ILLUSTRATIVE PACKAGE - £195">BEGINNERS ILLUSTRATIVE PACKAGE - £195</option>

                            <option value="PROFESSIONAL ILLUSTRATIVE PACKAGE - £265">PROFESSIONAL ILLUSTRATIVE PACKAGE - £265</option>

                            <option value="3D LOGO PACKAGE - £365">3D LOGO PACKAGE - £365</option>

                            <option value="3D ANIMATED LOGO PACKAGE - £445">3D ANIMATED LOGO PACKAGE - £445</option>

                            <option value="STARTUP PACKAGE - £349.99">STARTUP PACKAGE - £349.99</option>

                            

                            <option value="SCALING PACKAGE - £699.99">SCALING PACKAGE - £699.99</option>

                            <option value="VENTURE PACKAGE - £1,199.99">VENTURE PACKAGE - £1,199.99</option>

                            

                            <option value="BASIC SEO PACKAGE - £999.99">BASIC SEO PACKAGE - £999.99</option>

                            <option value="PREMIUM SEO PACKAGE - £1499.99">PREMIUM SEO PACKAGE - £1499.99</option>

                            <option value="PLATINUM SEO PACKAGE - £1999.99">PLATINUM SEO PACKAGE - £1999.99</option>

                                <option value="BEGINNERS E-COMMERCE PACKAGE - £895">BEGINNERS E-COMMERCE PACKAGE - £895</option>

                            <option value="CORPORATE E-COMMERCE PACKAGE - £1,695">CORPORATE E-COMMERCE PACKAGE - £1,695</option>

                            <option value="ELITE E-COMMERCE PACKAGE- £2,595">ELITE E-COMMERCE PACKAGE- £2,595</option>

                            <option value="CUSTOMIZED WEB PORTAL- £ 4,499.00">CUSTOMIZED WEB PORTAL- £ 4,499.00</option>

                            <option value="ADVANCED E-COMMERCE PACKAGE- £ 4,995.00">ADVANCED E-COMMERCE PACKAGE- £ 4,995.00</option>

                            <option value="BASIC COMBO PACKAGE- £619">BASIC COMBO PACKAGE- £619</option>

                            <option value="START UP COMBO PACKAGE- £994">START UP COMBO PACKAGE- £994</option>

                            <option value="PROFESSIONAL COMBO PACKAGE- £1299">PROFESSIONAL COMBO PACKAGE- £1299</option>

                            <option value="ELITE COMBO PACKAGE- £1529">ELITE COMBO PACKAGE- £1529</option>

                            <option value="BUSINESS COMBO PACKAGE- £1799">BUSINESS COMBO PACKAGE- £1799</option>

                            <option value="GOLD COMBO PACKAGE- £3999">GOLD COMBO PACKAGE- £3999</option>

                            <option value="ADVANCE COMBO PACKAGE- £ 5,029.00">ADVANCE COMBO PACKAGE- £ 5,029.00</option>

                                   </optgroup>                 

                        </select>

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                        <textarea name="Message" class="required placeholder1" required="" placeholder="To help us understand better, enter a brief description about your project."></textarea>

                    </li>

                </ul>

            </div>
            
            <div class="col-md-12">
                <ul>
                    <li>
                        <div class="g-recaptcha" data-sitekey="6LepcC8mAAAAAKwqGoPsSKErT_jk7UEapERmdlIQ"></div>
        	            <?php
        	            if(isset($_GET['recaptcha'])){
        	            ?>
        	                <div style="color:red;font-size:12px;">Recaptcha requires verification. </div>
        	           <?php
        	           }
        	           ?>
                    </li>
                </ul>
            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <input type="submit" value="Submit">

                    <input class="" type="hidden" name="ctry" value="" />

                   <input type="hidden" name="pc" value="">



                <input type="hidden" name="cip" value="">

                <input type="hidden" name="hiddencapcha" value="">

                <input type="hidden" id="location" name="locationURL" value="index.php" />

                <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>

                    </li>

                </ul>

            </div>

        </div>

    </form>

</div>

<div style="display:none;" class="popupform" id="popupformVideo">

<h2>We are here to help!</h2>

<p>Providing you the perfect solution for your business needs. Let's work together and unlock doors to success.</p>

    <form action="sendmail.php" method="post" class="validate-popupform">
         <!-- Honeypot - spam protection -->
         <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">

         <?php

                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                ?>

        <div class="row">

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-user" aria-hidden="true"></i>

                        <input type="text" class="required placeholder1" required="" placeholder="Full Name *" name="Name">

                         <input type="hidden" name="form-name" value="Order Form Query">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-envelope" aria-hidden="true"></i>

                        <input type="email" class="required email placeholder1" required="" placeholder="Email Address *" name="Email">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <input type="text" class="required number placeholder1" minlength="10" maxlength="15" required="" placeholder="Phone No. *" name="Number" onkeypress="validate(event)">

                    </li>

                </ul>

            </div>

             <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <select name="Interested" id="packages2" disabled>

                            <option>Select Package</option>

                        <option value="Basic Logo Package - £35.00">Basic Logo Package - £35.00</option>

                            <option value="STARTUP LOGO Package - £65.00">STARTUP LOGO Package - £65.00</option>

                            <option value="PROFESSIONAL LOGO  Package - £99.99">PROFESSIONAL LOGO  Package - £99.99</option>

                            <option value="BUSINESS LOGO PACKAGE - £149.99">BUSINESS LOGO PACKAGE - £149.99</option>

                            <option value="LOGO & WEB PACKAGE - £249.99">LOGO & WEB PACKAGE - £249.99</option>

                            <option value="START UP WEBSITE PACKAGE £299">START UP WEBSITE PACKAGE £299</option>

                            <option value="PROFESSIONAL WEBSITE PACKAGE - £544">PROFESSIONAL WEBSITE PACKAGE - £544</option>

                            <option value="IDENTITY WEB PACKAGE - £924">IDENTITY WEB PACKAGE - £924</option>

                            <option value="ELITE WEB PACKAGE - £1,324">ELITE WEB PACKAGE - £1,324</option>

                            <option value="BUSINESS WEB PACKAGE - £1,824">BUSINESS WEB PACKAGE - £1,824</option>

                            <option value="2D BASIC VIDEO PACKAGE - £329.00">2D BASIC VIDEO PACKAGE - £329.00</option>

                            <option value="2D STARTUP VIDEO PACKAGE - £829.00">2D STARTUP VIDEO PACKAGE - £829.00</option>

                            <option value="2D PROFESSIONAL VIDEO PACKAGE - £1,329.00">2D PROFESSIONAL VIDEO PACKAGE - £1,329.00</option>

                            <option value="2D ELITE VIDEO PACKAGE - £2,029.00">2D ELITE VIDEO PACKAGE - £2,029.00</option>

                            <option value="2D CORPORATE VIDEO PACKAGE - £2,729.00">2D CORPORATE VIDEO PACKAGE - £2,729.00</option>

                            

                            <option value="3D BASIC VIDEO PACKAGE - £3,229.00">3D BASIC VIDEO PACKAGE - £3,229.00</option>

                            <option value="3D STARTUP VIDEO PACKAGE - £4,459.00">3D STARTUP VIDEO PACKAGE - £4,459.00</option>

                            

                            <option value="3D PROFESSIONAL VIDEO PACKAGE - £5,459.00">3D PROFESSIONAL VIDEO PACKAGE - £5,459.00</option>

                            <option value="3D ELITE VIDEO PACKAGE - £6,659.00">3D ELITE VIDEO PACKAGE - £6,659.00</option>

                            <option value="WEB CONTENT BASIC PACKAGE - £129.00">WEB CONTENT BASIC PACKAGE - £129.00</option>

                            

                            <option value="WEB CONTENT STARTER PACKAGE - £499.00">WEB CONTENT STARTER PACKAGE - £499.00</option>

                            <option value="WEB CONTENT PROFESSIONAL PACKAGE - £849.00">WEB CONTENT PROFESSIONAL PACKAGE - £849.00</option>

                            <option value="WEB CONTENT IDENTITY PACKAGE - £1849.00">WEB CONTENT IDENTITY PACKAGE - £1849.00</option>

                            <option value="ARTICLE WRITING PACKAGE - £149.00">ARTICLE WRITING PACKAGE - £149.00</option>

                            <option value="BLOG WRITING PACKAGE - £129.00">BLOG WRITING PACKAGE - £129.00</option>

                            <option value="BEGINNERS ILLUSTRATIVE PACKAGE - £195">BEGINNERS ILLUSTRATIVE PACKAGE - £195</option>

                            <option value="PROFESSIONAL ILLUSTRATIVE PACKAGE - £265">PROFESSIONAL ILLUSTRATIVE PACKAGE - £265</option>

                            <option value="3D LOGO PACKAGE - £365">3D LOGO PACKAGE - £365</option>

                            <option value="3D ANIMATED LOGO PACKAGE - £445">3D ANIMATED LOGO PACKAGE - £445</option>

                            <option value="STARTUP PACKAGE - £349.99">STARTUP PACKAGE - £349.99</option>

                            

                            <option value="SCALING PACKAGE - £699.99">SCALING PACKAGE - £699.99</option>

                            <option value="VENTURE PACKAGE - £1,199.99">VENTURE PACKAGE - £1,199.99</option>

                            

                            <option value="BASIC SEO PACKAGE - £999.99">BASIC SEO PACKAGE - £999.99</option>

                            <option value="PREMIUM SEO PACKAGE - £1499.99">PREMIUM SEO PACKAGE - £1499.99</option>

                            <option value="PLATINUM SEO PACKAGE - £1999.99">PLATINUM SEO PACKAGE - £1999.99</option>

                                <option value="BEGINNERS E-COMMERCE PACKAGE - £895">BEGINNERS E-COMMERCE PACKAGE - £895</option>

                            <option value="CORPORATE E-COMMERCE PACKAGE - £1,695">CORPORATE E-COMMERCE PACKAGE - £1,695</option>

                            <option value="ELITE E-COMMERCE PACKAGE- £2,595">ELITE E-COMMERCE PACKAGE- £2,595</option>

                            

                        </select>

                        <input type="hidden" id="packages-val" class="placeholder1" name="Interest" value="" >

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                        <textarea name="Message" class="required placeholder1" required="" placeholder="To help us understand better, enter a brief description about your project."></textarea>

                    </li>

                </ul>

            </div>
            
            <div class="col-md-12">
                <ul>
                    <li>
                        <div class="g-recaptcha" data-sitekey="6LepcC8mAAAAAKwqGoPsSKErT_jk7UEapERmdlIQ"></div>
        	            <?php
        	            if(isset($_GET['recaptcha'])){
        	            ?>
        	                <div style="color:red;font-size:12px;">Recaptcha requires verification. </div>
        	           <?php
        	           }
        	           ?>
                    </li>
                </ul>
            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <input type="submit" value="Submit">

                    <input class="" type="hidden" name="ctry" value="" />

                   <input type="hidden" name="pc" value="">



                <input type="hidden" name="cip" value="">

                <input type="hidden" name="hiddencapcha" value="">

                <input type="hidden" id="location" name="locationURL" value="index.php" />

                <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>

                    </li>

                </ul>

            </div>

        </div>

    </form>

<div style="display: none;" class="popupform" id="popupformSending">


    <h2>We are here to help!</h2>

    <p>Providing you the perfect solution for your business needs. Let's work together and unlock doors to success.</p>

    <form action="sendmail.php" method="post" class="validate-popupform">
         <!-- Honeypot - spam protection -->
         <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">

         <?php

                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                ?>

        <div class="row">

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-user" aria-hidden="true"></i>

                        <input type="text" class="required placeholder1" required="" placeholder="Full Name *" name="Name">

                         <input type="hidden" name="form-name" value="Order Form Query">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-envelope" aria-hidden="true"></i>

                        <input type="email" class="required email placeholder1" required="" placeholder="Email Address *" name="Email">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <input type="text" class="required number placeholder1" minlength="10" maxlength="15" required="" placeholder="Phone No. *" name="Number" onkeypress="validate(event)">

                    </li>

                </ul>

            </div>

             <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <select name="Interest" id="packages3" class="pack_select">

                            <option>Select Package</option>

                            <option value="Basic Logo Package - £35.00">Basic Logo Package - £35.00</option>

                            <option value="STARTUP LOGO Package - £65.00">STARTUP LOGO Package - £65.00</option>

                            <option value="PROFESSIONAL LOGO  Package - £99.99">PROFESSIONAL LOGO  Package - £99.99</option>

                            <option value="BUSINESS LOGO PACKAGE - £149.99">BUSINESS LOGO PACKAGE - £149.99</option>

                            <option value="LOGO & WEB PACKAGE - £249.99">LOGO & WEB PACKAGE - £249.99</option>

                            <option value="START UP WEBSITE PACKAGE £299">START UP WEBSITE PACKAGE £299</option>

                            <option value="PROFESSIONAL WEBSITE PACKAGE - £544">PROFESSIONAL WEBSITE PACKAGE - £544</option>

                            <option value="IDENTITY WEB PACKAGE - £924">IDENTITY WEB PACKAGE - £924</option>

                            <option value="ELITE WEB PACKAGE - £1,324">ELITE WEB PACKAGE - £1,324</option>

                            <option value="BUSINESS WEB PACKAGE - £1,824">BUSINESS WEB PACKAGE - £1,824</option>

                            <option value="2D BASIC VIDEO PACKAGE - £329.00">2D BASIC VIDEO PACKAGE - £329.00</option>

                            <option value="2D STARTUP VIDEO PACKAGE - £829.00">2D STARTUP VIDEO PACKAGE - £829.00</option>

                            <option value="2D PROFESSIONAL VIDEO PACKAGE - £1,329.00">2D PROFESSIONAL VIDEO PACKAGE - £1,329.00</option>

                            <option value="2D ELITE VIDEO PACKAGE - £2,029.00">2D ELITE VIDEO PACKAGE - £2,029.00</option>

                            <option value="2D CORPORATE VIDEO PACKAGE - £2,729.00">2D CORPORATE VIDEO PACKAGE - £2,729.00</option>

                            

                            <option value="3D BASIC VIDEO PACKAGE - £3,229.00">3D BASIC VIDEO PACKAGE - £3,229.00</option>

                            <option value="3D STARTUP VIDEO PACKAGE - £4,459.00">3D STARTUP VIDEO PACKAGE - £4,459.00</option>

                            

                            <option value="3D PROFESSIONAL VIDEO PACKAGE - £5,459.00">3D PROFESSIONAL VIDEO PACKAGE - £5,459.00</option>

                            <option value="3D ELITE VIDEO PACKAGE - £6,659.00">3D ELITE VIDEO PACKAGE - £6,659.00</option>

                            <option value="WEB CONTENT BASIC PACKAGE - £129.00">WEB CONTENT BASIC PACKAGE - £129.00</option>

                            

                            <option value="WEB CONTENT STARTER PACKAGE - £499.00">WEB CONTENT STARTER PACKAGE - £499.00</option>

                            <option value="WEB CONTENT PROFESSIONAL PACKAGE - £849.00">WEB CONTENT PROFESSIONAL PACKAGE - £849.00</option>

                            <option value="WEB CONTENT IDENTITY PACKAGE - £1849.00">WEB CONTENT IDENTITY PACKAGE - £1849.00</option>

                            <option value="ARTICLE WRITING PACKAGE - £149.00">ARTICLE WRITING PACKAGE - £149.00</option>

                            <option value="BLOG WRITING PACKAGE - £129.00">BLOG WRITING PACKAGE - £129.00</option>

                            <option value="BEGINNERS ILLUSTRATIVE PACKAGE - £195">BEGINNERS ILLUSTRATIVE PACKAGE - £195</option>

                            <option value="PROFESSIONAL ILLUSTRATIVE PACKAGE - £265">PROFESSIONAL ILLUSTRATIVE PACKAGE - £265</option>

                            <option value="3D LOGO PACKAGE - £365">3D LOGO PACKAGE - £365</option>

                            <option value="3D ANIMATED LOGO PACKAGE - £445">3D ANIMATED LOGO PACKAGE - £445</option>

                            <option value="STARTUP PACKAGE - £349.99">STARTUP PACKAGE - £349.99</option>

                            

                            <option value="SCALING PACKAGE - £699.99">SCALING PACKAGE - £699.99</option>

                            <option value="VENTURE PACKAGE - £1,199.99">VENTURE PACKAGE - £1,199.99</option>

                            

                            <option value="BASIC SEO PACKAGE - £999.99">BASIC SEO PACKAGE - £999.99</option>

                            <option value="PREMIUM SEO PACKAGE - £1499.99">PREMIUM SEO PACKAGE - £1499.99</option>

                            <option value="PLATINUM SEO PACKAGE - £1999.99">PLATINUM SEO PACKAGE - £1999.99</option>

                                <option value="BEGINNERS E-COMMERCE PACKAGE - £895">BEGINNERS E-COMMERCE PACKAGE - £895</option>

                            <option value="CORPORATE E-COMMERCE PACKAGE - £1,695">CORPORATE E-COMMERCE PACKAGE - £1,695</option>

                            <option value="ELITE E-COMMERCE PACKAGE- £2,595">ELITE E-COMMERCE PACKAGE- £2,595</option>

                        </select>

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                        <textarea name="Message" class="required placeholder1" required="" placeholder="To help us understand better, enter a brief description about your project."></textarea>

                    </li>

                </ul>

            </div>
            
            <div class="col-md-12">
                <ul>
                    <li>
                        <div class="g-recaptcha" data-sitekey="6LepcC8mAAAAAKwqGoPsSKErT_jk7UEapERmdlIQ"></div>
        	            <?php
        	            if(isset($_GET['recaptcha'])){
        	            ?>
        	                <div style="color:red;font-size:12px;">Recaptcha requires verification. </div>
        	           <?php
        	           }
        	           ?>
                    </li>
                </ul>
            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <input type="submit" value="Submit">

                    <input class="" type="hidden" name="ctry" value="" />

                   <input type="hidden" name="pc" value="">



                <input type="hidden" name="cip" value="">

                <input type="hidden" name="hiddencapcha" value="">

                <input type="hidden" id="location" name="locationURL" value="index.php" />

                <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>

                    </li>

                </ul>

            </div>

        </div>

    </form>

</div>

<!-- <div style="display: none;" class="popupform" id="popupform_writing">

    <h2>We are here to help!</h2>

    <p>Providing you the perfect solution for your business needs. Let's work together and unlock doors to success.</p>

    <form action="https://www.salientwebsolutions.co.uk/webpages/bannerFormController.php" method="post" class="validate-popupform">

        <div class="row">

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-user" aria-hidden="true"></i>

                        <input type="text" class="required placeholder1" required="" placeholder="Full Name *" name="Name">

                         <input type="hidden" name="form-name" value="Order Form Query">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-envelope" aria-hidden="true"></i>

                        <input type="email" class="required email placeholder1" required="" placeholder="Email Address *" name="Email">

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <input type="text" class="required number placeholder1" minlength="10" maxlength="15" required="" placeholder="Phone No. *" name="Number" onkeypress="validate(event)">

                    </li>

                </ul>

            </div>

             <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-phone" aria-hidden="true"></i>

                        <select name="Interest" id="packages" class="pack_select">

                            <option>Select Package</option>

                            <option value"Basic Logo Package - £45.00">Basic Logo Package - £45.00</option>

                            <option value"STARTUP LOGO Package - £69.99">STARTUP LOGO Package - £69.99</option>

                            <option value"PROFESSIONAL LOGO  Package - £119.99">PROFESSIONAL LOGO  Package - £119.99</option>

                            <option value"IDENTITY LOGO Package - £169.99">IDENTITY LOGO Package - £169.99</option>

                            <option value"CORPORATE LOGO Package - £219.99">CORPORATE LOGO Package - £219.99</option>

                            <option value"ELITE LOGO Package Only £419.99">ELITE LOGO Package Only £419.99</option>

                            <option value"Basic Website Package - £219.99">Basic Website Package - £219.99</option>

                            <option value"Start Up Website Package - £394">Start Up Website Package - £394</option>

                            <option value"Professional Website Package - £819">Professional Website Package - £819</option>

                            <option value"Elite Website Package - £1399">Elite Website Package - £1399</option>

                            <option value"Identity Website Package - £1799">Identity Website Package - £1799</option>

                            <option value"Corporate Website Package - £2,999.99">Corporate Website Package - £2,999.99</option>

                            <option value"Basic Video Package - £329.00">Basic Video Package - £329.00</option>

                            <option value"2D STARTUP VIDEO Package - £829.00">2D STARTUP VIDEO Package - £829.00</option>

                            <option value"2D PROFESSIONAL VIDEO Package - £1,329.00">2D PROFESSIONAL VIDEO Package - £1,329.00</option>

                            

                            <option value"2D ELITE VIDEO Package - £2,029.00">2D ELITE VIDEO Package - £2,029.00</option>

                            <option value"2D CORPORATE VIDEO Package - £2,729.00">2D CORPORATE VIDEO Package - £2,729.00</option>

                            

                            <option value"3D BASIC VIDEO  Package - £3,229.00">3D BASIC VIDEO  Package - £3,229.00</option>

                            <option value"3D STARTUP VIDEO  Package - £4,459.00">3D STARTUP VIDEO  Package - £4,459.00</option>

                            <option value"3D PROFESSIONAL VIDEO Package - £5,459.00">3D PROFESSIONAL VIDEO Package - £5,459.00</option>

                            

                            <option value"3D ELITE VIDEO Package - £6,659.00">3D ELITE VIDEO Package - £6,659.00</option>

                            <option value"Web Content Basic Package - £129.00">Web Content Basic Package - £129.00</option>

                            <option value"WEB CONTENT STARTER Package - £499.00">WEB CONTENT STARTER Package - £499.00</option>

                            <option value"Web Content Professional Package - £849">Web Content Professional Package - £849</option>

                            <option value"WEB CONTENT IDENTITY Package - £1849.00">WEB CONTENT IDENTITY Package - £1849.00</option>

                            <option value"ARTICLE WRITING Package - £149.00">ARTICLE WRITING Package - £149.00</option>

                            <option value"BLOG WRITING Package - £129.00">BLOG WRITING Package - £129.00</option>

                            <option value"BASIC ILLUSTRATIVE Package - £294.99">BASIC ILLUSTRATIVE Package - £294.99</option>

                            <option value"STARTUP ILLUSTRATIVE Package - £394.99">STARTUP ILLUSTRATIVE Package - £394.99</option>

                            <option value"PROFESSIONAL ILLUSTRATIVE Package - £594.99">PROFESSIONAL ILLUSTRATIVE Package - £594.99</option>

                            <option value"3D Logo Package - £544.99">3D Logo Package - £544.99</option>

                            <option value"Startup  Package - £349.99">Startup  Package - £349.99</option>

                            

                            <option value"SCALING Package - £699.99">SCALING Package - £699.99</option>

                            <option value"VENTURE Package - £1,199.99">VENTURE Package - £1,199.99</option>

                            

                            <option value"BASIC SEO  Package - £999.99">BASIC SEO  Package - £999.99</option>

                            <option value"Premium SEO Package - £1499.99">Premium SEO Package - £1499.99</option>

                            <option value"PLATINUM SEO Package - £1999.99">PLATINUM SEO Package - £1999.99</option>

                                                    

                        </select>

                        

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                        <textarea name="Message" class="required placeholder1" required="" placeholder="To help us understand better, enter a brief description about your project."></textarea>

                    </li>

                </ul>

            </div>

            <div class="col-md-12">

                <ul>

                    <li>

                        <input type="submit" value="Submit">

                    <input class="" type="hidden" name="ctry" value="" />

                   <input type="hidden" name="pc" value="">



                <input type="hidden" name="cip" value="">

                <input type="hidden" name="hiddencapcha" value="">

                <input type="hidden" id="location" name="locationURL" value="index.php" />

                <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>

                    </li>

                </ul>

            </div>

        </div>

    </form>

</div>

 -->



</div></div></div>





<div class="floatbutton">

  <div class="btns_wrap">

    <a href="javascript:;" class="chat_wrap" onclick="setButtonURL();">

      <span class="icoo"><i class="fa fa-comment"></i></span>

      <span>Chat With Us</span>

    </a>

    <a href="tel:+44 7360 277541" class="call_wrap">

      <span class="icoo"><i class="fa fa-phone"></i></span>

      <span> +44 7360 277541</span>

    </a>

  </div>

  <div class="clickbutton"><div class="crossplus"> LET’S GET STARTED</div></div>

  <div class="banner-form">

    <h3>Sign Up Now &  <br><Strong>Let’s Get Started</Strong></h3>

    <div class="banform">

      <div class="container">

        <div class="row">

          <div class="ban-form">

            <form class="cmxform" id="bannerform"  method="POST" action="sendmail.php">
                 <!-- Honeypot - spam protection -->
                 <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">

                 <?php

                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                ?>

              <div class="row">

                <div class="col-lg-12">

                  <div class="fldset">

                    <input id="username" name="Name" minlength="2" type="text" placeholder="Enter your name *" required />

                    <input name="form-name" type="hidden" value="Floating Form Query" />

                  </div>

                </div>

                <div class="col-lg-12">

                  <div class="fldset">

                    <input id="cemail" type="email" name="Email" placeholder="Enter email here *" required>

                  </div>

                </div>

                <div class="col-lg-12">

                  <div class="fldset">

                    <input id="phone-coun" name="Number" type="text" placeholder="Phone Number *" maxlength="10" onkeypress="return isNumberKey(event);" required />

                  </div>

                </div>

                <div class="col-lg-12">

                  <div class="fldset">

                    <textarea name="Message" id="" rows="7" placeholder="Talk About Your Project"></textarea>

                  </div>

                </div>

            
            <div class="col-md-12">
                <ul>
                    <li>
                        <div class="g-recaptcha" data-sitekey="6LepcC8mAAAAAKwqGoPsSKErT_jk7UEapERmdlIQ"></div>
        	            <?php
        	            if(isset($_GET['recaptcha'])){
        	            ?>
        	                <div style="color:red;font-size:12px;">Recaptcha requires verification. </div>
        	           <?php
        	           }
        	           ?>
                    </li>
                </ul>
            </div>
                

                <div class="col-lg-12">

                  <div class="fldset">

                    <input name="submit" type="submit" placeholder="Connect With Us" required />

                    <script type="text/javascript">

                    document.getElementById('location').value = window.location.href;

                    </script>

                    <input type="hidden" name="hiddencapcha" value="">

                    <input type="hidden" name="ctry" value="">

                    <input type="hidden" name="pc" value="">

                    <input type="hidden" name="cip" >



              <input type="hidden" id="location" name="locationURL" value="http://websitemation.com/" />

                                  <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>

                  </div>

                </div>

              </div>

            </form>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>







<div class="socialwrp">

</div>



<script type="text/javascript" src="../ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js" ></script>

<script type="text/javascript" src="assets/js/lib.js" ></script>



<script type="text/javascript" src="assets/js/functions.js"></script>



<script>







$('#frm1').submit(function(e) {

         e.preventDefault();

        $.ajax({

            type: 'POST',

            url: '/webpages/step1Controller.php',

            data: $(this).serialize(),

            error: function()

            {

              alert("Request Failed");

            },

            success: function(response)

            { 

       

                if(response >'0'){

                    console.log(response);

                $('#frm1').css('display','none');

                $('#frm2').css('display','block');

                $('.step.step1').removeClass('active');

                $('.step.step2').addClass('active');

                $('.step-bar').css('width','30%');

                $('#step2-user').val(response);

                    

            //   window.location.href = "";



                }else{

                }



            } // this was missing



        });

        return false;

    }); 





                

                

// 



    

$('#frm2').submit(function(e) {

         e.preventDefault();

        

        $('#sub1').val('Sending..');

        var form_data = new FormData(); 

        

        var file_data1 = $("#profile-img1").prop("files")[0]; 

        var file_data2 = $("#profile-img2").prop("files")[0];

       

        form_data.append("file1", file_data1) // Appending parameter named file with properties of file_field to form_data

        form_data.append("file2", file_data2)

  

        var frmValue1 = $('#frm2').serializeArray();

        

        $.each(frmValue1, function (key, input) {

            form_data.append(input.name,input.value);

        });

        

        $.ajax({

            url: '/webpages/step1Controller.php',

            dataType: 'script',

            cache: false,

            contentType: false,

            processData: false,

            type: 'POST',

            data: form_data,

            error: function()

            {

              alert("Request Failed");

              $('#sub1').val('Next');

            },

            success: function(response)

            { 

       

                if(response !=''){

                    console.log(response);

                $('#frm2').css('display','none');

                $('#frm3').css('display','block');

                $('.step.step2').removeClass('active');

                $('.step.step3').addClass('active');

                $('.step-bar').css('width','60%');

                $('#step3-user').val(response);

                $('#sub1').val('Next');

                $('html, body').animate({scrollTop:$("body").offset().top},500);

                

                    

            //   window.location.href = "";



                }else{

                    $('#sub1').val('Next');

                    console.log(response+'3');

                }



            } // this was missing



        });

        return false;

    });

    

$('#frm3').submit(function(e) {

         e.preventDefault();

         

        $('#last-sub').val('Sending..');

        $.ajax({

            type: 'POST',

            url: '/webpages/step1Controller.php',

            data: $(this).serialize(),

           error: function()

            {

              alert("Request Failed");

              $('#last-sub').val('Submit');

            },

            success: function(response)

            { 

       

                if(response =='passed'){

                    console.log(response);

                    $('#last-sub').val('Submit');

                $('html, body').animate({scrollTop:$("body").offset().top},500);

                window.location.href = "thankyou.php";



                }else{

                    $('#last-sub').val('Submit');

                    console.log(response+'3');

                }



            } // this was missing



        });

        return false;

    });    

    

    

    document.getElementById('iban').addEventListener('input', function (e) {

      e.target.value = e.target.value.replace(/[^\dA-Z]/g, '').replace(/(.{4})/g, '$1 ').trim();

    });

    



function readURL(input) {

        if (input.files && input.files[0]) {

            var reader = new FileReader();

            var extension = input.files[0].name.split('.').pop().toLowerCase();  //file extension from input file

            

            reader.onload = function (e) {

                console.log(extension);

                

                if(extension=='png' || extension=='jpg' || extension=='ico' || extension=='svg' || extension=='gif'){

                    $('#profile-img-tag1').attr('src', e.target.result);

                    $('#profile-img-tag1').addClass('input-img');

                }else{

                    $('#profile-img-tag1').attr('src', e.target.result);

                    $('#profile-img-tag1').removeClass('input-img');

                }    

            }

            reader.readAsDataURL(input.files[0]);

        }

    }

    $("#profile-img1").change(function(){

        readURL(this);

    });

    

function readURL2(input) {

        if (input.files && input.files[0]) {

            var reader = new FileReader();

            var extension = input.files[0].name.split('.').pop().toLowerCase();  //file extension from input file

            

            reader.onload = function (e) {

                console.log(extension);

                

                if(extension=='png' || extension=='jpg' || extension=='ico' || extension=='svg' || extension=='gif'){

                    $('#profile-img-tag2').attr('src', e.target.result);

                    $('#profile-img-tag2').addClass('input-img');

                }else{

                    $('#profile-img-tag2').attr('src', e.target.result);

                    $('#profile-img-tag2').removeClass('input-img');

                }    

            }

            reader.readAsDataURL(input.files[0]);

        }

    }

    $("#profile-img2").change(function(){

        readURL2(this);

    });    

    

</script>







<!-- Start of salientwebsolutions Zendesk Widget script -->

<!-- <script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=15964d81-f7df-4e8d-b865-8657f0e3b571"> </script> -->

<!-- End of salientwebsolutions Zendesk Widget script -->


<!-- Start of  Zendesk Widget script -->
<script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=5165a898-2035-4d79-92d8-dae6f264b8c2"> </script>
<!-- End of  Zendesk Widget script -->


<script defer type="text/javascript">

function setButtonURL(){

//CUGICHelper.bubbleChat.toggle();

$zopim.livechat.window.toggle();

//LC_API.open_chat_window();

// Tawk_API.toggle();

//tidioChatApi.open();

//Comm100API.do('livechat.button.click');

}

</script>



<script >

   $(".open_modal").click(function(){

    $(".pack_select").find("option:selected").attr("selected", false);

    var pack_id = $(this).data("pack_id");

    console.log(pack_id);

    $(".pack_select").find("option[value='" + pack_id + "']").attr("selected", true);

    // $(".popupform").modal("show")

})



$("#package_submit").click(function(){

    $("#package_form").submit();

});

</script>







<script>

$zopim(function() {

   $zopim.livechat.hideAll();

});

</script>



<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/636d4e61daff0e1306d6ca3d/1ghhfkbm8';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->





</body>





</html>