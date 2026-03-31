<?php
get_header();
?>
<!-- Page Content -->
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1>Checkout</h1>
        <span>Lorem ipsum dolor sit amet.</span>
      </div>
    </div>
  </div>
</div>

<div class="contact-information">
  <div class="container">
    <ul class="list-group list-group-flush">
      <li class="list-group-item">
        <div class="row">
          <div class="col-6">
            <em>Sub-total</em>
          </div>

          <div class="col-6 text-right">
            <strong>$ 128.00</strong>
          </div>
        </div>
      </li>

      <li class="list-group-item">
        <div class="row">
          <div class="col-6">
            <em>Extra</em>
          </div>

          <div class="col-6 text-right">
            <strong>$ 0.00</strong>
          </div>
        </div>
      </li>

      <li class="list-group-item">
        <div class="row">
          <div class="col-6">
            <em>Tax</em>
          </div>

          <div class="col-6 text-right">
            <strong>$ 10.00</strong>
          </div>
        </div>
      </li>

      <li class="list-group-item">
        <div class="row">
          <div class="col-6">
            <em>Total</em>
          </div>

          <div class="col-6 text-right">
            <strong>$ 138.00</strong>
          </div>
        </div>
      </li>

      <li class="list-group-item">
        <div class="row">
          <div class="col-6">
            <em>Deposit payment required</em>
          </div>

          <div class="col-6 text-right">
            <strong>$ 20.00</strong>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>

<div class="callback-form contact-us">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="contact-form">
          <form action="#" id="contact">
            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <select class="form-control" data-msg-required="This field is required.">
                    <option value="">-- Choose Title --</option>
                    <option value="dr">Dr.</option>
                    <option value="miss">Miss</option>
                    <option value="mr">Mr.</option>
                    <option value="mrs">Mrs.</option>
                    <option value="ms">Ms.</option>
                    <option value="other">Other</option>
                    <option value="prof">Prof.</option>
                    <option value="rev">Rev.</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Name:">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Email:">
                </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Phone:">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Address 1:">
                </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Address 2:">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="City:">
                </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="State:">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Zip:">
                </div>
              </div>
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <select class="form-control">
                    <option value="">-- Choose Country --</option>
                    <option value="">-- Choose --</option>
                    <option value="">-- Choose --</option>
                    <option value="">-- Choose --</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <select class="form-control">
                    <option value="">-- Choose Payment method --</option>
                    <option value="bank">Bank account</option>
                    <option value="cash">Cash</option>
                    <option value="paypal">PayPal</option>
                  </select>
                </div>
              </div>

              <div class="col-sm-6 col-xs-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Captcha">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-lg-12">
                <button type="submit" id="form-submit" class="filled-button">Finish</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
<?php
get_footer();
