<?php

/**
 * Template: woocommerce/archive-product.php
 * Place at: your-theme/woocommerce/archive-product.php
 */

get_header(); // ✅ Called only ONCE
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap');

  :root {
    --ink: #0d0d0d;
    --paper: #f5f2ed;
    --accent: #c8a96e;
    --muted: #7a7570;
    --border: #e0dbd3;
    --white: #ffffff;
  }

  body {
    background: var(--paper);
    font-family: 'DM Sans', sans-serif;
  }

  .shop-hero {
    background: var(--ink);
    color: var(--white);
    padding: 56px 0 48px;
  }

  .shop-hero h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 300;
    letter-spacing: .03em;
    margin: 0 0 6px;
  }

  .shop-hero p {
    color: var(--muted);
    font-size: .9rem;
    margin: 0;
  }

  .shop-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 28px 0 20px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 36px;
  }

  .woocommerce-result-count {
    font-size: .82rem;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--muted);
    margin: 0;
  }

  .woocommerce-ordering select {
    font-family: 'DM Sans', sans-serif;
    font-size: .82rem;
    padding: 7px 32px 7px 12px;
    border: 1px solid var(--border);
    border-radius: 3px;
    background: var(--white);
    color: var(--ink);
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%237a7570' stroke-width='1.5' fill='none'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    cursor: pointer;
  }

  .woocommerce-ordering select:focus {
    outline: none;
    border-color: var(--accent);
  }

  .shop-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 28px;
    padding-bottom: 64px;
  }

  .product-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 5px;
    overflow: hidden;
    transition: box-shadow .25s, transform .25s;
    position: relative;
  }

  .product-card:hover {
    box-shadow: 0 12px 36px rgba(0, 0, 0, .09);
    transform: translateY(-3px);
  }

  .product-card a {
    text-decoration: none;
    color: inherit;
    display: block;
  }

  .product-card .card-img {
    position: relative;
    overflow: hidden;
    aspect-ratio: 1 / 1;
    background: var(--paper);
  }

  .product-card .card-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform .4s ease;
    display: block;
  }

  .product-card:hover .card-img img {
    transform: scale(1.04);
  }

  .product-card .badge-sale {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--ink);
    color: var(--white);
    font-size: .68rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 2px;
  }

  .product-card .card-body {
    padding: 16px 18px 20px;
  }

  .product-card .card-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 6px;
    line-height: 1.3;
    color: var(--ink);
  }

  .product-card .card-price {
    display: flex;
    align-items: baseline;
    gap: 8px;
  }

  .product-card .price-now {
    font-size: .95rem;
    font-weight: 500;
    color: var(--ink);
  }

  .product-card .price-was {
    font-size: .82rem;
    color: var(--muted);
    text-decoration: line-through;
  }

  .product-card .btn-card-lp {
    display: block;
    margin: 1px 18px 6px;
    padding: 10px;
    text-align: center;
    background: var(--ink);
    color: var(--white);
    font-size: .76rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    border-radius: 3px;
    transition: background .2s;
    text-decoration: none;
  }

  .product-card .btn-card {
    display: block;
    margin: 6px 18px 18px;
    padding: 10px;
    text-align: center;
    background: var(--ink);
    color: var(--white);
    font-size: .76rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    border-radius: 3px;
    transition: background .2s;
    text-decoration: none;
  }

  .product-card .btn-card:hover {
    background: #2a2a2a;
  }

  .shop-pagination {
    display: flex;
    justify-content: center;
    gap: 6px;
    padding: 16px 0 60px;
  }

  .shop-pagination .page-numbers {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid var(--border);
    border-radius: 3px;
    font-size: .85rem;
    color: var(--ink);
    text-decoration: none;
    transition: background .15s, border-color .15s;
  }

  .shop-pagination .page-numbers:hover,
  .shop-pagination .page-numbers.current {
    background: var(--ink);
    color: var(--white);
    border-color: var(--ink);
  }

  .shop-pagination .page-numbers.dots {
    border-color: transparent;
    background: none;
  }

  .shop-empty {
    padding: 80px 0;
    text-align: center;
    color: var(--muted);
  }

  .shop-empty p {
    font-size: 1rem;
  }

  .shop-empty a {
    display: inline-block;
    margin-top: 16px;
    padding: 10px 24px;
    background: var(--ink);
    color: var(--white);
    border-radius: 3px;
    text-decoration: none;
    font-size: .82rem;
    letter-spacing: .08em;
    text-transform: uppercase;
  }
</style>

<!-- Hero -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1> <?php
              if (is_shop()) {
                echo 'Shop';
              } elseif (is_product_category()) {
                single_cat_title();
              } elseif (is_product_tag()) {
                single_tag_title();
              } else {
                the_archive_title();
              }
              ?></h1>
        <span><?php
              $desc = get_the_archive_description();
              if ($desc) echo wp_kses_post($desc);
              ?></span>
      </div>
    </div>
  </div>
</div>

<div class="container">

  <div class="shop-toolbar">
    <?php woocommerce_result_count(); ?>
    <?php woocommerce_catalog_ordering(); ?>
  </div>

  <?php if (have_posts()) : ?>

    <div class="shop-grid">
      <?php while (have_posts()) : the_post(); ?>
        <?php wc_get_template_part('content', 'product'); ?>
      <?php endwhile; ?>
    </div>

    <div class="shop-pagination">
      <?php
      global $wp_query; // ✅ Must declare global before using $wp_query
      echo paginate_links([
        'base'    => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        'format'  => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total'   => $wp_query->max_num_pages,
        'type'    => 'plain',
      ]);
      ?>
    </div>

  <?php else : ?>

    <div class="shop-empty">
      <p>No products found.</p>
      <a href="<?php echo esc_url(home_url('/')); ?>">Back to Home</a>
    </div>

  <?php endif; ?>

</div>

<?php get_footer(); ?>