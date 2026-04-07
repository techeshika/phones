<?php
get_header();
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
    <div class="more-info-content">
      <div class="right-content">
        <?php
        the_content();
        ?>
        <br>
        <br>
        <br>
        <br>
      </div>
    </div>
  </div>
</div>
<?php
get_footer();
