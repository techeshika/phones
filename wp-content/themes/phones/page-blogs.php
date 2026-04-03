<?php
get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));
$args = array(
  'post_type'      => 'blog',
  'posts_per_page' => 2,
  'paged' => $paged,
  'post_status'    => 'publish',
  'suppress_filters' => false,
);
$query = new WP_Query($args);
// dd($query);
$blogs = $query->posts;

$recent_blogs = get_posts(array(
  'post_type'      => 'blog',
  'posts_per_page' => 6,
  'post_status'    => 'publish',
  'suppress_filters' => false,
));
?>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1><?php echo get_the_title(); ?></h1>
        <span><?php echo get_field('subtitle'); ?></span>
      </div>
    </div>
  </div>
</div>

<div class="single-services">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <section class='tabs-content'>
          <?php foreach ($blogs as $blog) {
            $fields = get_fields($blog->ID);
          ?>
            <article id='tabs-1'>
              <img src="<?php echo get_the_post_thumbnail_url($blog->ID); ?>" alt="">
              <h4><a href="<?php echo get_the_permalink($blog); ?>"><?php echo get_the_title($blog); ?></a></h4>
              <div style="margin-bottom:10px;">
                <span><?php echo $fields['author']; ?> &nbsp;|&nbsp; <?php echo $fields['created_on']; ?> &nbsp;|&nbsp; 15 comments</span>
              </div>
              <p><?php echo $fields['short_description']; ?></p>
              <br>
              <div>
                <a href="<?php echo get_the_permalink($blog); ?>" class="filled-button">Continue Reading</a>
              </div>
            </article>
            <br>
          <?php } ?>
          <br>
        </section>

        <?php $total_pages = $query->max_num_pages;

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
        <?php } ?>
      </div>
      <br>
      <br>

      <div class="col-md-4">
        <h4 class="h4">Search</h4>

        <form id="search_form" name="gs" method="GET" action="#">
          <input type="text" name="q" class="form-control form-control-lg" placeholder="type to search..." autocomplete="on">
        </form>

        <br>
        <br>

        <h4 class="h4">Recent posts</h4>

        <ul>
          <?php foreach ($recent_blogs as $blog) { ?>
            <li>
              <h5 style="margin-bottom:10px;"><a href="<?php echo get_the_permalink($blog); ?>"><?php echo get_the_title($blog); ?></a></h5>
              <small><i class="fa fa-user"></i><?php echo $fields['author']; ?> &nbsp;|&nbsp; <i class="fa fa-calendar"></i><?php echo $fields['created_on']; ?></small>
            </li>
            <li><br></li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </div>
</div>
</div>
<br>
<br>
<?php
get_footer();
