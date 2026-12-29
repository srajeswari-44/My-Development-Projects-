<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/partials/product-card.php';

$sections     = catalog_sections();
$homeReviews  = testimonials('home');
$homeBranches = branches();

$pageTitle = 'Authentic Godavari Palakova';
$activeNav = 'sweets';
$bodyClass = 'page-home';
require __DIR__ . '/includes/partials/header.php';
?>

<section class="hero container">
  <div class="hero-card">
    <img class="hero-bg" src="<?= e(url('assets/images/hero-bg.jpg')) ?>" alt="A plate of golden Marteru palakova on a banana leaf" width="1600" height="900" fetchpriority="high">
    <div class="hero-copy">
      <div class="hero-brand">
        <p class="hero-kicker">Marteru Vari</p>
        <h1 class="hero-script">Palakova <?= icon('leaf', 'ico hero-leaf') ?></h1>
        <p class="hero-tag">Traditional Taste <span>•</span> Pure Goodness</p>
      </div>
      <p class="hero-sub">The Authentic Taste of</p>
      <p class="hero-script hero-script-green">Pure Kova</p>
      <p class="hero-text">Made with love, tradition and pure milk. Every bite is a taste of happiness!</p>
      <ul class="hero-points">
        <li><span><?= icon('milk') ?></span>Pure<br>Milk</li>
        <li><span><?= icon('leaf') ?></span>No Added<br>Chemicals</li>
        <li><span><?= icon('flask') ?></span>No<br>Preservatives</li>
        <li><span><?= icon('heart') ?></span>Rich in<br>Nutrition</li>
      </ul>
      <a href="#best-sellers" class="btn btn-green btn-pill">Taste the Tradition <?= icon('arrow', 'ico ico-sm') ?></a>
    </div>
  </div>
  <div class="hero-strip">
    <span><?= icon('hand', 'ico ico-sm') ?> Handcrafted fresh daily</span>
    <span><?= icon('drop', 'ico ico-sm') ?> Pure buffalo milk &amp; Godavari bilona ghee</span>
    <span><?= icon('shield', 'ico ico-sm') ?> Zero preservatives &amp; chemicals</span>
    <span><?= icon('truck', 'ico ico-sm') ?> Pan-India climate-safe express delivery</span>
  </div>
</section>

<?php foreach ($sections as $sec):
    if (!$sec['products']) continue;
    $style = $sec['display_style'];
    $anchor = $sec['slug'] === 'hampers' ? 'hampers' : $sec['slug'];
?>
  <section class="shop-section section-<?= e($style) ?>" id="<?= e($anchor) ?>">
    <div class="container">
      <header class="section-head">
        <h2 class="section-title"><?= e($sec['name']) ?></h2>
        <p class="section-sub"><?= e($sec['subtitle']) ?></p>
      </header>
      <div class="product-grid grid-<?= e($style) ?>">
        <?php foreach ($sec['products'] as $p) product_card($p, $style); ?>
      </div>
    </div>
  </section>
<?php endforeach; ?>

<section class="indulgence">
  <div class="container">
    <header class="section-head">
      <h2 class="section-title">Responsible Indulgence</h2>
      <p class="section-quote">"Every gram crafted at Marteru preserves the pure milk traditions passed down by Munesh Balam since 2020. No adulteration, no compromise."</p>
    </header>
    <div class="indulgence-grid">
      <div><span class="round-icon"><?= icon('drop') ?></span><h3>100% Buffalo Milk</h3><p>Direct from pasture-fed Godavari delta cattle every sunrise.</p></div>
      <div><span class="round-icon"><?= icon('flame') ?></span><h3>Slow Brass Kadais</h3><p>Four hours of slow boiling with continuous wooden ladling.</p></div>
      <div><span class="round-icon"><?= icon('flask') ?></span><h3>Zero Palm Oil</h3><p>Only authentic cold-pressed oils and pure bilona butter.</p></div>
      <div><span class="round-icon"><?= icon('shield') ?></span><h3>Vacuum Sealed</h3><p>Preserving kitchen warmth and crispness without preservatives.</p></div>
    </div>
  </div>
</section>

<?php if ($homeReviews): ?>
<section class="testimonials">
  <div class="container">
    <header class="section-head">
      <h2 class="section-title">Testimonials</h2>
      <p class="section-sub">Hear what our Telugu patrons have to say</p>
    </header>
    <div class="testimonial-grid">
      <?php foreach ($homeReviews as $t): ?>
        <figure class="tcard">
          <span class="tquote" aria-hidden="true">“</span>
          <blockquote>"<?= e($t['quote']) ?>"</blockquote>
          <div class="stars" aria-label="5 out of 5"><?= str_repeat(icon('star', 'ico ico-xs'), 5) ?></div>
          <figcaption><strong><?= e($t['name']) ?></strong><span><?= e($t['meta']) ?></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="branches" id="branches">
  <div class="container">
    <header class="section-head">
      <h2 class="section-title">Our Three Flagship Counters</h2>
      <p class="section-sub">Visit for fresh hot kadai kova at 10:00 AM &amp; 5:00 PM</p>
    </header>
    <div class="branch-grid">
      <?php foreach ($homeBranches as $b): ?>
        <article class="branch-card<?= $b['badge'] ? ' is-flagship' : '' ?>">
          <span class="branch-emblem"><img src="<?= e(asset('images/emblem-' . $b['icon'] . '.jpg')) ?>" alt="<?= e($b['name']) ?> landmark" width="120" height="120" loading="lazy"></span>
          <?php if ($b['badge']): ?><span class="branch-badge"><?= e($b['badge']) ?></span><?php endif; ?>
          <h3><?= e($b['name']) ?></h3>
          <p class="branch-sub"><?= e($b['subtitle']) ?></p>
          <p class="branch-addr"><?= e($b['address']) ?></p>
          <p class="branch-contact"><strong>Phone &amp; WhatsApp:</strong> <a href="tel:+<?= e(WHATSAPP_NUMBER) ?>"><?= e(WHATSAPP_DISPLAY) ?></a><br><strong>Timings:</strong> <?= e($b['timings']) ?></p>
          <div class="branch-actions">
            <a class="btn btn-green btn-sm" href="<?= e(whatsapp_link('Hello ' . $b['name'] . ' counter!')) ?>" target="_blank" rel="noopener">
              <?= icon('whatsapp', 'ico ico-sm') ?> WhatsApp
            </a>
            <a class="btn btn-white btn-sm" href="<?= e(branch_maps_url($b)) ?>" target="_blank" rel="noopener">
              <?= icon('pin', 'ico ico-sm') ?> Location
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="photo-credits center">Landmark photos via Wikimedia Commons: Godavari Arch Bridge by Tatiraju.rishabh (CC BY-SA 3.0); Charminar by Joydeep (CC BY-SA 3.0); Someswara Swamy Temple, Bhimavaram by Lalitha096 (CC BY-SA 4.0).</p>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
