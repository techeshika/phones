<?php
get_header();
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=DM+Sans:wght@300;400;500&display=swap');

  .woocommerce .row {
    display: block;
    margin-left: 0;
    margin-right: 0;
}

.woocommerce [class*="col-"] {
  max-width: unset !important;
}

.woocommerce form .form-row {
    display: block;
}
  :root {
    --ink:    #0d0d0d;
    --paper:  #f5f2ed;
    --accent: #c8a96e;
    --muted:  #7a7570;
    --border: #e0dbd3;
    --white:  #ffffff;
  }

  body { background: var(--paper); font-family: 'DM Sans', sans-serif; }

  /* ── Hero ── */
  .co-hero {
    background: var(--ink);
    color: var(--white);
    padding: 48px 0 40px;
    margin-bottom: 48px;
  }
  .co-hero h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 300;
    letter-spacing: .03em;
    margin: 0;
  }
  .co-hero p { color: var(--muted); margin: 8px 0 0; font-size: .9rem; }

  /* ── WooCommerce checkout overrides ── */
  .woocommerce-checkout .woocommerce {
    max-width: 100%;
  }

  /* Form fields */
  .woocommerce form .form-row input.input-text,
  .woocommerce form .form-row textarea,
  .woocommerce form .form-row select {
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 3px;
    background: var(--white);
    color: var(--ink);
    transition: border-color .2s;
    width: 100%;
  }
  .woocommerce form .form-row input.input-text:focus,
  .woocommerce form .form-row textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: none;
  }

  /* Labels */
  .woocommerce form .form-row label {
    font-size: .78rem;
    font-weight: 500;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 5px;
  }

  /* Headings inside checkout */
  .woocommerce h3,
  .woocommerce h2.wc-block-components-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.4rem;
    font-weight: 600;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: var(--ink);
    border-bottom: 1px solid var(--border);
    padding-bottom: 12px;
    margin-bottom: 24px;
  }

  /* Order review table */
  .woocommerce-checkout-review-order table.shop_table {
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
    font-size: .9rem;
  }
  .woocommerce-checkout-review-order table.shop_table th {
    background: var(--ink);
    color: var(--white);
    font-size: .75rem;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 12px 16px;
    font-weight: 500;
  }
  .woocommerce-checkout-review-order table.shop_table td {
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    color: var(--ink);
  }
  .woocommerce-checkout-review-order table.shop_table tfoot tr td,
  .woocommerce-checkout-review-order table.shop_table tfoot tr th {
    border-top: 2px solid var(--border);
    font-weight: 500;
  }

  /* Place Order button */
  .woocommerce #place_order,
  .woocommerce button.button.alt {
    background: var(--ink) !important;
    color: var(--white) !important;
    font-family: 'DM Sans', sans-serif !important;
    font-size: .82rem !important;
    font-weight: 500 !important;
    letter-spacing: .12em !important;
    text-transform: uppercase !important;
    border-radius: 3px !important;
    padding: 14px 28px !important;
    border: none !important;
    transition: background .2s !important;
    width: 100%;
  }
  .woocommerce #place_order:hover,
  .woocommerce button.button.alt:hover {
    background: #2a2a2a !important;
  }

  /* Payment box */
  .woocommerce #payment {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 4px;
  }
  .woocommerce #payment ul.payment_methods { border-bottom: 1px solid var(--border); }
  .woocommerce #payment div.payment_box { background: var(--paper); font-size: .88rem; }

  /* Notices */
  .woocommerce-message, .woocommerce-info {
    border-top-color: var(--accent);
    font-size: .9rem;
  }

  /* Checkout wrapper layout */
  .co-wrap { padding-bottom: 80px; }
</style>

<!-- Hero -->
 <div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>Checkout</h1>
        <span>Complete your order below.</span>
      </div>
    </div>
  </div>
</div>

<!-- Checkout Form (WooCommerce handles cart display internally) -->
<div class="co-wrap">
  <div class="container">
    <?php
    if (WC()->cart->is_empty()) {
        echo '<p style="color:var(--muted)">Your cart is empty. <a href="' . esc_url(wc_get_page_permalink('shop')) . '">Continue shopping →</a></p>';
    } else {
        // The [woocommerce_checkout] shortcode renders:
        // - Billing / Shipping fields
        // - Order review (items, totals)
        // - Payment methods
        // - Place Order button
        // Do NOT manually re-list cart items here — it causes duplication.
        echo do_shortcode('[woocommerce_checkout]');
    }
    ?>
  </div>
</div>

<?php get_footer(); ?>