<?php include 'include/header.php'; ?>







    <section class="inner-banner" style="background-color:#17335b; background-image:url(assets/images/contact-banner.jpg)">

	<div class="container">

	<div class="row">

	<div class="col-md-12 banner-left banner-left123">

	 <h1>Get In Touch With Us  <span>24/7! </span></h1>

	 

	 <p class="banner_shoulder">We love taking on exciting new projects for aspiring  businesses and growth-oriented clients. Get in touch<br>  with us today for a free strategic consultation!</p>

    

     <a name="299" data-fancybox=""  data-src="#popupformWebsite" href="javascript:;" class="various banner-btn yb-btn open_modal">Lets Get Started  </a>

	 </div> 

	</div>

	</div>

	</section>

	

	

<section class="cp-logo">

	<div class="container">

	    <div class="row">

    	<div class="col-md-12">

	    <img src="assets/images/cplogo.png" alt="">

	    </div>

    	</div>

	</div>

</section>





	<section class="contact-form">

		<div class="container">

		<div class="row">

		

   		<div class="col-md-5 contact-right"> 

		

		<h2>Fill out this form to schedule <br> <span>Free</span> Consultation.</h2>

	    <p>Tell us your business goals and we’ll see how we can create something amazing together. Get in touch with us today to get started on your project!</p>

	 

	 

			<div class="contact-form"> 

                <form action="sendmail.php" method="post" class="banner-form-val" id="contactform">
                   <!-- Honeypot field - bots fill this, humans don't see it -->
                   <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">

                   <?php

                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                ?>

                <div class="cf-fieds">

					 <ul>

					 <li><i class="fa fa-user"></i>

                     <input type="text" class="required placeholder2" required="" placeholder="Full Name *" name="Name" aria-required="true">

                      <input type="hidden"  name="form-name" value="Contact Us Form Query">

					 </li>

					 <li><i class="fa fa-envelope"></i>

					<input type="email" class="required email placeholder2" required="" placeholder="Email Address *" name="Email" aria-required="true">

					 </li>

					

					<li>

						<i class="fa fa-phone"></i>

					    <input type="text" class="required number placeholder2" minlength="10" required="" placeholder="Phone No. *" name="Number" aria-required="true">

					</li>

			            <li>

					<i class="fa fa-comment"></i>

					<textarea name="Message" class="required placeholder2" required="" placeholder="To help us understand better, enter a brief description about your project."></textarea>

    				</li>  
			    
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

					

                    <li class="sbmit-btn">					

				    <input type="submit" value="Submit"> 

				     <input class="" type="hidden" name="ctry" value="" />

          <input type="hidden" name="pc" value="">



<input type="hidden" name="cip" value="">

<input type="hidden" name="hiddencapcha" value="">

<input type="hidden" id="location" name="locationURL" value="contact-us.php" />

<script type="text/javascript">document.getElementById('location').value = window.location.href;</script>



			    </li>

                </ul>

                    </div>

                </form>

                </div>



		</div>



		<div class="col-md-7 contact-left">

		    <div class="map">

                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d39768.40832431122!2d-0.3813927963075053!3d51.46686745505811!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48760ce403ebd4f5%3A0x66d1786e6769e363!2s28%20Farnell%20Rd%2C%20Isleworth%20TW7%206EX%2C%20UK!5e0!3m2!1sen!2s!4v1671127950427!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            </div>

 		</div>



    </div>

		</div>

	</section>

  



    <section class="cont-addres">

        <div class="container">



        <div class="contact-line col-md-12">

        <div class="contact-hd">

        <h3>Additional Inquiries.</h3>

        <p>For immediate support, feel free to call us on</p>

        </div>

	    <ul>

		<li class="cgreen"><a href="mailto:info@salientwebsolutions.co.uk"><span class="clabel">Email</span> info@salientwebsolutions.co.uk</a></li>

		<li class="cloc"><a href="javascript:;"><span class="clabel">Address</span>Suite S7 Rays House North Circular Road London, NW10 7XP</a></li>

		<li class="coragne"><a href="tel:+44 7360 277541"><span class="clabel">Phone:</span> +44 7360 277541	</a></li>

		</ul>

	    </div>

            

            

        </div>

    </section>

    



        











<section class="comp-logo">

<div class="container">

<div class="row">



      <div class="col-md-6 comp-left"> 

          <h4>We have been Applauded and Recognized <br> by Prestigious Entities of the Industry.</h4>

      </div>

        

      <div class="col-md-6 comp-right"> 

          <img src="assets/images/brand_logos.jpg.jfif.jpg" alt="">

      </div>

              

</div>

</div>

</section>



<?php include 'include/footer-form.php'; ?>



<?php include 'include/footer.php'; ?>