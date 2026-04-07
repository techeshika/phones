<?php
$menu_name = 'Footer Menu';
$menu = wp_get_nav_menu_object($menu_name);
$menu_items = wp_get_nav_menu_items($menu->term_id);
$menu_items = build_menu_tree($menu_items);
?>
<!-- Footer Starts Here -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-3 footer-item">
        <h4><?php echo get_the_title(PHONEWALA_STORE); ?></h4>
        <p><?php echo get_the_content('', '', PHONEWALA_STORE); ?></p>
        <ul class="social-icons">
          <li><a rel="nofollow" href="<?php echo get_field('social_media', SOCIAL_MEDIA_AND_CONTACTS)['facebook']; ?>"
              target="_blank"><i class="fa fa-facebook"></i></a></li>
          <li><a href="<?php echo get_field('social_media', SOCIAL_MEDIA_AND_CONTACTS)['twitter']; ?>"
              target="_blank"><i class="fa fa-twitter"></i></a></li>
          <li><a href="<?php echo get_field('social_media', SOCIAL_MEDIA_AND_CONTACTS)['linkedin']; ?>"
              target="_blank"><i class="fa fa-linkedin"></i></a></li>
        </ul>
      </div>
      <div class="col-md-3 footer-item">
        <h4>Useful Links</h4>
        <ul class="menu-list">
          <li><a href="#">Vivamus ut tellus mi</a></li>
          <li><a href="#">Nulla nec cursus elit</a></li>
          <li><a href="#">Vulputate sed nec</a></li>
          <li><a href="#">Cursus augue hasellus</a></li>
          <li><a href="#">Lacinia ac sapien</a></li>
        </ul>
      </div>
      <div class="col-md-3 footer-item">
        <h4>Additional Pages</h4>
        <ul class="menu-list">
          <?php foreach ($menu_items as $menu_item) { ?>
            <li><a href="<?php echo $menu_item['link']; ?>"><?php echo $menu_item['title']; ?></a></li>
          <?php } ?>
        </ul>
      </div>
      <div class="col-md-3 footer-item last-item">
        <h4>Send us a message</h4>
        <div class="foot-contact-form">
          <div class="col-md-12">
            <div class="contact-form">
              <?php echo do_shortcode('[contact-form-7 id="23a33af" title="Contact form footer"]'); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<div class="sub-footer">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <p>
          Copyright © 2020 Company Name
          - Template by: <a href="https://www.phpjabbers.com/">PHPJabbers.com</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php
wp_footer();
?>

<script language="text/Javascript">
  cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
  function clearField(t) { //declaring the array outside of the
    if (!cleared[t.id]) { // function makes it static and global
      cleared[t.id] = 1; // you could use true and false, but that's more typing
      t.value = ''; // with more chance of typos
      t.style.color = '#fff';
    }
  }
</script>
</body>

</html>