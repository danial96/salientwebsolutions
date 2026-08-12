<?php 
$title = "Book a Call | Salient Web Solutions";
include 'include/header.php'; 
?>


<!-- Banner Section Begin -->

  <section class="inner-banner faq-banner blog_banner">
    <div class="container">
    	<div class="row align-items-center">
    		<div class="col-md-12">
			<div class="web_content_Sec text-center" data-aos="fade-right" data-aos-duration="1000">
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
            <h2>Book a Call</h2>
            <p>If you are interested in speaking with Salient Web Solutions about an upcoming project, there are a number of ways we can make that happen. Filling out the form would help us get the right person in touch with you, or you could give us a call.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-10 center_web_sec">
          <div class="consultancy_form">
            <form data-aos="fade-right" data-aos-duration="1000" id="contact-form-mera" method="POST" data-noinfo="true" class="CrudForm contact-form plan-form" action="js/sendmail">
              <input type="hidden" value="5" name="contactform">
              <div class="row">
                <div class="col-md-6 col-sm-6">
                  <input type="text" name="name" class="form-control" required="" placeholder="Name*">
                </div>

                <div class="col-md-6 col-sm-6">
                  <input type="email" name="email" class="form-control" required="" placeholder="Email*">
                </div>

                <div class="col-md-6 col-sm-6">
                  <input type="tel" name="phone" class="form-control" required="" placeholder="Phone*">
                </div>

                <div class="col-md-6 col-sm-6">
                  <input type='text' name="date" placeholder="Date and Time*" class="form-control" id='datetimepicker1' />
                  
                </div>

                <div class="col-md-12">
                  <textarea name="description" placeholder="Project Description" class="form-control" required=""></textarea>
                </div>


                <div class="col-md-12">
                  <div class="form_btn">
                    <input type="submit" value="Book my call">
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="consultancy_img_btm">
      <div class="consultancy_left_btm">
        <img src="images/ltd-consultancy_btm_left01.png" class="img-responsive" alt="FAQ">
      </div>

      <div class="consultancy_right_btm">
        <img src="images/ltd-consultancy_btm_right01.png" class="img-responsive" alt="FAQ">
      </div>
    </div>
  </section>


<?php include 'include/footer.php'; ?>