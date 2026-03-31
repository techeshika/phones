<?php
get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));
$args = array(
  'post_type'      => 'product',
  'posts_per_page' => 6,
  'paged' => $paged,
  'post_status'    => 'publish',
  'suppress_filters' => false,
);
$query = new WP_Query($args);
// dd($query);
$products = $query->posts;

?>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>Products</h1>
        <span>Try your new toy from us!!!</span>
      </div>
    </div>
  </div>
</div>
<div class="services">
  <div class="container">
    <div class="row">
      <?php foreach ($products as $product) {
        $fields = get_fields($product->ID); ?>
        <div class="col-md-4">
          <div class="service-item">
            <img src="<?php echo get_the_post_thumbnail_url($product->ID); ?>" alt="">
            <div class="down-content">
              <h4><?php echo $fields['model']; ?></h4>
              <div style="margin-bottom:10px;">
                <span>
                  <sup>₹</sup><del><?php echo $fields['mrp']; ?> </del> &nbsp; <sup>₹</sup><?php echo $fields['price']; ?>
                </span>
              </div>
              <p><?php echo $fields['description']; ?></p>
              <a href="<?php echo get_the_permalink($product); ?>" class="filled-button">View More</a>
              
            </div>
          </div>
          <br>
        </div>
      <?php } ?>
    </div>
    <br>
    <?php
    $total_pages = $query->max_num_pages;

    if ($total_pages > 1) {
      $current_page = max(1, get_query_var('paged'));
      $pagination_links = paginate_links(array(
        'current'   => $current_page,
        'total'     => $total_pages,
        'prev_text' => '«',
        'next_text' => '»',
        'type'      => 'array',
      )); ?>

      <nav>
        <ul class="pagination pagination-lg justify-content-center">
          <?php foreach ($pagination_links as $link) {
            if (strpos($link, 'current') !== false) { ?>
              <li class="page-item active"><?php echo str_replace('page-numbers', 'page-link', $link) ?></li>
            <?php } else { ?>
              <li class="page-item"><?php echo str_replace('page-numbers', 'page-link', $link) ?></li>
          <?php }
          } ?>
        </ul>
      </nav>
    <?php }
    ?>
  </div>
  <br>
  <br>
  <?php
  get_footer();
