<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

$order = find_order((string) ($_GET['no'] ?? ''), (int) $user['id']);
if (!$order) {
    redirect('checkout.php');
}
if ($order['status'] !== 'pending_payment') {
    redirect('order.php?no=' . urlencode($order['order_no']));
}
// Start a fresh payment session if the previous one ran out.
if (!$order['expires_at'] || strtotime($order['expires_at']) < time()) {
    $order['expires_at'] = date('Y-m-d H:i:s', time() + PAYMENT_SESSION_MINUTES * 60);
    db()->prepare('UPDATE orders SET expires_at = ? WHERE id = ?')->execute([$order['expires_at'], $order['id']]);
}
$secondsLeft = max(0, strtotime($order['expires_at']) - time());
$upiUri = 'upi://pay?' . http_build_query([
    'pa' => MERCHANT_UPI_ID, 'pn' => MERCHANT_UPI_NAME, 'am' => number_format((float) $order['total'], 2, '.', ''),
    'cu' => 'INR', 'tn' => 'Order ' . $order['order_no'], 'tr' => $order['order_no'],
], '', '&', PHP_QUERY_RFC3986);
$slot = slot_label($order['slot'], $order['delivery_date']);
// Razorpay handles UPI / cards / netbanking once its keys are set; otherwise customers pay to our UPI QR
// and type the UPI transaction ID, which the shop checks in Admin → Orders.
$rzp     = razorpay_enabled();
$payTest = false;
$needMobile = empty($user['mobile']);

$pageTitle   = 'Secure Payment';
$activeNav   = 'sweets';
$bodyClass   = 'page-payment';
$pageScripts = $rzp
    ? ['https://checkout.razorpay.com/v1/checkout.js', 'js/payment.js']
    : ['https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js', 'js/payment.js'];
require __DIR__ . '/includes/partials/header.php';
?>

<div class="container pay-steps">
  <p class="pay-ref"><span class="dot-gold"></span> <span class="caps gold strong">Checkout flow • Stage 02</span> <span class="muted">•</span> Order Ref: #<?= e($order['order_no']) ?></p>
  <ol class="mini-steps">
    <li class="done"><?= icon('check-circle', 'ico ico-sm') ?> Cart &amp; Address</li>
    <li class="line"></li>
    <li class="current"><span>2</span> Instant Payment</li>
    <li class="line"></li>
    <li><span>3</span> Fresh Dispatch</li>
  </ol>
</div>

<div class="container pay-grid" id="payRoot"
     data-order="<?= e($order['order_no']) ?>" data-upi="<?= e($upiUri) ?>" data-seconds="<?= (int) $secondsLeft ?>" data-test="<?= $payTest ? 1 : 0 ?>" data-rzp="<?= $rzp ? 1 : 0 ?>" data-need-mobile="<?= $needMobile ? 1 : 0 ?>">
  <div class="pay-main">
    <section class="gateway-card">
      <div>
        <span class="caps tiny amber">Secure gateway</span>
        <h1 class="serif">UPI Instant Payment</h1>
        <p>Zero convenience fees • Direct merchant clearance to <?= e(MERCHANT_UPI_NAME) ?></p>
      </div>
      <div class="session-box"><span class="caps tiny amber">Session expires</span><strong><?= icon('alarm', 'ico ico-sm amber') ?> <span id="sessionTimer">10:00</span></strong></div>
    </section>

    <section class="panel-card">
      <div class="pay-tabs" role="tablist">
        <?php if ($rzp): ?>
        <button role="tab" class="active" aria-selected="true" data-tab="online"><?= icon('qr', 'ico ico-sm') ?> Pay Online (UPI / Card)</button>
        <?php else: ?>
        <button role="tab" class="active" aria-selected="true" data-tab="upi"><?= icon('qr', 'ico ico-sm') ?> Pay by UPI QR</button>
        <?php endif; ?>
        <button role="tab" aria-selected="false" data-tab="cod"><?= icon('truck', 'ico ico-sm') ?> COD (Store Verified)</button>
      </div>

      <?php if ($rzp): ?>
      <div class="tab-pane active" data-pane="online">
        <div class="cod-box">
          <span class="check-dot"><?= icon('check', 'ico ico-xs') ?></span>
          <div>
            <strong>Pay <?= e(inr($order['total'])) ?> securely online <span class="pill-green-xs">Razorpay secured</span></strong>
            <p class="small muted">Press <strong>Pay Online</strong> to open the secure payment window. Pay with any UPI app (Google Pay, PhonePe, Paytm), a debit / credit card, netbanking or a wallet. Your order is confirmed the moment the payment succeeds.</p>
            <div class="chip-row">
              <span class="chip static"><?= icon('qr', 'ico ico-xs') ?> UPI &amp; QR</span>
              <span class="chip static"><?= icon('card', 'ico ico-xs') ?> Debit / Credit cards</span>
              <span class="chip static"><?= icon('rupee', 'ico ico-xs') ?> Netbanking &amp; wallets</span>
            </div>
          </div>
        </div>
      </div>
      <?php else: ?>
      <div class="tab-pane active" data-pane="upi">
        <div class="qr-zone">
          <div class="qr-card">
            <div class="qr-wrap"><div id="qrCode" aria-label="UPI payment QR code"></div><span class="qr-logo">M</span></div>
            <span class="caps tiny gold strong">Amount <?= e(inr($order['total'])) ?></span>
            <span class="small">Scan with any UPI app</span>
          </div>
          <div class="qr-steps">
            <ol>
              <li><span>1</span>Open PhonePe, Google Pay, Paytm, BHIM or your bank's UPI app and scan this QR. <?= e(inr($order['total'])) ?> fills in automatically.</li>
              <li><span>2</span>Approve with your UPI PIN.</li>
              <li><span>3</span><div>Copy the <strong>12-digit UPI transaction ID</strong> (UTR / UPI Ref No.) from the payment receipt and enter it below.</div></li>
            </ol>
            <div class="merchant-box"><?= icon('shield', 'ico ico-sm') ?><span><small class="caps">Paying to UPI ID</small><strong><?= e(MERCHANT_UPI_ID) ?></strong></span></div>
          </div>
        </div>

        <p class="caps tiny muted mt-16">On your phone? Open a UPI app directly</p>
        <div class="upi-apps">
          <a class="upi-app" data-scheme="phonepe://pay"><span class="app-ico">P</span><span><strong>PhonePe</strong><small>Open &amp; pay</small></span></a>
          <a class="upi-app" data-scheme="tez://upi/pay"><span class="app-ico">G</span><span><strong>Google Pay</strong><small>Open &amp; pay</small></span></a>
          <a class="upi-app" data-scheme="paytmmp://pay"><span class="app-ico">Pay</span><span><strong>Paytm</strong><small>Open &amp; pay</small></span></a>
          <a class="upi-app" data-scheme="upi://pay"><span class="app-ico">UPI</span><span><strong>Other UPI app</strong><small>Open &amp; pay</small></span></a>
        </div>

        <div class="utr-box">
          <label class="field-label" for="utrInput"><?= icon('check-circle', 'ico ico-xs') ?> After paying: UPI transaction ID (12 digits) *</label>
          <input id="utrInput" name="utr" class="input" inputmode="numeric" maxlength="12" autocomplete="off" placeholder="e.g. 431256789012">
          <p class="tiny muted">Find it in your UPI app under the payment's details — called “UTR”, “UPI Ref No.” or “UPI transaction ID”. We match it with our account before dispatch.</p>
        </div>
      </div>
      <?php endif; /* $rzp */ ?>

      <div class="tab-pane" data-pane="cod" hidden>
        <div class="cod-box">
          <span class="check-dot"><?= icon('check', 'ico ico-xs') ?></span>
          <div>
            <strong>Cash on Delivery (COD) <span class="pill-green-xs">Store verified</span></strong>
            <p class="small muted">Pay conveniently upon arrival at your doorstep. We accept liquid currency as well as instant Bharat QR / UPI scans through the courier handheld terminal.</p>
            <div class="chip-row">
              <span class="chip static"><?= icon('cash', 'ico ico-xs') ?> Zero COD surcharge (Free)</span>
              <span class="chip static"><?= icon('qr', 'ico ico-xs') ?> UPI / PhonePe / GPay accepted</span>
              <span class="chip static"><?= icon('rupee', 'ico ico-xs') ?> Exact change encouraged</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="trust-trio">
      <div><?= icon('seal', 'ico gold') ?><span><strong>Purity Certified</strong>100% Buffalo &amp; Cow Milk Kova</span></div>
      <div><?= icon('flame', 'ico gold') ?><span><strong>Daily Fresh Batch</strong>Handcrafted this morning</span></div>
      <div><?= icon('shield', 'ico gold') ?><span><strong>Tamper Sealed</strong>Food-grade gold tin seals</span></div>
    </div>
  </div>

  <aside class="pay-side">
    <section class="panel-card">
      <div class="card-head">
        <div><h2 class="serif-lg m0">Order Summary</h2><span class="caps tiny gold strong">Fresh artisanal dispatch</span></div>
        <span class="pill-grey lg"><?= count($order['items']) ?> Delicacies</span>
      </div>
      <div class="summary-items">
        <?php foreach ($order['items'] as $it): ?>
          <div class="sitem">
            <img src="<?= e(image_url($it['image'])) ?>" alt="" width="64" height="64">
            <div>
              <strong><?= e($it['name']) ?></strong>
              <span class="small muted"><?= e($it['variant_label']) ?> • Qty <?= (int) $it['qty'] ?></span>
              <?php if ($it['highlight']): ?><span class="tiny gold strong"><?= e($it['highlight']) ?></span><?php endif; ?>
            </div>
            <span class="sitem-price"><?= e(inr($it['line_total'])) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="bill plain">
        <div class="row-between"><span>Item Subtotal (<?= count($order['items']) ?> boxes)</span><span><?= e(inr($order['subtotal'], true)) ?></span></div>
        <div class="row-between"><span>Express Insulated Packing</span><span class="free caps tiny">Free (festive offer)</span></div>
        <div class="row-between"><span>Direct Courier</span><span class="free caps tiny"><?= (float) $order['delivery_fee'] > 0 ? e(inr($order['delivery_fee'])) : 'Complimentary' ?></span></div>
        <div class="row-between"><span>GST / Taxes (5%)</span><span>Included</span></div>
        <div class="row-between bill-total"><strong class="serif">Total Payable</strong><span class="price-serif big"><?= e(inr($order['total'])) ?></span></div>
      </div>
      <div class="sched-box">
        <div class="row-between">
          <p class="caps tiny strong m0"><?= icon('truck', 'ico ico-xs gold') ?> Scheduled delivery</p>
          <a class="link-gold small" href="<?= e(url('checkout.php')) ?>"><?= icon('arrow-left', 'ico ico-xs') ?> Edit address / date</a>
        </div>
        <p class="serif-md"><?= e($slot[0]) ?> (<?= e($slot[1]) ?>)</p>
        <p class="small muted">Dispatched fresh from our Marteru master kitchen</p>
        <hr>
        <div class="row-between">
          <p class="tiny strong m0"><?= icon('pin', 'ico ico-xs') ?> Delivering to: <?= e(short_name($order['recipient'])) ?></p>
          <a class="link-gold tiny" href="<?= e(url('checkout.php')) ?>">Change address</a>
        </div>
        <p class="small"><?= e($order['address_text']) ?></p>
      </div>
      <div class="help-box">
        <?= icon('chat', 'ico gold') ?>
        <span><strong>Need Help With Payment?</strong><small>Direct WhatsApp to Munesh Balam</small></span>
        <a class="btn btn-green btn-xs" target="_blank" rel="noopener" href="<?= e(whatsapp_link('Payment help for order ' . $order['order_no'])) ?>">WhatsApp</a>
      </div>
    </section>

    <section class="purity-card"><?= icon('leaf', 'ico') ?><span><strong class="serif-md">100% Pure Cow Ghee &amp; Simmered Milk</strong><small>Our sweets contain no artificial preservatives, thickening agents, or starch additives.</small></span></section>

    <?php if ($needMobile): ?>
    <section class="panel-card mobile-verify" id="mobileVerify">
      <p class="caps tiny strong"><?= icon('phone', 'ico ico-xs gold') ?> Verify your mobile number *</p>
      <p class="small muted">We need a mobile number for delivery updates. You'll get a call with a <?= OTP_LENGTH ?>-digit OTP.</p>
      <div class="phone-input"><span>+91</span><input id="mvMobile" type="tel" inputmode="numeric" maxlength="10" placeholder="10-digit mobile number" autocomplete="tel-national"></div>
      <button type="button" class="btn btn-white btn-block mt-8" id="mvSendBtn">Send OTP</button>
      <div id="mvOtpRow" hidden>
        <label class="field-label mt-8" for="mvOtp">Enter OTP</label>
        <input id="mvOtp" class="input" inputmode="numeric" maxlength="<?= OTP_LENGTH ?>" autocomplete="one-time-code" placeholder="<?= OTP_LENGTH ?>-digit OTP">
        <button type="button" class="btn btn-green btn-block mt-8" id="mvVerifyBtn">Verify Mobile</button>
        <p class="tiny muted" id="mvHint"></p>
      </div>
    </section>
    <?php else: ?>
    <p class="mobile-ok small"><?= icon('check-circle', 'ico ico-xs') ?> Delivery updates go to <strong><?= e(format_mobile($user['mobile'])) ?></strong> (verified)</p>
    <?php endif; ?>
    <button type="button" class="btn btn-green btn-block btn-xl" id="confirmOrderBtn" data-label-online="Pay Online <?= e(inr($order['total'])) ?>" data-label-cod="Confirm Order (Cash on Delivery)"><?= $rzp ? 'Pay Online ' . e(inr($order['total'])) : 'Confirm Order' ?> <?= icon('arrow', 'ico ico-sm amber') ?></button>
    <p class="form-error center" id="payError" role="alert"></p>
  </aside>
</div>

<!-- Success modal (image: Order Successfully Placed) -->
<div class="modal" id="successModal" role="dialog" aria-modal="true" aria-labelledby="successTitle" hidden>
  <div class="modal-card">
    <div class="modal-topbar"><span><span class="dot-amber"></span> Sri Venkateswara's Kova House • Official dispatch notice</span><span class="mono-ish">Estd. 2020 • Godavari craft</span></div>
    <button class="icon-btn modal-close" data-modal-close aria-label="Close"><?= icon('x') ?></button>
    <div class="modal-body">
      <div class="success-head">
        <span class="success-badge"><?= icon('check-circle') ?><span class="spark"><?= icon('sparkle', 'ico ico-xs') ?></span></span>
        <div>
          <span class="pill-amber"><?= icon('check-circle', 'ico ico-xs') ?> Order verified &amp; dispatch initiated</span>
          <h2 class="serif" id="successTitle">Order Successfully Placed!</h2>
          <p>Thank you, <strong data-s="name"></strong>! Your authentic fresh batch of Godavari sweets has been confirmed and transferred to our master kadai stoves for dispatch packing.</p>
        </div>
      </div>
      <div class="success-facts">
        <div><span class="caps tiny gold strong">Order reference</span><strong class="ref" data-s="no"></strong></div>
        <div><span class="caps tiny gold strong">Payment status</span><strong><span class="dot-green"></span> <span data-s="paystatus">Payment Confirmed</span></strong><small class="caps tiny" data-s="paynote">UPI instant verified</small></div>
        <div><span class="caps tiny gold strong">Estimated handover</span><strong><?= icon('clock', 'ico ico-xs gold') ?> <span data-s="eta"></span></strong><small class="tiny">Highway Express Insulated Van</small></div>
        <div class="span-3 addr-fact"><?= icon('pin', 'ico ico-sm') ?><span><small class="caps tiny">Delivery address</small><span data-s="address"></span></span><span class="pill-grey"><?= icon('shield', 'ico ico-xs') ?> Tamper-Sealed Box</span></div>
      </div>
      <div class="row-between"><h3 class="m0">Ordered Delicacies (Fresh Daily Batch)</h3><span class="caps tiny gold strong">Simmered in pure cow ghee</span></div>
      <div class="success-items" data-s="items"></div>
      <div class="success-total"><span><strong>Total Settled Amount</strong><small>Includes all taxes &amp; highway cold packaging</small></span><span class="price-serif big" data-s="total"></span></div>
      <div class="success-notify">
        <span class="notify-ico"><?= icon('chat') ?></span>
        <span><strong class="caps tiny">SMS &amp; WhatsApp tracking link sent</strong><small>Dispatched instantly to <span data-s="phone"></span></small></span>
        <span class="support"><small class="caps gold strong">Master kitchen desk support</small><small>WhatsApp: <?= e(SUPPORT_PHONE) ?></small><small><?= e(SUPPORT_EMAIL) ?></small></span>
      </div>
      <div class="success-actions">
        <a class="btn btn-wa btn-lg" data-s-href="whatsapp" target="_blank" rel="noopener"><?= icon('whatsapp', 'ico ico-sm') ?> Send Order on WhatsApp</a>
        <a class="btn btn-green btn-lg" data-s-href="track"><?= icon('truck', 'ico ico-sm') ?> Track Live Kadai Dispatch <?= icon('arrow', 'ico ico-xs') ?></a>
        <a class="btn btn-white btn-lg" data-s-href="invoice" target="_blank"><?= icon('download', 'ico ico-sm') ?> Receipt &amp; Tax Invoice</a>
      </div>
      <a class="link-gold center-block" href="<?= e(url('index.php#best-sellers')) ?>"><?= icon('arrow-left', 'ico ico-xs') ?> Return to Sweets Menu / Continue Shopping</a>
    </div>
    <div class="modal-foot"><span><?= icon('shield', 'ico ico-xs') ?> FSSAI Lic. <?= e(FSSAI_LICENSE) ?> • Marteru Heritage Dairy Unit</span><span class="gold">Freshness Guaranteed 100% Simmered Kova</span></div>
  </div>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
