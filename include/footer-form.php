<section class="footer-form">
  <div class="container">
    <div class="row">
      <div class="col-md-5 contact-head">
        <h2>Are You Ready to <br>Get Your Business <br> the  <u>Perfect Direction </u></h2>
        <h4>Our Design Consultants will Share with you a Holistic Approach to Ensure Your Business Success</h4>
      </div>
      <div class="col-md-7 contact-form">
        <form action="sendmail.php" method="post" class="banner-form-val" id="contactform">
           <!-- Honeypot - spam protection -->
           <input type="text" name="website_url" style="display:none !important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off" value="">
           <?php
                   $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                ?>
          <div class="cf-fieds">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <input type="text" class="required placeholder2 form-control" required="" placeholder="Full Name" name="Name" aria-required="true">
                </div>
              
                <div class="form-group">
                  <input type="email" class="required email placeholder2 form-control" required="" placeholder="Email Address" name="Email" aria-required="true">
                </div>
                <div class="form-group">
                  <input type="text" class="required number placeholder2 form-control" minlength="10" maxlength="15" required="" placeholder="Phone Number" name="Number" aria-required="true">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <textarea name="Message" class="required placeholder2 form-control" required="" placeholder="To help us understand better, enter a brief description about your project." aria-required="true"></textarea>
                </div>
                
                <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="6LepcC8mAAAAAKwqGoPsSKErT_jk7UEapERmdlIQ"></div>
        	            <?php
        	            if(isset($_GET['recaptcha'])){
        	            ?>
        	                <div style="color:red;font-size:12px;">Recaptcha requires verification. </div>
        	           <?php
        	           }
        	           ?>
                </div>
                
                <div class="sbmit-btn">
                  <input type="submit" value="Submit ">
                 <input class="" type="hidden" name="ctry" value="" />
                  <input type="hidden" name="pc" value="">
                <input type="hidden" name="cip" value="">
                <input type="hidden" name="hiddencapcha" value="">
                <input type="hidden" id="location" name="locationURL" value="about-us.php" />
                <script type="text/javascript">document.getElementById('location').value = window.location.href;</script>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>