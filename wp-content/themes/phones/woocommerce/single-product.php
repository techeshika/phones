<?php

/**
 * Template: woocommerce/single-product.php
 * Place at: your-theme/woocommerce/single-product.php
 */

get_header();

global $post;
$product    = wc_get_product(get_the_ID());
$attributes = $product->get_attributes();
$image_ids  = $product->get_gallery_image_ids();
$nonce      = wp_create_nonce('custom_add_to_cart_nonce');


$regular = $product->get_regular_price();
$sale    = $product->get_sale_price();
$on_sale = $product->is_on_sale();


?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Outfit:wght@300;400;500&display=swap');

  :root {
    --ink: #111010;
    --paper: #fafaf8;
    --surface: #ffffff;
    --accent: #b5863a;
    --soft: #f0ede8;
    --muted: #888480;
    --border: #e8e4de;
    --danger: #c0392b;
    --success: #27ae60;
  }

  *,
  *::before,
  *::after {
    box-sizing: border-box;
  }

  body {
    background: var(--paper);
    font-family: 'Outfit', sans-serif;
    color: var(--ink);
    margin: 0;
  }

  /* ── Breadcrumb ── */
  .sp-breadcrumb {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 12px 0;
    font-size: .78rem;
    letter-spacing: .05em;
    color: var(--muted);
  }

  .sp-breadcrumb a {
    color: var(--muted);
    text-decoration: none;
  }

  .sp-breadcrumb a:hover {
    color: var(--ink);
  }

  .sp-breadcrumb span {
    margin: 0 8px;
  }

  /* ── Main layout ── */
  .sp-wrap {
    padding: 52px 0 80px;
  }

  .sp-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: start;
  }

  @media (max-width: 860px) {
    .sp-layout {
      grid-template-columns: 1fr;
      gap: 36px;
    }
  }

  /* ── Gallery ── */
  .sp-gallery {
    position: sticky;
    top: 24px;
  }

  .sp-main-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    background: var(--soft);
    aspect-ratio: 1 / 1;
  }

  .sp-main-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform .5s cubic-bezier(.25, .46, .45, .94), opacity .3s;
  }

  .sp-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: var(--ink);
    color: #fff;
    font-size: .68rem;
    font-weight: 500;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 2px;
  }

  .sp-thumbs {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 8px;
    margin-top: 12px;
  }

  .sp-thumb {
    aspect-ratio: 1;
    border-radius: 5px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: border-color .2s, opacity .2s;
    background: var(--soft);
  }

  .sp-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .sp-thumb:hover {
    border-color: var(--muted);
  }

  .sp-thumb.active {
    border-color: var(--accent);
  }

  /* ── Right panel ── */
  .sp-info {}

  .sp-category {
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 10px;
  }

  .sp-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    font-weight: 500;
    line-height: 1.2;
    margin: 0 0 20px;
  }

  .sp-price-row {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 8px;
  }

  .sp-price-now {
    font-size: 1.8rem;
    font-weight: 500;
    color: var(--ink);
  }

  .sp-price-was {
    font-size: 1rem;
    color: var(--muted);
    text-decoration: line-through;
  }

  .sp-saving {
    font-size: .76rem;
    font-weight: 500;
    color: var(--success);
    background: #eaf7f0;
    padding: 3px 8px;
    border-radius: 20px;
  }

  .sp-divider {
    height: 1px;
    background: var(--border);
    margin: 24px 0;
  }

  /* ── Short description ── */
  .sp-excerpt {
    font-size: .92rem;
    line-height: 1.75;
    color: var(--muted);
    margin-bottom: 28px;
  }

  /* ── Attribute selector ── */
  .sp-attr {
    margin-bottom: 20px;
  }

  .sp-attr-label {
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .sp-attr-label strong {
    color: var(--ink);
    font-weight: 500;
  }

  /* Chip-style options (shown when ≤ 6 options) */
  .sp-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .sp-chip {
    padding: 7px 16px;
    border: 1px solid var(--border);
    border-radius: 3px;
    font-size: .82rem;
    cursor: pointer;
    background: var(--surface);
    color: var(--ink);
    transition: border-color .15s, background .15s;
    user-select: none;
  }

  .sp-chip:hover {
    border-color: var(--ink);
  }

  .sp-chip.selected {
    background: var(--ink);
    color: #fff;
    border-color: var(--ink);
  }

  /* Dropdown (shown when > 6 options) */
  .sp-select-wrap {
    position: relative;
  }

  .sp-select {
    width: 100%;
    padding: 10px 36px 10px 14px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--surface);
    font-family: 'Outfit', sans-serif;
    font-size: .88rem;
    color: var(--ink);
    appearance: none;
    cursor: pointer;
    transition: border-color .2s;
  }

  .sp-select:focus {
    outline: none;
    border-color: var(--accent);
  }

  .sp-select-wrap::after {
    content: '';
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 5px solid var(--muted);
    pointer-events: none;
  }

  /* ── Quantity ── */
  .sp-qty-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
  }

  .sp-qty-label {
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--muted);
    white-space: nowrap;
  }

  .sp-qty-ctrl {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
  }

  .sp-qty-ctrl button {
    width: 38px;
    height: 38px;
    background: none;
    border: none;
    font-size: 1.1rem;
    cursor: pointer;
    color: var(--ink);
    transition: background .15s;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .sp-qty-ctrl button:hover {
    background: var(--soft);
  }

  .sp-qty-ctrl input {
    width: 48px;
    text-align: center;
    border: none;
    border-left: 1px solid var(--border);
    border-right: 1px solid var(--border);
    height: 38px;
    font-family: 'Outfit', sans-serif;
    font-size: .9rem;
    color: var(--ink);
  }

  .sp-qty-ctrl input:focus {
    outline: none;
  }

  /* ── Add to & Go to Cart button ── */
  .sp-btn-cart {
    width: 49%;
    padding: 15px;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: 4px;
    font-family: 'Outfit', sans-serif;
    font-size: .82rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background .2s, transform .1s;
    position: relative;
    overflow: hidden;
  }

  /* ── Buy button ── */
  .sp-btn-buy {
    width: 50%;
    padding: 15px;
    background: var(--ink);
    color: #fff;
    border: none;
    border-radius: 4px;
    font-family: 'Outfit', sans-serif;
    font-size: .82rem;
    font-weight: 500;
    letter-spacing: .14em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background .2s, transform .1s;
    position: relative;
    overflow: hidden;
  }

  .sp-btn-buy:hover {
    background: #2c2b2b;
  }

  .sp-btn-buy:active {
    transform: scale(.99);
  }

  .sp-btn-buy.loading {
    pointer-events: none;
    opacity: .7;
  }

  .sp-btn-buy.loading::after {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    height: 3px;
    width: 40%;
    background: var(--accent);
    animation: sp-load 1s infinite;
  }

  @keyframes sp-load {
    0% {
      left: -40%;
    }

    100% {
      left: 110%;
    }
  }

  /* ── Meta info ── */
  .sp-meta {
    margin-top: 24px;
    font-size: .78rem;
    color: var(--muted);
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .sp-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .sp-meta b {
    color: var(--ink);
  }

  /* ── Description tab ── */
  .sp-tabs {
    margin-top: 60px;
    border-top: 1px solid var(--border);
  }

  .sp-tab-nav {
    display: flex;
    gap: 0;
    border-bottom: 1px solid var(--border);
  }

  .sp-tab-btn {
    padding: 14px 24px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    font-family: 'Outfit', sans-serif;
    font-size: .8rem;
    font-weight: 500;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--muted);
    cursor: pointer;
    margin-bottom: -1px;
    transition: color .2s, border-color .2s;
  }

  .sp-tab-btn.active {
    color: var(--ink);
    border-bottom-color: var(--ink);
  }

  .sp-tab-panel {
    display: none;
    padding: 32px 0;
  }

  .sp-tab-panel.active {
    display: block;
  }

  .sp-tab-panel p {
    font-size: .92rem;
    line-height: 1.8;
    color: var(--muted);
    max-width: 700px;
  }

  .sp-tab-panel table {
    width: 100%;
    border-collapse: collapse;
    font-size: .88rem;
  }

  .sp-tab-panel table th,
  .sp-tab-panel table td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    text-align: left;
  }

  .sp-tab-panel table th {
    font-weight: 500;
    color: var(--ink);
    width: 30%;
    background: var(--soft);
  }

  .sp-tab-panel table td {
    color: var(--muted);
  }

  /* ── Toast ── */
  .sp-toast {
    position: fixed;
    bottom: 28px;
    left: 50%;
    transform: translateX(-50%) translateY(80px);
    padding: 12px 28px;
    border-radius: 4px;
    font-size: .85rem;
    color: #fff;
    opacity: 0;
    transition: opacity .3s, transform .3s;
    z-index: 9999;
    pointer-events: none;
    white-space: nowrap;
  }

  .sp-toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }

  .sp-toast.ok {
    background: var(--success);
  }

  .sp-toast.err {
    background: var(--danger);
  }
</style>
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>
          <?php the_title();  ?>
        </h1>
        <span>
          <?php if ($on_sale && $regular) : ?>
            <small><del><sup>$</sup><?php echo esc_html($regular); ?> </del></small>
            &nbsp; <sup>$</sup><?php echo esc_html($sale); ?>
          <?php else: ?>
            <sup>$</sup><?php echo esc_html($regular); ?>
          <?php endif; ?>
        </span>
      </div>
    </div>
  </div>
</div>
<!-- Breadcrumb -->
<div class="sp-breadcrumb">
  <div class="container">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <span>›</span>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">Shop</a>
    <?php
    $cats = wc_get_product_category_list($product->get_id(), ', ');
    if ($cats) :
    ?>
      <span>›</span>
      <?php echo wp_kses_post($cats); ?>
    <?php endif; ?>
    <span>›</span>
    <?php the_title(); ?>
  </div>
</div>

<!-- Main -->
<div class="sp-wrap">
  <div class="container">
    <div class="sp-layout">

      <!-- ── Gallery ── -->
      <div class="sp-gallery">
        <div class="sp-main-wrap">
          <?php if ($on_sale) : ?>
            <span class="sp-badge">Sale</span>
          <?php endif; ?>
          <img
            id="sp-main-img"
            src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?>">
        </div>

        <?php if (! empty($image_ids)) : ?>
          <div class="sp-thumbs">
            <!-- Featured image thumb -->
            <div class="sp-thumb active" data-full="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>">
              <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')); ?>" alt="">
            </div>
            <?php foreach ($image_ids as $img_id) : ?>
              <div class="sp-thumb" data-full="<?php echo esc_url(wp_get_attachment_url($img_id)); ?>">
                <img src="<?php echo esc_url(wp_get_attachment_image_url($img_id, 'thumbnail')); ?>" alt="" loading="lazy">
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- ── Info panel ── -->
      <div class="sp-info">

        <?php
        $cats = get_the_terms(get_the_ID(), 'product_cat');
        if ($cats && ! is_wp_error($cats)) :
          $cat_names = array_map(fn($c) => $c->name, $cats);
          echo '<div class="sp-category">' . esc_html(implode(' · ', $cat_names)) . '</div>';
        endif;
        ?>

        <h1 class="sp-title"><?php the_title(); ?></h1>

        <!-- Price -->
        <div class="sp-price-row">
          <?php if ($on_sale && $regular) : ?>
            <span class="sp-price-now">₹<?php echo esc_html($sale); ?></span>
            <span class="sp-price-was">₹<?php echo esc_html($regular); ?></span>
          <?php
            $saving = round((($regular - $sale) / $regular) * 100);
            echo '<span class="sp-saving">' . $saving . '% off</span>';
          else: ?>
            <span class="sp-price-now">₹<?php echo esc_html($regular); ?></span>
          <?php endif; ?>
        </div>

        <div class="sp-divider"></div>

        <!-- Short description -->
        <?php if ($product->get_short_description()) : ?>
          <div class="sp-excerpt"><?php echo wp_kses_post($product->get_short_description()); ?></div>
        <?php endif; ?>

        <!-- Attributes -->
        <?php foreach ($attributes as $attribute) :
          $name    = $attribute->get_name();
          $label   = wc_attribute_label($name);
          $slug    = sanitize_title($name);

          if ($attribute->is_taxonomy()) {
            // Taxonomy-based attribute (e.g. pa_color)
            $terms   = wc_get_product_terms($product->get_id(), $name, ['fields' => 'names']);
            $options = $terms;
          } else {
            // Custom attribute
            $options = $attribute->get_options();
          }

          if (empty($options)) continue;
          $use_chips = count($options) <= 6;
        ?>
          <div class="sp-attr" data-attr="<?php echo esc_attr($slug); ?>">
            <div class="sp-attr-label">
              <?php echo esc_html($label); ?>
              <?php if ($use_chips) : ?>
                — <strong class="sp-chosen" data-for="<?php echo esc_attr($slug); ?>">Select</strong>
              <?php endif; ?>
            </div>

            <?php if ($use_chips) : ?>
              <div class="sp-chips">
                <?php foreach ($options as $opt) : ?>
                  <div class="sp-chip"
                    data-attr="<?php echo esc_attr($slug); ?>"
                    data-val="<?php echo esc_attr($opt); ?>">
                    <?php echo esc_html($opt); ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <!-- Hidden input carries the value -->
              <input type="hidden"
                class="sp-attr-input"
                id="attr_<?php echo esc_attr($slug); ?>"
                name="<?php echo esc_attr($slug); ?>"
                data-label="<?php echo esc_attr($label); ?>"
                value="">
            <?php else : ?>
              <div class="sp-select-wrap">
                <select class="sp-select sp-attr-input"
                  id="attr_<?php echo esc_attr($slug); ?>"
                  name="<?php echo esc_attr($slug); ?>"
                  data-label="<?php echo esc_attr($label); ?>"
                  required>
                  <option value="">Choose <?php echo esc_html($label); ?></option>
                  <?php foreach ($options as $opt) : ?>
                    <option value="<?php echo esc_attr($opt); ?>"><?php echo esc_html($opt); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <!-- Quantity -->
        <div class="sp-qty-row">
          <span class="sp-qty-label">Qty</span>
          <div class="sp-qty-ctrl">
            <button type="button" id="sp-qty-minus">−</button>
            <input type="number" id="sp-qty" value="1" min="1" max="99">
            <button type="button" id="sp-qty-plus">+</button>
          </div>
        </div>

        <!-- Add to & Go to Cart button -->
        <button type="button" id="sp-cart-btn" class="sp-btn-cart">Add to Cart</button>

        <!-- Buy button -->
        <button type="button" id="sp-buy-btn" class="sp-btn-buy">Buy Now</button>

        <!-- Meta -->
        <div class="sp-meta">
          <?php if ($product->get_sku()) : ?>
            <span>SKU: <b><?php echo esc_html($product->get_sku()); ?></b></span>
          <?php endif; ?>
          <?php
          $tag_list = wc_get_product_tag_list($product->get_id(), ', ');
          if ($tag_list) :
          ?>
            <span>Tags: <b><?php echo wp_kses_post($tag_list); ?></b></span>
          <?php endif; ?>
        </div>

      </div>
    </div>

    <!-- ── Tabs ── -->
    <div class="sp-tabs">
      <div class="sp-tab-nav">
        <button class="sp-tab-btn active" data-tab="description">Description</button>
        <?php if (! empty($attributes)) : ?>
          <button class="sp-tab-btn" data-tab="specs">Specifications</button>
        <?php endif; ?>
      </div>

      <!-- Description tab -->
      <div class="sp-tab-panel active" id="tab-description">
        <?php
        $content = $post->post_content;
        echo $content ? wp_kses_post($content) : '<p style="color:var(--muted)">No description available.</p>';
        ?>
      </div>

      <!-- Specs tab -->
      <?php if (! empty($attributes)) : ?>
        <div class="sp-tab-panel" id="tab-specs">
          <table>
            <tbody>
              <?php foreach ($attributes as $attribute) :
                $name  = $attribute->get_name();
                $label = wc_attribute_label($name);

                if ($attribute->is_taxonomy()) {
                  $values = wc_get_product_terms($product->get_id(), $name, ['fields' => 'names']);
                  $value_str = implode(', ', $values);
                } else {
                  $value_str = implode(', ', $attribute->get_options());
                }
              ?>
                <tr>
                  <th><?php echo esc_html($label); ?></th>
                  <td><?php echo esc_html($value_str); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </div>
</div>

<div class="sp-toast" id="sp-toast"></div>
<?php
// Pass whether this product is already in cart
$in_cart = false;
foreach (WC()->cart->get_cart() as $cart_item) {
  if ((int) $cart_item['product_id'] === (int) $product->get_id()) {
    $in_cart = true;
    break;
  }
}
?>
<?php get_footer(); ?>

<script>
  jQuery(function($) {

    /* ── Initial cart state ── */
    var inCart = <?php echo $in_cart ? 'true' : 'false'; ?>;

    function setCartBtn(state) {
      var $btn = $('#sp-cart-btn');
      if (state === 'in-cart') {
        $btn.text('Go to Cart').data('state', 'in-cart');
      } else {
        $btn.text('Add to Cart').data('state', 'add');
      }
      $btn.removeClass('loading');
    }

    // Set initial button state on page load
    setCartBtn(inCart ? 'in-cart' : 'add');

    /* ── Gallery ── */
    $(document).on('click', '.sp-thumb', function() {
      $('.sp-thumb').removeClass('active');
      $(this).addClass('active');
      $('#sp-main-img').css('opacity', 0);
      setTimeout(function() {
        $('#sp-main-img').attr('src', $('.sp-thumb.active').data('full')).css('opacity', 1);
      }, 150);
    });

    /* ── Chip selection → revert button to Add to Cart ── */
    $(document).on('click', '.sp-chip', function() {
      var attr = $(this).data('attr');
      var val = $(this).data('val');
      $('.sp-chip[data-attr="' + attr + '"]').removeClass('selected');
      $(this).addClass('selected');
      $('#attr_' + attr).val(val);
      $('.sp-chosen[data-for="' + attr + '"]').text(val);
      // Revert to Add to Cart whenever user changes a selection
      setCartBtn('add');
    });

    /* ── Dropdown change → revert button to Add to Cart ── */
    $(document).on('change', '.sp-select', function() {
      setCartBtn('add');
    });

    /* ── Quantity stepper ── */
    $('#sp-qty-minus').on('click', function() {
      var $i = $('#sp-qty'),
        v = parseInt($i.val(), 10);
      if (v > 1) $i.val(v - 1);
    });
    $('#sp-qty-plus').on('click', function() {
      var $i = $('#sp-qty'),
        v = parseInt($i.val(), 10);
      if (v < 99) $i.val(v + 1);
    });

    /* ── Tabs ── */
    $(document).on('click', '.sp-tab-btn', function() {
      var tab = $(this).data('tab');
      $('.sp-tab-btn').removeClass('active');
      $(this).addClass('active');
      $('.sp-tab-panel').removeClass('active');
      $('#tab-' + tab).addClass('active');
    });

    /* ── Toast ── */
    function toast(msg, type) {
      var $t = $('#sp-toast');
      $t.text(msg).removeClass('ok err').addClass(type || 'ok').addClass('show');
      setTimeout(function() {
        $t.removeClass('show');
      }, 3500);
    }

    /* ── Add to Cart / Go to Cart ── */
    $('#sp-cart-btn').on('click', function() {
      var $btn = $(this);

      // If already in cart → go to checkout
      if ($btn.data('state') === 'in-cart') {
        window.location.href = '<?php echo esc_js(wc_get_checkout_url()); ?>';
        return;
      }

      var valid = true;
      var data = {
        action: 'custom_add_to_cart',
        product_id: <?php echo (int) $product->get_id(); ?>,
        quantity: parseInt($('#sp-qty').val(), 10) || 1,
        nonce: '<?php echo esc_js($nonce); ?>'
      };

      $('.sp-attr-input').each(function() {
        var val = $(this).val();
        var label = $(this).data('label');
        var key = $(this).attr('name');
        if (!val) {
          toast('Please select: ' + label, 'err');
          valid = false;
          return false;
        }
        data[key] = val;
      });

      if (!valid) return;

      $btn.addClass('loading').text('Adding…');

      $.ajax({
        url: '<?php echo esc_js(admin_url("admin-ajax.php")); ?>',
        type: 'POST',
        data: data,
        success: function(res) {
          if (res && res.success) {
            toast('Added to cart!', 'ok');
            setCartBtn('in-cart'); // ← flip to Go to Cart
          } else {
            toast('Could not add to cart. Try again.', 'err');
            setCartBtn('add');
          }
        },
        error: function() {
          toast('Network error. Please try again.', 'err');
          setCartBtn('add');
        }
      });
    });

    /* ── Buy Now ── */
    $('#sp-buy-btn').on('click', function() {
      var $btn = $(this);
      var valid = true;
      var data = {
        action: 'custom_add_to_cart',
        product_id: <?php echo (int) $product->get_id(); ?>,
        quantity: parseInt($('#sp-qty').val(), 10) || 1,
        nonce: '<?php echo esc_js($nonce); ?>'
      };

      $('.sp-attr-input').each(function() {
        var val = $(this).val();
        var label = $(this).data('label');
        var key = $(this).attr('name');
        if (!val) {
          toast('Please select: ' + label, 'err');
          valid = false;
          return false;
        }
        data[key] = val;
      });

      if (!valid) return;

      $btn.addClass('loading').text('Adding…');

      $.ajax({
        url: '<?php echo esc_js(admin_url("admin-ajax.php")); ?>',
        type: 'POST',
        data: data,
        success: function(res) {
          if (res && res.success) {
            toast('Added to cart! Redirecting…', 'ok');
            setTimeout(function() {
              window.location.href = '<?php echo esc_js(wc_get_checkout_url()); ?>';
            }, 900);
          } else {
            toast('Could not add to cart. Try again.', 'err');
            $btn.removeClass('loading').text('Buy Now');
          }
        },
        error: function() {
          toast('Network error. Please try again.', 'err');
          $btn.removeClass('loading').text('Buy Now');
        }
      });
    });

  });
</script>