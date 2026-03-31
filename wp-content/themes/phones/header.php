<!DOCTYPE html>
<html lang="en">

<head>
  <?php
  wp_head();

  $menu_name = 'Menu 1';
  $menu = wp_get_nav_menu_object($menu_name);
  $menu_items = wp_get_nav_menu_items($menu->term_id);
  $menu_items = build_menu_tree($menu_items);

  ?>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>PhoneWala Store</title>
</head>

<body>

  <!-- ***** Preloader Start ***** -->
  <!-- <div id="preloader">
    <div class="jumper">
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div> -->
  <!-- ***** Preloader End ***** -->

  <!-- Header -->
  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-md-8 col-xs-12">
          <ul class="left-info">
            <li><a href="#"><i class="fa fa-envelope"></i>contact@company.com</a></li>
            <li><a href="#"><i class="fa fa-phone"></i>123-456-7890</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <ul class="right-icons">
            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <header class="">
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand" href="index.html">
          <h2>PhoneWala<em> Store</em></h2>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <?php
        // dd($menu_items);
        ?>
        <div class="collapse navbar-collapse" id="navbarResponsive">
          <ul class="navbar-nav ml-auto">
            <?php
            foreach ($menu_items as $menu_item) { ?>
              <li class="nav-item <?php echo ($menu_item['has_child'] == true) ? 'dropdown' : '';
              if(get_permalink()==$menu_item['link']){echo 'active'; } ?>">
                <?php
                if ($menu_item['has_child']) { ?>
                  <a class="dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><?php echo $menu_item['title']; ?></a>
                <?php
                } else { ?>
                  <a class="nav-link" href="<?php echo $menu_item['link']; ?>"><?php echo $menu_item['title']; ?></a>
                <?php
                }
                ?>
                <?php if ($menu_item['has_child'] == true) { ?>
                  <div class="dropdown-menu">
                    <?php foreach ($menu_item['children'] as $item) { ?>
                      <a class="dropdown-item" href="<?php echo $item['link']; ?>"><?php echo $item['title']; ?></a>
                    <?php } ?>
                  </div>
                <?php } ?>
              </li>
            <?php
            }
            ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>