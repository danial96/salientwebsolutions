<?php include 'include/header.php'; ?>

<style>
header {background: url(assets/images/bnr/main-banner-bg.jpg);background-size: cover;}
.abut{text-align: center;padding: 16em 0 60px;position: relative;clear: both;}
.abut h6{color:#e67a3f;font-size:21px;display:block;width:100%;padding:0;text-transform:capitalize;}
.abut h3{color:#0c1517;font-size:55px;display:block;width:100%;font-weight:bold;padding:6px 30px 0;text-transform:capitalize;line-height:1;}
.abut p{color:#5a5c5d;padding:15px 120px 0;text-align:center;width:100%;}    
</style>

<div class="abut maininnerpage">
  <div class="container">
    <div class="row">
      <h6>Thank You!</h6>
      <h3>We've Noted That Down</h3>
      <p class="wow fadeInDown">Thankyou for the information that you just submitted to us!
We've noted it down and will get back to you soon.</p>
    </div>
  </div>
</div>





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

<section class="footer-form">
  <div class="container">
    <div class="row">
      <div class="col-md-5 contact-head">
        <h2>Are You Ready to <br>Get Your Business <br> the  <u>Perfect Direction </u></h2>
        <h4>Our Design Consultants will Share with you a Holistic Approach to Ensure Your Business Success</h4>
      </div>
      <div class="col-md-7 contact-form">
        <form action="https://www.salientwebsolutions.co.uk/webpages/bannerFormController.php" method="POST" class="banner-form-val" id="contactform">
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
                <div class="sbmit-btn">
                  <input type="submit" value="Submit ">
                 <input class="" type="hidden" name="ctry" value="" />
                  <input type="hidden" name="pc" value="">
                <input type="hidden" name="cip" value="">
                <input type="hidden" name="hiddencapcha" value="">
                <input type="hidden" id="location" name="locationURL" value="http://www.salientwebsolutions.co.uk/thankyou" />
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


<?php include 'include/footer.php'; ?>
