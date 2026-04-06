<?php

/**
 * Template: woocommerce/content-product.php
 * Renders a single product card inside the shop grid.
 * Place at: your-theme/woocommerce/content-product.php
 */

defined('ABSPATH') || exit;

global $product;

// Ensure visibility
if (empty($product) || ! $product->is_visible()) return;
?>

<div class="product-card">

  <a href="<?php echo esc_url(get_permalink()); ?>">
    <div class="card-img">
      <?php if ($product->is_on_sale()) : ?>
        <span class="badge-sale">Sale</span>
      <?php endif; ?>

      <?php
      $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium_large');
      if ($thumb) :
      ?>
        <img src="<?php echo esc_url($thumb); ?>"
          alt="<?php echo esc_attr(get_the_title()); ?>"
          loading="lazy">
      <?php else : ?>
        <img src="<?php echo esc_url(wc_placeholder_img_src('medium_large')); ?>"
          alt="<?php echo esc_attr(get_the_title()); ?>"
          loading="lazy">
      <?php endif; ?>
    </div>

    <div class="card-body">
      <div class="card-title"><?php the_title(); ?></div>

      <div class="card-price">
        <?php if ($product->is_on_sale()) : ?>
          <span class="price-now">₹<?php echo esc_html($product->get_sale_price()); ?></span>
          <span class="price-was">₹<?php echo esc_html($product->get_regular_price()); ?></span>
        <?php else : ?>
          <span class="price-now">₹<?php echo esc_html($product->get_price()); ?></span>
        <?php endif; ?>
      </div>
    </div>
  </a>
  <?php
  $landing_page = get_field('landing_page', $product->get_id());
  if (!empty($landing_page)) : ?>
    <a href="<?php echo $landing_page['url']; ?>" class="btn-card-lp">
      <?php echo $landing_page['title']; ?>
    </a>
  <?php endif; ?>

  <a href="<?php echo esc_url(get_permalink()); ?>" class="btn-card">
    Order Now
  </a>

</div>