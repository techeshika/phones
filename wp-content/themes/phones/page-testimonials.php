<?php
get_header();

$testimonials = get_posts(array(
  'post_type'      => 'testimonial',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'suppress_filters' => false,
));
?>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1><?php echo get_the_title(); ?></h1>
        <span><?php echo get_field('subtitle'); ?></span>
      </div>
    </div>
  </div>
</div>

<div class="testimonials" style="margin: 0">
  <div class="container">
    <div class="row">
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
<?php
get_footer();
