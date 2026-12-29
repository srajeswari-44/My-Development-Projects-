<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();
$orders = user_orders((int) $user['id']);

$pageTitle = 'My Orders';
$bodyClass = 'page-orders';
require __DIR__ . '/includes/partials/header.php';
?>
<div class="container crumbs-row">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a> / <span>My Orders</span></nav>
</div>

<section class="container orders-page">
  <h1 class="serif">My Orders</h1>
  <p class="muted">Track live batches, download invoices and reorder your favourites.</p>

  <?php if (!$orders): ?>
    <div class="panel-card empty-state">
      <?= icon('basket', 'ico ico-lg gold') ?>
      <h2 class="serif-md">No orders yet</h2>
      <p class="muted">Your first kadai-fresh batch is a click away.</p>
      <a class="btn btn-green" href="<?= e(url('index.php#best-sellers')) ?>">Shop Sweets</a>
    </div>
  <?php else: ?>
    <div class="orders-list">
      <?php foreach ($orders as $o): ?>
        <a class="panel-card order-row" href="<?= e(url('order.php?no=' . urlencode($o['order_no']))) ?>">
          <span><strong>#<?= e($o['order_no']) ?></strong><small class="muted"><?= e(date('d M Y, g:i A', strtotime($o['placed_at'] ?? $o['created_at']))) ?></small></span>
          <span class="small"><?= (int) $o['item_count'] ?> item<?= $o['item_count'] == 1 ? '' : 's' ?> • <?= strtoupper(e($o['payment_method'] ?? '')) ?></span>
          <span class="status-pill status-<?= e($o['status']) ?>"><?= e(order_status_label($o['status'])) ?></span>
          <strong class="price-serif"><?= e(inr($o['total'])) ?></strong>
          <?= icon('chevron-right', 'ico ico-sm muted') ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/partials/footer.php'; ?>
