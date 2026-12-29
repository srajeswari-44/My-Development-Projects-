<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$order = find_order((string) ($_GET['no'] ?? ''), (int) $user['id']);
if (!$order || $order['status'] === 'pending_payment') {
    http_response_code(404);
    exit('Invoice not found.');
}
$taxable = round((float) $order['total'] / 1.05, 2);
$gst = round((float) $order['total'] - $taxable, 2);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Invoice <?= e($order['order_no']) ?> | <?= e(APP_NAME) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
<style>
  body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:#1d2a22;margin:0;background:#f4f1ec}
  .inv{max-width:760px;margin:32px auto;background:#fff;padding:40px;border-radius:12px}
  h1{font-family:'Playfair Display',Georgia,serif;color:#123d2a;margin:0 0 4px}
  .muted{color:#6d6a63;font-size:13px}.gold{color:#9c7a1c}
  .top{display:flex;justify-content:space-between;gap:24px;border-bottom:2px solid #b08d2b;padding-bottom:20px;margin-bottom:20px}
  table{width:100%;border-collapse:collapse;margin:20px 0}th,td{text-align:left;padding:10px 8px;border-bottom:1px solid #eee;font-size:14px}
  th{background:#f6f2ec;font-size:12px;text-transform:uppercase;letter-spacing:.04em}td.r,th.r{text-align:right}
  .tot td{font-weight:600}.grand td{font-size:17px;color:#123d2a;border-top:2px solid #123d2a}
  .actions{text-align:center;margin:20px}button{background:#123d2a;color:#fff;border:0;padding:12px 24px;border-radius:8px;font:inherit;cursor:pointer}
  @media print{body{background:#fff}.inv{margin:0;border-radius:0}.actions{display:none}}
</style>
</head>
<body>
<div class="actions"><button onclick="window.print()">Save as PDF / Print</button></div>
<div class="inv">
  <div class="top">
    <div>
      <h1><?= e(APP_NAME) ?></h1>
      <div class="muted">Sri Venkateswara's Kova House • Sri Bhaskara Complex, Opp. Sangamitra School, Maruteru, Velagaleru, AP 534122</div>
      <div class="muted">FSSAI Lic. <?= e(FSSAI_LICENSE) ?> • <?= e(SUPPORT_EMAIL) ?></div>
    </div>
    <div style="text-align:right">
      <strong class="gold">TAX INVOICE</strong><br>
      <span class="muted">#<?= e($order['order_no']) ?></span><br>
      <span class="muted"><?= e(date('d M Y, g:i A', strtotime($order['placed_at'] ?? $order['created_at']))) ?></span>
    </div>
  </div>
  <div><strong>Bill to:</strong> <?= e($order['recipient']) ?> (<?= e(format_mobile($order['phone'])) ?>)<br><span class="muted"><?= e($order['address_text']) ?></span></div>
  <table>
    <thead><tr><th>Item</th><th>Pack</th><th class="r">Qty</th><th class="r">Rate</th><th class="r">Amount</th></tr></thead>
    <tbody>
      <?php foreach ($order['items'] as $it): ?>
        <tr><td><?= e($it['name']) ?></td><td><?= e($it['variant_label']) ?></td><td class="r"><?= (int) $it['qty'] ?></td><td class="r"><?= e(inr($it['price'], true)) ?></td><td class="r"><?= e(inr($it['line_total'], true)) ?></td></tr>
      <?php endforeach; ?>
      <tr class="tot"><td colspan="4" class="r">Subtotal</td><td class="r"><?= e(inr($order['subtotal'], true)) ?></td></tr>
      <tr class="tot"><td colspan="4" class="r">Delivery</td><td class="r"><?= (float) $order['delivery_fee'] > 0 ? e(inr($order['delivery_fee'], true)) : 'FREE' ?></td></tr>
      <tr><td colspan="4" class="r muted">Taxable value (incl. above)</td><td class="r muted"><?= e(inr($taxable, true)) ?></td></tr>
      <tr><td colspan="4" class="r muted">GST @5% (included)</td><td class="r muted"><?= e(inr($gst, true)) ?></td></tr>
      <tr class="grand"><td colspan="4" class="r">Total</td><td class="r"><?= e(inr($order['total'], true)) ?></td></tr>
    </tbody>
  </table>
  <p class="muted">Payment: <?= $order['payment_method'] === 'cod' ? 'Cash on Delivery' . ($order['payment_status'] === 'paid' ? ' (collected)' : ' (due at delivery)') : 'UPI • Ref ' . e($order['payment_ref']) ?></p>
  <p class="muted">Thank you for choosing the Godavari heritage. Handcrafted since 2020.</p>
</div>
</body>
</html>
