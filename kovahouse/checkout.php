<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

$items = cart_items();
if (!$items) {
    flash('notice', 'Your cart is empty. Add a few delicacies to check out.');
    redirect('index.php#best-sellers');
}
$totals    = cart_totals($items);
$addresses = user_addresses((int) $user['id']);
$selected  = $addresses[0] ?? null;
$wantId    = (int) ($_GET['address'] ?? 0);
foreach ($addresses as $a) {
    if ((int) $a['id'] === $wantId) { $selected = $a; break; }
}
$todayOpen = same_day_open();
[$dateMin, $dateMax] = delivery_date_range();
$today = date('Y-m-d');
$defaultSlot = $dateMin === $today ? 'evening' : 'morning';

$pageTitle   = 'Delivery & Address';
$activeNav   = 'sweets';
$bodyClass   = 'page-checkout';
$pageScripts = ['js/checkout.js'];
require __DIR__ . '/includes/partials/header.php';
?>

<div class="stepbar">
  <div class="container stepbar-inner">
    <div class="step current"><span class="step-num">1</span><span><strong>Delivery &amp; Address Details</strong><small>Fresh kadai batch allocation</small></span></div>
    <span class="step-line"></span>
    <div class="step"><span class="step-num">2</span><span>Payment &amp; Seal Confirmation</span></div>
    <span class="step-chip"><?= icon('truck', 'ico ico-sm') ?> Highway Express Courier Active</span>
  </div>
</div>

<div class="container checkout-grid">
  <div class="checkout-main">

    <section class="panel-card">
      <div class="card-head">
        <h2 class="card-title"><?= icon('pin', 'ico gold') ?> Saved Delivery Addresses</h2>
        <span class="tiny caps muted"><?= count($addresses) ?> profile<?= count($addresses) === 1 ? '' : 's' ?> available</span>
      </div>

      <div class="address-list" id="addressList" role="radiogroup" aria-label="Delivery address" data-field-group>
        <?php if (!$addresses): ?>
          <p class="empty-note">No saved addresses yet. Add where we should deliver your sweets.</p>
        <?php endif; ?>
        <?php foreach ($addresses as $i => $a): $dl = dispatch_label($a); $isSel = $selected && (int) $a['id'] === (int) $selected['id']; ?>
          <label class="address-card <?= $isSel ? 'selected' : '' ?>" data-map="<?= e(address_line($a)) ?>">
            <input type="radio" name="address" value="<?= (int) $a['id'] ?>" <?= $isSel ? 'checked' : '' ?>>
            <span class="radio-dot"><?= icon('check', 'ico ico-xs') ?></span>
            <span class="addr-body">
              <span class="addr-top">
                <strong><?= e($a['label']) ?><?= $a['area'] ? ' • ' . e($a['area']) : '' ?></strong>
                <?php if ($a['tag']): ?><span class="pill-tag <?= $a['tag'] === 'Primary' ? 'amber' : '' ?>"><?= e($a['tag']) ?></span><?php endif; ?>
                <span class="pill-dispatch <?= $dl[1] ?>"><?= e($dl[0]) ?></span>
              </span>
              <span class="addr-line"><?= e(address_line($a)) ?></span>
              <span class="addr-meta"><span><?= icon('user', 'ico ico-xs') ?> <?= e($a['recipient']) ?></span><span><?= icon('phone', 'ico ico-xs') ?> <?= e(format_mobile($a['phone'])) ?></span></span>
            </span>
          </label>
        <?php endforeach; ?>
      </div>

      <div class="addr-actions">
        <button type="button" class="btn btn-grey" id="addAddressBtn"><?= icon('pin', 'ico ico-sm') ?> + Add New Delivery Location</button>
        <button type="button" class="btn btn-ghost-gold" id="gpsBtn"><?= icon('target', 'ico ico-sm') ?> Locate Current GPS Pin</button>
      </div>

      <form class="address-form" id="addressForm" hidden novalidate>
        <div class="form-grid">
          <div><label class="field-label" for="afLabel">Save as</label>
            <select id="afLabel" name="label" class="input"><option>Home</option><option>Hometown</option><option>Office</option><option>Other</option></select></div>
          <div><label class="field-label" for="afArea">Area / Locality</label><input id="afArea" name="area" class="input" placeholder="KPHB Colony"></div>
          <div><label class="field-label" for="afRecipient">Recipient name *</label><input id="afRecipient" name="recipient" class="input" value="<?= e($user['name']) ?>" required></div>
          <div><label class="field-label" for="afPhone">Mobile *</label><input id="afPhone" name="phone" class="input" inputmode="numeric" maxlength="10" value="<?= e($user['mobile']) ?>" required></div>
          <div class="span-2"><label class="field-label" for="afLine1">Flat / House no., building, street *</label><input id="afLine1" name="line1" class="input" required></div>
          <div class="span-2"><label class="field-label" for="afLandmark">Landmark</label><input id="afLandmark" name="landmark" class="input" placeholder="Near Peddamma Temple Metro Station"></div>
          <div><label class="field-label" for="afCity">City *</label><input id="afCity" name="city" class="input" required></div>
          <div><label class="field-label" for="afState">State *</label>
            <select id="afState" name="state" class="input"><option>Telangana</option><option>Andhra Pradesh</option><option>Karnataka</option><option>Tamil Nadu</option><option>Maharashtra</option><option>Delhi</option><option>Other</option></select></div>
          <div><label class="field-label" for="afPincode">Pincode *</label><input id="afPincode" name="pincode" class="input" inputmode="numeric" maxlength="6" required></div>
          <div class="check-row"><label><input type="checkbox" name="is_default" value="1"> Make this my default address</label></div>
        </div>
        <p class="form-error" id="addressError" role="alert"></p>
        <div class="row-end gap-8">
          <button type="button" class="btn btn-white" id="cancelAddressBtn">Cancel</button>
          <button type="submit" class="btn btn-green">Save Address</button>
        </div>
      </form>

      <div class="map-box">
        <div class="map-head"><span class="caps tiny gold">Courier hub dispatch verification</span><span class="tiny">Nearest hub assigned at packing</span></div>
        <iframe id="mapFrame" title="Delivery location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=<?= e(rawurlencode($selected ? address_line($selected) : 'Hyderabad, Telangana')) ?>&amp;z=12&amp;output=embed"></iframe>
        <span class="map-pill"><span class="dot"></span> Climate Insulated Van Assigned</span>
      </div>
    </section>

    <section class="panel-card">
      <h2 class="card-title"><?= icon('clock', 'ico gold') ?> Choose Delivery Date &amp; Time</h2>
      <div class="date-pick">
        <label class="field-label" for="deliveryDate">Delivery date *</label>
        <input type="date" id="deliveryDate" name="delivery_date" class="input" required
               value="<?= e($dateMin) ?>" min="<?= e($dateMin) ?>" max="<?= e($dateMax) ?>" data-today="<?= e($today) ?>">
        <p class="small muted" id="dateNote">You can choose any date up to <?= DELIVERY_MAX_DAYS_AHEAD ?> days ahead.</p>
      </div>
      <div class="slot-grid" id="slotGrid" role="radiogroup" aria-label="Delivery time" data-field-group>
        <label class="slot-card <?= $defaultSlot === 'morning' ? 'selected' : 'disabled' ?>" data-slot="morning">
          <input type="radio" name="slot" value="morning" <?= $defaultSlot === 'morning' ? 'checked' : 'disabled' ?>>
          <span class="slot-top"><strong>Morning</strong><span class="radio-ring"></span></span>
          <span class="slot-time">7:00 AM – 10:00 AM</span>
          <span class="small muted" data-slot-note>Prepared fresh at dawn using early morning buffalo milk delivery.</span>
        </label>
        <label class="slot-card <?= $defaultSlot === 'evening' ? 'selected' : '' ?>" data-slot="evening">
          <input type="radio" name="slot" value="evening" <?= $defaultSlot === 'evening' ? 'checked' : '' ?>>
          <span class="slot-top"><strong>Evening</strong><span class="radio-ring"></span></span>
          <span class="slot-time">5:00 PM – 8:00 PM</span>
          <span class="small muted">Dispatched directly from the afternoon slow-simmered whole milk batch.</span>
        </label>
      </div>
    </section>

    <section class="panel-card">
      <div class="card-head">
        <h2 class="card-title"><?= icon('pot', 'ico gold') ?> Halwai Special Instructions</h2>
        <span class="tiny muted">Optional</span>
      </div>
      <textarea id="instructions" class="input textarea" maxlength="500" placeholder="Pack in airtight aroma-sealed tin for travel across states."></textarea>
      <div class="chip-row">
        <button type="button" class="chip" data-chip="Airtight tin casing">Airtight Tin Casing</button>
        <button type="button" class="chip" data-chip="Separate gifting bags">Separate Gifting Bags</button>
        <button type="button" class="chip" data-chip="Low sugar notes">Low Sugar Notes</button>
      </div>
    </section>
  </div>

  <aside class="checkout-side">
    <section class="panel-card">
      <div class="card-head">
        <h2 class="card-title serif-lg">Cart Items (<?= $totals['lines'] ?>)</h2>
        <button type="button" class="link-gold" data-open="cartPanel">Edit Cart</button>
      </div>
      <div class="summary-items">
        <?php foreach ($items as $it): ?>
          <div class="sitem">
            <img src="<?= e(image_url($it['image'])) ?>" alt="" width="64" height="64">
            <div>
              <strong><?= e($it['name']) ?></strong>
              <span class="small muted">Pack: <?= e($it['variant_label']) ?> • Qty <?= (int) $it['qty'] ?></span>
              <?php if ($it['highlight']): ?><span class="pill-soft"><?= e($it['highlight']) ?></span><?php endif; ?>
            </div>
            <span class="sitem-price"><?= e(inr($it['line_total'])) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="bill">
        <p class="caps tiny strong">Bill Details</p>
        <div class="row-between"><span>Item Total</span><span><?= e(inr($totals['subtotal'])) ?></span></div>
        <div class="row-between"><span>Highway Climate Thermocool Pack <?= icon('clock', 'ico ico-xs gold') ?></span><span class="free">FREE</span></div>
        <div class="row-between"><span>Fresh Transit Express Delivery</span>
          <span><?php if ($totals['free_delivery']): ?><s class="muted"><?= e(inr(DELIVERY_FEE)) ?></s> <span class="free">FREE</span><?php else: ?><?= e(inr($totals['delivery_fee'])) ?><?php endif; ?></span></div>
        <div class="row-between bill-total">
          <span><strong>Total Payable</strong><small>Inclusive of all fresh food taxes</small></span>
          <span class="price-serif big"><?= e(inr($totals['total'])) ?></span>
        </div>
      </div>

      <div class="save-banner"><?= icon('gift', 'ico ico-sm') ?>
        <?php if ($totals['free_delivery']): ?>
          You saved <?= e(inr($totals['saved'])) ?> on courier charges &amp; protective packaging with this order!
        <?php else: ?>
          Add <?= e(inr($totals['to_free'])) ?> more to unlock free express delivery.
        <?php endif; ?>
      </div>

      <button type="button" class="btn btn-green btn-block btn-lg" id="toPaymentBtn">Proceed to Payment Selection <?= icon('arrow', 'ico ico-sm') ?></button>
      <p class="form-error center" id="checkoutError" role="alert"></p>
      <p class="trust-line tiny"><span><?= icon('lock', 'ico ico-xs') ?> 256-Bit Encrypted</span><span><?= icon('shield', 'ico ico-xs') ?> 100% Transit Safe</span></p>
    </section>

    <section class="promise-card">
      <p class="caps tiny gold center strong">Our Generational Heritage Promise</p>
      <div class="promise-grid">
        <div><?= icon('drop') ?><strong>100% Pure Milk</strong><span>Buffalo &amp; Cow Ghee</span></div>
        <div><?= icon('hourglass') ?><strong>Zero Preservatives</strong><span>Naturally Made Daily</span></div>
        <div><?= icon('pot') ?><strong>Kadai Fresh</strong><span>Same Day Dispatch</span></div>
      </div>
    </section>
  </aside>
</div>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
