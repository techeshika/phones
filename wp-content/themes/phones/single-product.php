<?php
get_header();
global $post;
$id = $post->ID;
?>

<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1><small><del><sup>₹</sup><?php echo $post->mrp; ?></del></small> &nbsp; <sup>₹</sup><?php echo $post->price; ?></h1>
        <span><?php echo $post->model; ?></span>
      </div>
    </div>
  </div>
</div>

<div class="services">
  <div class="container">
    <div class="row">

      <div class="col-md-7">
        <div>
          <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="" class="img-fluid wc-image">
        </div>
        <br>
        <div class="row">
          <div class="col-sm-4 col-6">
            <div>
              <img src="<?php echo get_field('img1'); ?>" alt="" class="img-fluid">
            </div>
            <br>
          </div>
          <div class="col-sm-4 col-6">
            <div>
              <img src="<?php echo get_field('img2'); ?>" alt="" class="img-fluid">
            </div>
            <br>
          </div>
          <div class="col-sm-4 col-6">
            <div>
              <img src="<?php echo get_field('img3'); ?>" alt="" class="img-fluid">
            </div>
            <br>
          </div>
        </div>
        <br>
      </div>

      <div class="col-md-5">
        <div class="sidebar-item recent-posts">
          <div class="sidebar-heading">
            <h4>Info</h4>
          </div>

          <div class="content">
            <p><?php echo nl2br(get_field('info')); ?></p>
          </div>
        </div>

        <br>
        <br>

        <h4>Add to Cart</h4>

        <br>

        <form action="" method="post">
          <div class="row">
            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="">Extra 1</label>
                <select class="form-control">
                  <option value="0">Extra A</option>
                  <option value="0">Extra B</option>
                  <option value="0">Extra C</option>
                  <option value="0">Extra D</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="">Quantity</label>
                <input type="text" value="1" required="" class="form-control">
              </div>
            </div>
            <div class="col-lg-12">
              <div class="form-group">
                <a href="#" class="filled-button">Add to Cart</a>
              </div>
            </div>
          </div>
        </form>

        <br>
      </div>
    </div>

    <br>

    <h4>Description</h4>
    <br>
    <p><?php echo nl2br(get_field('full_description')); ?></p>
    <br>
    <br>
    <br>
  </div>
</div>

<?php
get_footer();
