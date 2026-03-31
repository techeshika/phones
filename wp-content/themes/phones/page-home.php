<?php
get_header();

$banners = get_posts(array(
  'post_type'      => 'banner',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'suppress_filters' => false,
));
$testimonials = get_posts(array(
  'post_type'      => 'testimonial',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'suppress_filters' => false,
));
?>

<!-- Page Content -->
<!-- Banner Starts Here -->
<div class="main-banner header-text" id="top">
  <div class="Modern-Slider">
    <!-- Item -->
    <?php foreach ($banners as $banner) {
      $fields = get_fields($banner->ID); ?>
      <div class="item item-1">
        <div class="img-fill" style="background-image: url(<?php echo get_the_post_thumbnail_url($banner->ID); ?>);">
          <div class="text-content">
            <h6><?php echo $banner->heading; ?></h6>
            <h4><?php echo $banner->details; ?></h4>
            <p><?php echo $banner->description; ?></p>
            <a href="<?php echo $banner->button['url']; ?>" class="filled-button"><?php echo $banner->button['title']; ?></a>
          </div>
        </div>
      </div>
    <?php } ?>
    <!-- // Item -->
  </div>
</div>
<!-- Banner Ends Here -->
<div class="request-form">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <h4><?php echo get_field('heading'); ?></h4>
        <span><?php echo get_field('description'); ?></span>
      </div>
      <div class="col-md-4">
        <a href="<?php echo get_field('button')['url']; ?>" class="border-button"><?php echo get_field('button')['title']; ?></a>
      </div>
    </div>
  </div>
</div>

<div id="featured_products" class="services">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Featured <em>Products</em></h2>
          <span>Aliquam id urna imperdiet libero mollis hendrerit</span>
        </div>
      </div>
      <?php
      $featured_products = get_field('featured_products');
      foreach ($featured_products as $featured_product) {
        $fp_img = get_the_post_thumbnail_url($featured_product);
        $fp_model = get_field('model', $featured_product);
        $fp_mrp = get_field('mrp', $featured_product);
        $fp_price = get_field('price', $featured_product);
        $fp_description = get_field('description', $featured_product);
        $button = get_field('button', $featured_product);
      ?>
        <div class="col-md-4">
          <div class="service-item">
            <img src="<?php echo $fp_img; ?>" alt="">
            <div class="down-content">
              <h4><?php echo $fp_model; ?></h4>
              <div style="margin-bottom:10px;">
                <span><sup>₹</sup><del><?php echo $fp_mrp; ?></del> <sup>₹</sup><?php echo $fp_price; ?></span>
              </div>
              <p><?php echo $fp_description; ?></p>
              <a href="<?php echo $button['url']; ?>" class="filled-button"><?php echo $button['title']; ?></a>
            </div>
          </div>
          <br>
        </div>
      <?php } ?>

      <div class="fun-facts">
        <div class="container">
          <div class="more-info-content">
            <div class="row">
              <div class="col-md-6">
                <div class="left-image">
                  <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/about-1-570x350.jpg" class="img-fluid" alt="">
                </div>
              </div>
              <div class="col-md-6 align-self-center">
                <div class="right-content">
                  <span>Who we are</span>
                  <h2>Get to know about <em>our company</em></h2>
                  <p>Curabitur pulvinar sem a leo tempus facilisis. Sed non sagittis neque. Nulla conse quat tellus nibh, id
                    molestie felis sagittis ut. Nam ullamcorper tempus ipsum in cursus</p>
                  <a href="about" class="filled-button">Read More</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="more-info">
        <div class="container">
          <div class="section-heading">
            <h2>Read our <em>Blog</em></h2>
            <span>Aliquam id urna imperdiet libero mollis hendrerit</span>
          </div>

          <div class="row" id="tabs">
            <div class="col-md-4">
              <ul>
                <li><a href='#tabs-1'>Lorem ipsum dolor sit amet, consectetur adipisicing <br> <small>John Doe &nbsp;|&nbsp;
                      27.07.2020 10:10</small></a></li>
                <li><a href='#tabs-2'>Mauris lobortis quam id dictum dignissim <br> <small>John Doe &nbsp;|&nbsp; 27.07.2020
                      10:10</small></a></li>
                <li><a href='#tabs-3'>Class aptent taciti sociosqu ad litora torquent per <br> <small>John Doe &nbsp;|&nbsp;
                      27.07.2020 10:10</small></a></li>
              </ul>

              <br>

              <div class="text-center">
                <a href="blog" class="filled-button">Read More</a>
              </div>

              <br>
            </div>

            <div class="col-md-8">
              <section class='tabs-content'>
                <article id='tabs-1'>
                  <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/blog-image-1-940x460.jpg" alt="">
                  <h4><a href="blog-details.html">Lorem ipsum dolor sit amet, consectetur adipisicing.</a></h4>
                  <p>Sed ut dolor in augue cursus ultrices. Vivamus mauris turpis, auctor vel facilisis in, tincidunt vel
                    diam. Sed vitae scelerisque orci. Nunc non magna orci. Aliquam commodo mauris ante, quis posuere nibh
                    vestibulum sit amet.</p>
                </article>
                <article id='tabs-2'>
                  <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/blog-image-2-940x460.jpg" alt="">
                  <h4><a href="blog-details.html">Mauris lobortis quam id dictum dignissim</a></h4>
                  <p>Sed ut dolor in augue cursus ultrices. Vivamus mauris turpis, auctor vel facilisis in, tincidunt vel
                    diam. Sed vitae scelerisque orci. Nunc non magna orci. Aliquam commodo mauris ante, quis posuere nibh
                    vestibulum sit amet</p>
                </article>
                <article id='tabs-3'>
                  <img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/blog-image-3-940x460.jpg" alt="">
                  <h4><a href="blog-details.html">Class aptent taciti sociosqu ad litora torquent per</a></h4>
                  <p>Mauris lobortis quam id dictum dignissim. Donec pellentesque erat dolor, cursus dapibus turpis hendrerit
                    quis. Suspendisse at suscipit arcu. Nulla sed erat lectus. Nulla facilisi. In sit amet neque sapien. Donec
                    scelerisque mi at gravida efficitur. Nunc lacinia a est eu malesuada. Curabitur eleifend elit sapien, sed
                    pulvinar orci luctus eget.
                  </p>
                </article>
              </section>
            </div>
          </div>


        </div>
      </div>

      <div class="testimonials">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="section-heading">
                <h2>What they say <em>about us</em></h2>
                <span>Testimonials from our greatest clients</span>
              </div>
            </div>
            <div class="col-md-12">

              <div class="owl-testimonials owl-carousel">
                <?php foreach ($testimonials as $testimonial) {
                  $profile = get_field('subtitle', $testimonial); ?>
                  <div class="testimonial-item">
                    <div class="inner-content">
                      <h4><?php echo $testimonial->post_title; ?></h4>
                      <span><?php echo $profile; ?></span>
                      <p><?php echo strip_tags($testimonial->post_content); ?></p>
                    </div>
                    <img src="http://placehold.it/60x60" alt="">
                  </div>
                <?php } ?>
              </div>

            </div>
          </div>
        </div>
      </div>

      <div class="callback-form">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="section-heading">
                <h2>Request a <em>call back</em></h2>
                <span>Etiam suscipit ante a odio consequat</span>
              </div>
            </div>
            <div class="col-md-12">
              <div class="contact-form">
                <form id="contact" action="" method="post">
                  <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12">
                      <fieldset>
                        <input name="name" type="text" class="form-control" id="name" placeholder="Full Name" required="">
                      </fieldset>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                      <fieldset>
                        <input name="email" type="text" class="form-control" id="email" pattern="[^ @]*@[^ @]*"
                          placeholder="E-Mail Address" required="">
                      </fieldset>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12">
                      <fieldset>
                        <input name="subject" type="text" class="form-control" id="subject" placeholder="Subject" required="">
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <textarea name="message" rows="6" class="form-control" id="message" placeholder="Your Message"
                          required=""></textarea>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <button type="submit" id="form-submit" class="border-button">Send Message</button>
                      </fieldset>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <br>
          <br>
          <br>
          <br>
        </div>
      </div>

      <?php
      get_footer();
