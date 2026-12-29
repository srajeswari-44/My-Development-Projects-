<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/partials/product-card.php';
$user = require_login();

$order = find_order((string) ($_GET['no'] ?? ''), (int) $user['id']);
if (!$order) {
    redirect('orders.php');
}
if ($order['status'] === 'pending_payment') {
    redirect('payment.php?no=' . urlencode($order['order_no']));
}

$isCod   = $order['payment_method'] === 'cod';
$slot    = slot_label($order['slot'], $order['delivery_date']);
$status  = $order['status'];
$rank    = ['placed' => 1, 'packing' => 1, 'dispatched' => 2, 'delivered' => 3, 'cancelled' => -1][$status] ?? 1;
$time    = fn(?string $d) => $d ? date('g:i A', strtotime($d)) : '';
$steps = [
    ['Order Placed & Authenticated', 'System registered order #' . $order['order_no'] . '. Customer phone ' . format_mobile($order['phone']) . ' verified for OTP doorstep receipt.', $time($order['placed_at']) . ' • Completed', 'check'],
    ['Kadai Fresh Batch Packing', 'Our halwai master is slow-cooling the afternoon pan batch. Sweets are packed warm in sterile, triple-layer golden foil trays to lock in aroma and texture.', 'Marteru Master Stoves', 'pot'],
    ['Handed to Highway Express Courier', 'Temperature-monitored direct transit vehicle assigned (Route: Tanuku – Vijayawada Expressway – Hyderabad Ring Road).', $order['dispatched_at'] ? $time($order['dispatched_at']) : 'Est. ' . (in_array($order['slot'], ['today_evening', 'evening'], true) ? '3:45 PM' : '6:00 AM'), 'truck'],
    ['Delivered to Doorstep', $isCod ? 'Rider will arrive with thermal bag. Pay ' . inr($order['total']) . ' cash or scan rider\'s phone UPI QR before opening package.' : 'Rider will arrive with thermal bag. Check the tamper seal before opening the package.', $order['delivered_at'] ? $time($order['delivered_at']) : 'Target ' . $slot[2], 'pin'],
];
$savouries = category_products('savouries', 4);
$waOrderLink = whatsapp_link(order_whatsapp_text($order, $user));

$pageTitle = 'Order ' . $order['order_no'];
$activeNav = 'sweets';
$bodyClass = 'page-order';
require __DIR__ . '/includes/partials/header.php';
?>

<div class="container crumbs-row">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a> / <a href="<?= e(url('orders.php')) ?>">My Orders</a> / <span>Order Dispatch Confirmation</span></nav>
  <span class="guarantee-pill"><?= icon('seal', 'ico ico-xs') ?> Guaranteed authentic batch • West Godavari</span>
</div>

<div class="container">
  <section class="order-banner">
    <span class="banner-check"><?= icon('check-circle') ?></span>
    <div class="banner-copy">
      <p><span class="pill-dark">Batch order #<?= e($order['order_no']) ?></span> <span class="live-dot"><?= $status === 'cancelled' ? 'Cancelled' : 'Kitchen Live' ?></span></p>
      <h1 class="serif"><?= $status === 'delivered' ? 'Order Delivered!' : ($status === 'cancelled' ? 'Order Cancelled' : 'Order Placed Successfully!') ?></h1>
      <p>Master kitchen kadai batch initiated at our Marteru unit. Prepared with slow-simmered whole buffalo-cow milk and authentic farm ghee.</p>
    </div>
    <div class="due-box">
      <span class="caps tiny amber strong"><?= $isCod && $order['payment_status'] !== 'paid' ? 'Amount due upon delivery' : 'Amount paid' ?></span>
      <strong class="price-serif"><?= e(inr($order['total'])) ?></strong>
      <small><?= $isCod ? 'Pay Cash or Scan Delivery UPI QR' : ($order['payment_method'] === 'card' ? 'Card payment verified' : 'UPI instant verified') ?></small>
    </div>
  </section>
  <?php if (!empty($_GET['new']) && $status !== 'cancelled'): ?>
  <section class="wa-send-callout">
    <span class="wa-send-ico"><?= icon('whatsapp') ?></span>
    <span><strong>Send your order to our kitchen on WhatsApp</strong><small>Your name, mobile, items, address &amp; payment mode are filled in — just tap send so Munesh Balam's desk (<?= e(WHATSAPP_DISPLAY) ?>) starts your batch.</small></span>
    <a class="btn btn-wa" target="_blank" rel="noopener" href="<?= e($waOrderLink) ?>"><?= icon('whatsapp', 'ico ico-sm') ?> Send Order on WhatsApp</a>
  </section>
  <?php endif; ?>
</div>

<div class="container order-grid">
  <div>
    <section class="panel-card">
      <div class="card-head"><h2 class="card-title sans"><?= icon('cash', 'ico') ?> Selected Payment Method</h2><span class="pill-soft caps"><?= $isCod ? 'Pre-authorized' : 'Paid' ?></span></div>
      <div class="cod-box">
        <span class="check-dot"><?= icon('check', 'ico ico-xs') ?></span>
        <div>
          <strong><?= $isCod ? 'Cash on Delivery (COD)' : ($order['payment_method'] === 'card' ? 'Card Payment' : 'UPI Instant Payment') ?> <span class="pill-gold-xs">Active selection</span></strong>
          <?php if ($isCod): ?>
            <p class="small muted">Pay conveniently upon arrival at your doorstep. We accept liquid currency as well as instant Bharat QR / UPI scans directly through the courier handheld terminal.</p>
            <div class="chip-row">
              <span class="chip static"><?= icon('cash', 'ico ico-xs') ?> Zero COD surcharge (Free)</span>
              <span class="chip static"><?= icon('qr', 'ico ico-xs') ?> UPI / PhonePe / GPay accepted</span>
              <span class="chip static"><?= icon('rupee', 'ico ico-xs') ?> Exact change encouraged</span>
            </div>
          <?php else: ?>
            <p class="small muted">Paid via UPI<?= $order['payment_ref'] ? ' • Ref ' . e($order['payment_ref']) : '' ?>. Nothing to pay at the door.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="panel-card">
      <h2 class="card-title sans"><?= icon('truck', 'ico') ?> Live Dispatch Tracker</h2>
      <p class="tiny muted">Real-time highway route telemetry from Marteru heritage stoves</p>
      <p class="eta-chip"><span class="caps tiny">Estimated arrival</span> <strong><?= e($slot[2]) ?></strong></p>
      <ol class="tracker">
        <?php foreach ($steps as $i => [$title, $text, $meta, $ico]):
            $state = $status === 'cancelled' ? ($i === 0 ? 'done' : 'todo') : ($i < $rank ? 'done' : ($i === $rank ? 'active' : 'todo'));
            if ($status === 'delivered') $state = 'done'; ?>
          <li class="tstep <?= $state ?>">
            <span class="tnode"><?= icon($state === 'done' ? 'check' : $ico, 'ico ico-xs') ?></span>
            <div class="tcard">
              <div class="row-between">
                <strong><?= $i + 1 ?>. <?= e($title) ?> <?php if ($state === 'active'): ?><span class="pill-amber sm">Active now</span><?php endif; ?></strong>
                <span class="tmeta <?= $i === 0 ? 'pill-amber sm' : '' ?>"><?= e($meta) ?></span>
              </div>
              <p><?= e($text) ?></p>
              <?php if ($i === 1 && $state === 'active'): ?>
                <p class="batch-line"><?= icon('receipt', 'ico ico-xs') ?> Batch No: KVA-<?= date('dm', strtotime($order['placed_at'] ?? 'now')) ?>-P2 • Simmer Temp: 104°C • Pure Desi Ghee</p>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
      <div class="desk-box">
        <span class="desk-ico"><?= icon('user') ?></span>
        <span><strong>Marteru Dispatch Desk</strong><small>Live operator on duty for order adjustments &amp; delivery notes</small></span>
        <a class="btn btn-green btn-sm" target="_blank" rel="noopener" href="<?= e($waOrderLink) ?>"><?= icon('whatsapp', 'ico ico-xs') ?> Send Order on WhatsApp</a>
      </div>
    </section>

    <div class="row-between order-links">
      <a class="btn btn-white" href="<?= e(url('invoice.php?no=' . urlencode($order['order_no']))) ?>" target="_blank"><?= icon('receipt', 'ico ico-sm') ?> Download Kitchen Thermal Invoice (PDF)</a>
      <a class="link-dark" href="<?= e(url('index.php#best-sellers')) ?>">Continue Sweet Shopping <?= icon('arrow', 'ico ico-xs') ?></a>
    </div>
  </div>

  <aside>
    <section class="panel-card">
      <div class="card-head"><h2 class="serif-lg m0"><?= icon('basket', 'ico') ?> Order Summary</h2><span class="pill-grey"><?= count($order['items']) ?> Items Selected</span></div>
      <div class="summary-items">
        <?php foreach ($order['items'] as $it): ?>
          <div class="sitem">
            <span class="sitem-img"><img src="<?= e(image_url($it['image'])) ?>" alt="" width="72" height="72"><em><?= e($it['variant_label']) ?></em></span>
            <div>
              <strong><?= e($it['name']) ?></strong>
              <span class="tiny gold strong"><?= e($it['highlight']) ?></span>
              <span class="tiny">Qty: <?= (int) $it['qty'] ?> • <span class="green-text">Foil Sealed Fresh</span></span>
            </div>
            <span class="sitem-price"><?= e(inr($it['line_total'])) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="bill boxed">
        <div class="row-between"><span>Items Subtotal (<?= count($order['items']) ?> boxes)</span><span><?= e(inr($order['subtotal'], true)) ?></span></div>
        <div class="row-between"><span>Express Heritage Highway Courier</span><span class="free caps tiny"><?= (float) $order['delivery_fee'] > 0 ? e(inr($order['delivery_fee'])) : 'Free (festive offer)' ?></span></div>
        <?php if ($isCod): ?><div class="row-between"><span>Cash on Delivery Handling Fee</span><span class="free caps tiny">Waived (₹0.00)</span></div><?php endif; ?>
        <div class="row-between"><span>FSSAI Quality &amp; Insulated Pack</span><span>Included</span></div>
        <div class="row-between bill-total"><strong><?= $isCod && $order['payment_status'] !== 'paid' ? 'Total Amount to Pay on Delivery' : 'Total Amount Paid' ?></strong><span class="price-serif big"><?= e(inr($order['total'], true)) ?></span></div>
      </div>
    </section>

    <section class="panel-card">
      <div class="card-head"><h2 class="card-title sans"><?= icon('pin', 'ico') ?> Delivery Address</h2><span class="pill-grey caps">Destination</span></div>
      <p><strong><?= e($order['recipient']) ?></strong> <span class="pill-grey"><?= e($order['address_label']) ?></span></p>
      <p class="small"><?= e($order['address_text']) ?></p>
      <p class="tiny"><?= icon('phone', 'ico ico-xs gold') ?> <?= e(format_mobile($order['phone'])) ?> <?php if ($user['email']): ?>&nbsp; <?= icon('mail', 'ico ico-xs gold') ?> <?= e($user['email']) ?><?php endif; ?></p>
      <div class="tip-box"><?= icon('clock', 'ico ico-xs gold') ?> <span><strong>Delivery Tip:</strong> You will receive a 4-digit OTP via SMS when the delivery executive is 10 minutes away. Show OTP only after verifying outer seal.</span></div>
    </section>

    <section class="guarantee-card"><span class="g-ico"><?= icon('shield') ?></span><span><strong class="serif-md">Godavari Pure Milk Guarantee</strong><small>Unadulterated cow milk, slow reduced for 4 hours. No added essence, starch, or chemicals.</small></span></section>

    <button type="button" class="btn btn-green btn-block btn-xl" disabled><?= icon('check-circle', 'ico ico-sm amber') ?> <?= $status === 'cancelled' ? 'Order Cancelled' : 'Order Confirmed' ?></button>
  </aside>
</div>

<?php if ($savouries): ?>
<section class="container upsell">
  <div class="row-between upsell-head">
    <div><span class="caps tiny gold strong">Godavari traditional treats</span><h2 class="serif m0">Add Hot Savouries to Your Next Order</h2></div>
    <a class="link-dark small strong" href="<?= e(url('index.php#savouries')) ?>">Explore All Godavari Savouries <?= icon('chevron-right', 'ico ico-xs') ?></a>
  </div>
  <div class="product-grid grid-compact">
    <?php foreach ($savouries as $p) product_card($p, 'savoury'); ?>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
