<?php
get_header();
$mainAbout =  get_field('mainabout');
$about =  get_field('about');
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

<div class="more-info about-info">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="more-info-content">
          <div class="row">
            <div class="col-md-6 align-self-center">
              <div class="right-content">
                <span><?php echo $mainAbout['subheading']; ?></span>
                <h2><?php echo $mainAbout['heading']; ?></h2>
                <p><?php echo $mainAbout['description']; ?></p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="left-image">
                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="fun-facts" style="background-image: url(<?php echo get_field('image'); ?>)">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="left-content">
          <span><?php echo $about['subheading']; ?></span>
          <h2><?php echo $about['heading']; ?></h2>
          <p><?php echo $about['description']; ?></p>
        </div>
      </div>
      <div class="col-md-6 align-self-center">
        <div class="row">
          <?php foreach ($about['stats'] as $stat) { ?>
            <div class="col-md-6">
              <div class="count-area-content">
                <div class="count-digit"><?php echo $stat['count'] ?></div>
                <div class="count-title"><?php echo $stat['title'] ?></div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
get_footer();
