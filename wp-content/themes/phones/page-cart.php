<?php
get_header(); 
?>
<style>
  .product-thumbnail img{
    object-fit: contain;
  }
</style>
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>Cart</h1>
        <span>Almost there! Review your cart and checkout.</span>
      </div>
    </div>
  </div>
</div>
<br>
<div class="container">
<?php echo do_shortcode('[woocommerce_cart]'); ?>
</div>
<br>

<?php
get_footer();