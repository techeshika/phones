<?php
function add_featured_image(){
  add_theme_support('post-thumbnails');
}
add_action('init','add_featured_image');

function custom_theme_menus(){
  register_nav_menus(array(
    'primary' => __('Primary Menu','custom_theme')
  ));
}
add_action('after_setup_theme', 'custom_theme_menus');

function dd($data)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
}

function phones_assets()
{
  wp_enqueue_style(
    'font',
    'https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap',
    array(),
    1.0,
    'all'
  );
  wp_enqueue_style(
    'flex-slider-css',
    get_stylesheet_directory_uri() . '/assets/css/flex-slider.css',
    array(),
    1.0,
    'all'
  );
  wp_enqueue_style(
    'fontawesome-css',
    get_stylesheet_directory_uri().'/assets/css/fontawesome.css',
    array(),
    1.0,
    'all'
  );
  wp_enqueue_style(
    'owl-css',
    get_stylesheet_directory_uri() . '/assets/css/owl.css',
    array(),
    1.0,
    'all'
  );
  wp_enqueue_style(
    'bootstrap-min-css',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/css/bootstrap.min.css',
    array(),
    1.0,
    'all'
  );
  wp_enqueue_style(
    'bootstra-css',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/css/bootstrap.css',
    array(),
    1.0,
    'all'
  );

  wp_enqueue_script(
    'custom-js',
    get_stylesheet_directory_uri() . '/assets/js/custom.js',
    array('jquery-min-js'),
    1.0,
    true
  );
  wp_enqueue_script(
    'owl-js',
    get_stylesheet_directory_uri() . '/assets/js/owl.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'slick-js',
    get_stylesheet_directory_uri() . '/assets/js/slick.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'accordions-js',
    get_stylesheet_directory_uri() . '/assets/js/accordions.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'jquery-min-js',
    get_stylesheet_directory_uri() . '/vendor/jquery/jquery.min.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'jquery-js',
    get_stylesheet_directory_uri() . '/vendor/jquery/jquery.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'jquery-slim-js',
    get_stylesheet_directory_uri() . '/vendor/jquery/jquery.slim.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'jquery-slim-min-js',
    get_stylesheet_directory_uri() . '/vendor/jquery/jquery.min.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'bootstrap-bundle-min-js',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/js/bootstrap.bundle.min.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'bootstrap-bundle-js',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/js/bootstrap.bundle.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'bootstrap-js',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/js/bootstrap.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_script(
    'bootstrap-min-js',
    get_stylesheet_directory_uri() . '/vendor/bootstrap/js/bootstrap.min.js',
    array(),
    1.0,
    true
  );
  wp_enqueue_style(
    'style-css',
    get_stylesheet_directory_uri() . '/assets/css/style.css',
    array(),
    1.1,
    'all'
  );
}
add_action('wp_enqueue_scripts', 'phones_assets');


function build_menu_tree($menu_items) {
    $items_by_id = [];
    $menu_tree = [];

    // Step 1: Prepare all items
    foreach ($menu_items as $item) {
        $items_by_id[$item->ID] = [
            'id'        => $item->ID,
            'link'      => $item->url,
            'classes'   => $item->classes,
            'title'     => $item->title,
            'has_child' => false,
            'children'  => []
        ];
    }

    // Step 2: Assign children
    foreach ($menu_items as $item) {
        if ($item->menu_item_parent != 0) {
            $parent_id = $item->menu_item_parent;

            if (isset($items_by_id[$parent_id])) {
                $items_by_id[$parent_id]['children'][] = &$items_by_id[$item->ID];
                $items_by_id[$parent_id]['has_child'] = true;
            }
        } else {
            $menu_tree[] = &$items_by_id[$item->ID];
        }
    }

    return $menu_tree;
}