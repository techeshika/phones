<?php
get_header();
?>
<style>
  .display_comments {
    margin-top: 30px;
  }

  .display_comments h3 {
    margin-bottom: 20px;
    font-weight: 600;
  }

  /* Grid Layout */
  .display_comments {
    display: grid;
    /* grid-template-columns: repeat(3, 1fr); */
    gap: 20px;
    margin-bottom: 30px;
  }

  /* Comment Box */
  .comment-box {
    background: #ffffff;
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    padding: 15px 20px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    transition: 0.3s ease;
    height: 100%;
  }

  .comment-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
  }

  /* Header */
  .comment-header {
    margin-bottom: 10px;
  }

  .comment-author {
    font-size: 16px;
    color: #333;
  }

  /* Body */
  .comment-body {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
  }

  .comments-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
</style>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1><?php echo get_field('subtitle'); ?></h1>
        <span><i class="fa fa-user"></i> <?php echo get_field('author'); ?> &nbsp;|&nbsp; <i class="fa fa-calendar"></i> <?php echo get_the_date('d.m.Y H:i', get_the_ID(), new DateTimeZone('Asia/Kolkata')); ?></span>
      </div>
    </div>
  </div>
</div>

<div class="more-info about-info">
  <div class="container">
    <div class="more-info-content">
      <div class="right-content">
        <div>
          <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="img-fluid" alt="">
        </div>
        <br>
        <?php echo get_the_content(); ?>
      </div>
    </div>
  </div>
</div>

<div class="callback-form contact-us">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Leave a <em>comment</em></h2>
          <span>We’d Love to Hear Your Thoughts!</span>
        </div>
      </div>
      <div class="col-md-12">
        <div class="contact-form">
          <?php
          $current_user = wp_get_current_user();
          $name  = is_user_logged_in() ? $current_user->display_name : '';
          $email = is_user_logged_in() ? $current_user->user_email : '';
          ?>
          <form id="contact" action="" method="post">
            <div class="row">
              <div class="col-lg-6 col-md-12 col-sm-12">
                <fieldset>
                  <input name="name" type="text" class="form-control" id="name" value="<?php echo esc_attr($name); ?>" placeholder="Full Name" required="">
                </fieldset>
              </div>
              <div class="col-lg-6 col-md-12 col-sm-12">
                <fieldset>
                  <input name="email" type="text" class="form-control" id="email" value="<?php echo esc_attr($email); ?>" pattern="[^ @]*@[^ @]*" placeholder="E-Mail Address" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <textarea name="comment" rows="6" class="form-control" id="message" placeholder="Your Message" required=""></textarea>
                </fieldset>
              </div>
              <div>
                <fieldset>
                  <input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>">
                  <input type="hidden" name="comment_parent" value="0">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="filled-button">Submit</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
$comments = get_comments([
  'post_id' => get_the_ID(),
  'posts_per_page' => -1,
  'status'  => 'approve'
]);
?>
<div class="container">
  <div class="display_comments">
    <h3>Comments from our lovely customers!</h3>

    <div class="comments-grid">
      <?php foreach ($comments as $comment) { ?>
        <div class="comment-box">
          <div class="comment-header">
            <strong class="comment-author">
              <?php echo esc_html($comment->comment_author); ?>
            </strong>
          </div>
          <div class="comment-body">
            <?php echo esc_html($comment->comment_content); ?>
          </div>
        </div>
      <?php } ?>
    </div>

  </div>
</div>
<?php
get_footer();
?>

<script>
  jQuery(document).ready(function($) {
    $('#contact').on('submit', function(e) {
      e.preventDefault();

      var formData = {
        action: 'submit_comment_ajax',
        name: $('#name').val(),
        email: $('#email').val(),
        comment: $('#message').val(),
        post_id: $('input[name="comment_post_ID"]').val()
      };

      $.ajax({
        url: '<?php echo admin_url("admin-ajax.php"); ?>',
        type: 'POST',
        data: formData,
        success: function(response) {
          if (response === "success") {
            alert("Comment added successfully!");
            location.reload();
          } else {
            alert(response);
          }
        }
      });
    });
  });
</script>