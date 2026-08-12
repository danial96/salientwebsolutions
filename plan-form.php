<?php 
$title = "Plan Form | Salient Web Solutions";
include 'include/header.php'; 
?>


<!-- Banner Section Begin -->

  <section class="inner-banner plan_forn_banner potfolio-banner">
    <div class="container">
    	<div class="row align-items-center">
    		<div class="col-md-6">
    			<div class="web_content_Sec text-left" data-aos="fade-right" data-aos-duration="1000">
            <h2 class="text-white">Plan Form</h2>
            <p  class="text-white font-weight-lighter">We help clients to simplify their digital branding goals by sharing their requirements in the plan form.</p>
          </div>
    		</div>
    	</div>
    </div>
  </section>

<!-- Banner Section End -->



<section class="get_consultancy_sec pd-70">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="web_content_Sec" data-aos="fade-down" data-aos-duration="1000">
            <h2>Your Information</h2>
            <!--<p>We help clients to simplify their digital branding goals by sharing their requirements in the plan form.</p>-->
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-10 center_web_sec">
          <div class="consultancy_form">
            <form id="contact-form-mera" method="POST" data-noinfo="true" class="CrudForm contact-form plan-form" action="js/sendmail">
		          <input type="hidden" value="1" name="contactform">
		          <input name="website_design" placeholder="" type="hidden" value="Plan Form">
		          <div class="row">
		            <div class="col-md-4 col-sm-6">
		              <div class="form-group">
		                <input class="form-control" name="name" placeholder="Full Name" required="" type="text">
		              </div>
		            </div>
		            <div class="col-md-4 col-sm-6">
		              <div class="form-group">
		                <input class="form-control" name="email" placeholder="Email" required="" type="email">
		              </div>
		            </div>
		            <div class="col-md-4 col-sm-6">
		              <div class="form-group">
		                <input class="form-control" name="phone" placeholder="Phone Number" required="" type="text">
		              </div>
		            </div>
		            <div class="col-md-6  col-sm-6">
		              <div class="form-group">
		               <input class="form-control" name="packages_name" placeholder="" type="text" value="<?=$_POST['starter']?>" readonly>
		              </div>
		            </div>
		            <div class="col-md-6  col-sm-6">
		              <div class="form-group">
		                <input class="form-control" name="packages_price" placeholder="" type="text" value="<?=$_POST['price']?>" readonly>
		              </div>
		            </div>
		            <div class="col-md-12 ">
		              <div class="form-group">
		                <p>Please tell us briefly about your business or the services you provide</p>
		                <textarea class="form-control" name="business_description" placeholder="Business Description*" required="" rows="8"></textarea>
		              </div>
		            </div>
		            <div class="col-md-12 ">
		              <div class="form-group">
		                <p>What kind of a design do you want to portray i.e. fun, corporate, funky etc</p>
		                <textarea class="form-control" name="design_peception" placeholder="Design Peception" required="" rows="8"></textarea>
		              </div>
		            </div>
		            <div class="col-md-12 ">
		              <div class="form-group">
		                <p>Anything additional that you want the design team to know</p>
		                <textarea class="form-control" name="additional_comments" placeholder="Additional Comments" required="" rows="8"></textarea>
		              </div>
		            </div>
		            <div class="col-md-12">
	                  <div class="form_btn">
	                    <input type="submit" value="Submit Request">
	                  </div>
	                </div>
		          </div>
		        </form>
          </div>
        </div>
      </div>
    </div>

    <div class="consultancy_img_btm" data-aos="fade-right" data-aos-duration="1000">
      <div class="consultancy_left_btm">
        <img src="images/ltd-consultancy_btm_left01.png" class="img-responsive" alt="FAQ">
      </div>

      <div class="consultancy_right_btm" data-aos="zoom-in" data-aos-duration="1000">
        <img src="images/ltd-consultancy_btm_right01.png" class="img-responsive" alt="FAQ">
      </div>
    </div>
  </section>



<?php include 'include/footer.php'; ?>