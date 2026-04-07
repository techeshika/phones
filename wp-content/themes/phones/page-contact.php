<?php
get_header();
$social_loc_contacts = get_fields(SOCIAL_MEDIA_AND_CONTACTS);
?>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>Contact Us</h1>
        <span>feel free to send us a message now!</span>
      </div>
    </div>
  </div>
</div>

<div class="contact-information">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="contact-item">
          <i class="fa fa-phone"></i>
          <h4>Phone</h4>
          <p>Vivamus ut tellus mi. Nulla nec cursus elit, id vulputate nec cursus augue.</p>
          <a href="tel:<?php echo $social_loc_contacts['contact']; ?>"><?php echo $social_loc_contacts['contact']; ?></a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-item">
          <i class="fa fa-envelope"></i>
          <h4>Email</h4>
          <p>Vivamus ut tellus mi. Nulla nec cursus elit, id vulputate nec cursus augue.</p>
          <a href="mailto:<?php echo $social_loc_contacts['email']; ?>"><?php echo $social_loc_contacts['email']; ?></a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-item">
          <i class="fa fa-map-marker"></i>
          <h4>Location</h4>
          <p><?php echo $social_loc_contacts['location']; ?><br></p>
          <a href="<?php echo $social_loc_contacts['location_map']; ?>">View on Google Maps</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="callback-form contact-us fun-facts">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Send us a <em>message</em></h2>
          <span>Suspendisse a ante in neque iaculis lacinia</span>
        </div>
      </div>
      <div class="cs-contact-form">
        <div class="col-md-12">
          <div class="contact-form">
            <?php echo do_shortcode('[contact-form-7 id="57f91b8" title="contact form new"]'); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="map">
  <!-- How to change your own map point
	1. Go to Google Maps
	2. Click on your location point
	3. Click "Share" and choose "Embed map" tab
	4. Copy only URL and paste it within the src="" field below
-->
  <iframe src="<?php echo $social_loc_contacts['loc_map'] ?>" width="100%" height="500px" frameborder="0" style="border:0" allowfullscreen></iframe>

</div>
<?php
get_footer();
