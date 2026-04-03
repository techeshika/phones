<?php
add_theme_support('woocommerce');

/* ─────────────────────────────────────────────
   AJAX: Add to Cart
   ───────────────────────────────────────────── */
add_action('wp_ajax_custom_add_to_cart',        'custom_add_to_cart');
add_action('wp_ajax_nopriv_custom_add_to_cart', 'custom_add_to_cart');

add_filter('woocommerce_add_to_cart_redirect', function() {
    return wc_get_checkout_url();
});

function custom_add_to_cart()
{
  // ① Verify nonce (security)
  if (
    empty($_POST['nonce']) ||
    ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'custom_add_to_cart_nonce')
  ) {
    wp_send_json_error(['message' => 'Security check failed.']);
  }

  $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
  $quantity   = isset($_POST['quantity'])   ? absint($_POST['quantity'])   : 1;

  if (! $product_id) {
    wp_send_json_error(['message' => 'Invalid product.']);
  }

  // ② Collect ALL posted attributes dynamically (not just color/ram/storage)
  $cart_item_data = [];
  foreach ($_POST as $key => $value) {
    if (in_array($key, ['action', 'product_id', 'quantity', 'nonce'], true)) {
      continue;
    }
    $cart_item_data[sanitize_key($key)] = sanitize_text_field(wp_unslash($value));
  }

  $added = WC()->cart->add_to_cart($product_id, $quantity, 0, [], $cart_item_data);

  if ($added) {
    wp_send_json_success(['redirect' => wc_get_checkout_url()]);
  } else {
    wp_send_json_error(['message' => 'Could not add product to cart.']);
  }
}

/* ─────────────────────────────────────────────
   Display custom attributes in cart
   ───────────────────────────────────────────── */
add_filter('woocommerce_get_item_data', function ($item_data, $cart_item) {

  // Skip WooCommerce's own keys
  $skip = [
    'data',
    'data_hash',
    'key',
    'product_id',
    'variation_id',
    'variation',
    'quantity',
    'line_total',
    'line_tax',
    'line_subtotal',
    'line_subtotal_tax',
    'line_tax_data'
  ];

  foreach ($cart_item as $key => $value) {
    if (in_array($key, $skip, true) || ! is_string($value) || $value === '') {
      continue;
    }
    $item_data[] = [
      'name'  => ucfirst($key),
      'value' => esc_html($value),
    ];
  }

  return $item_data;
}, 10, 2);

/* ─────────────────────────────────────────────
   Save custom attributes to order line items
   ───────────────────────────────────────────── */
add_action('woocommerce_checkout_create_order_line_item', function ($item, $cart_item_key, $values) {

  $skip = [
    'data',
    'data_hash',
    'key',
    'product_id',
    'variation_id',
    'variation',
    'quantity',
    'line_total',
    'line_tax',
    'line_subtotal',
    'line_subtotal_tax',
    'line_tax_data'
  ];

  foreach ($values as $key => $value) {
    if (in_array($key, $skip, true) || ! is_string($value) || $value === '') {
      continue;
    }
    $item->add_meta_data(ucfirst($key), $value, true);
  }
}, 10, 2);
/* ─────────────────────────────────────────────
   Theme supports
   ───────────────────────────────────────────── */
function add_featured_image()
{
  add_theme_support('post-thumbnails');
}
add_action('init', 'add_featured_image');

function custom_theme_menus()
{
  register_nav_menus([
    'primary' => __('Primary Menu', 'custom_theme'),
  ]);
}
add_action('after_setup_theme', 'custom_theme_menus');

/* ─────────────────────────────────────────────
   Assets
   Removed: duplicate jQuery enqueues (WP ships
   its own jQuery — never enqueue it yourself).
   Fixed:   custom-js dependency is 'jquery'
            (WP's built-in handle), not a custom one.
   ───────────────────────────────────────────── */
function phones_assets()
{
  // Styles
  wp_enqueue_style('font',             'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap', [], null, 'all');
  wp_enqueue_style('flex-slider-css',  get_stylesheet_directory_uri() . '/assets/css/flex-slider.css',  [], '1.0', 'all');
  wp_enqueue_style('fontawesome-css',  get_stylesheet_directory_uri() . '/assets/css/fontawesome.css',  [], '1.0', 'all');
  wp_enqueue_style('owl-css',          get_stylesheet_directory_uri() . '/assets/css/owl.css',          [], '1.0', 'all');
  wp_enqueue_style('bootstrap-css',    get_stylesheet_directory_uri() . '/vendor/bootstrap/css/bootstrap.min.css', [], '1.0', 'all');
  wp_enqueue_style('style-css',        get_stylesheet_directory_uri() . '/assets/css/style.css',        [], '1.1', 'all');

  // Scripts — depend on WP's built-in 'jquery', NOT a custom handle
  wp_enqueue_script('owl-js',                 get_stylesheet_directory_uri() . '/assets/js/owl.js',                              ['jquery'], '1.0', true);
  wp_enqueue_script('slick-js',               get_stylesheet_directory_uri() . '/assets/js/slick.js',                            ['jquery'], '1.0', true);
  wp_enqueue_script('accordions-js',          get_stylesheet_directory_uri() . '/assets/js/accordions.js',                       ['jquery'], '1.0', true);
  wp_enqueue_script('bootstrap-bundle-js',    get_stylesheet_directory_uri() . '/vendor/bootstrap/js/bootstrap.bundle.min.js',   ['jquery'], '1.0', true);
  wp_enqueue_script('custom-js',              get_stylesheet_directory_uri() . '/assets/js/custom.js',                           ['jquery'], '1.0', true);
}
add_action('wp_enqueue_scripts', 'phones_assets');

/* ─────────────────────────────────────────────
   Menu builder helper
   ───────────────────────────────────────────── */
function build_menu_tree($menu_items)
{
  $items_by_id = [];
  $menu_tree   = [];

  foreach ($menu_items as $item) {
    $items_by_id[$item->ID] = [
      'id'        => $item->ID,
      'link'      => $item->url,
      'classes'   => $item->classes,
      'title'     => $item->title,
      'has_child' => false,
      'children'  => [],
    ];
  }

  foreach ($menu_items as $item) {
    if ($item->menu_item_parent != 0 && isset($items_by_id[$item->menu_item_parent])) {
      $items_by_id[$item->menu_item_parent]['children'][] = &$items_by_id[$item->ID];
      $items_by_id[$item->menu_item_parent]['has_child']   = true;
    } else {
      $menu_tree[] = &$items_by_id[$item->ID];
    }
  }

  return $menu_tree;
}

/* ─────────────────────────────────────────────
   Custom post type: blogs
   ───────────────────────────────────────────── */
register_post_type('blogs', [
  'supports' => ['title', 'editor', 'comments'],
]);

/* ─────────────────────────────────────────────
   AJAX: Submit comment
   ───────────────────────────────────────────── */
add_action('wp_ajax_submit_comment_ajax',        'submit_comment_ajax');
add_action('wp_ajax_nopriv_submit_comment_ajax', 'submit_comment_ajax');

function submit_comment_ajax()
{
  if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['comment'])) {
    echo 'All fields are required!';
    wp_die();
  }

  $comment_id = wp_insert_comment([
    'comment_post_ID'      => intval($_POST['post_id']),
    'comment_content'      => sanitize_textarea_field($_POST['comment']),
    'comment_author'       => sanitize_text_field($_POST['name']),
    'comment_author_email' => sanitize_email($_POST['email']),
    'user_id'              => is_user_logged_in() ? get_current_user_id() : 0,
    'comment_approved'     => 1,
  ]);

  echo $comment_id ? 'success' : 'error';
  wp_die();
}

/* ─────────────────────────────────────────────
   Debug helper (dev only)
   ───────────────────────────────────────────── */
if (defined('WP_DEBUG') && WP_DEBUG) {
  function dd($data)
  {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
  }
}
add_filter('woocommerce_product_get_price', function($price, $product) {
    return $product->get_regular_price();
}, 10, 2);

// For variable products
add_filter('woocommerce_product_variation_get_price', function($price, $product) {
    return $product->get_regular_price();
}, 10, 2);