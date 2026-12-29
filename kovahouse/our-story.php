<?php
require __DIR__ . '/includes/bootstrap.php';
$storyReviews  = testimonials('story');
$storyBranches = branches();
// Story page reads west-to-east: village → delta → city (flagship first, city branches last).
usort($storyBranches, fn($a, $b) => [stripos($a['story_title'], 'Hyderabad') !== false, $a['sort_order']] <=> [stripos($b['story_title'], 'Hyderabad') !== false, $b['sort_order']]);

$pageTitle = 'Our Story';
$activeNav = 'story';
$bodyClass = 'page-story';
require __DIR__ . '/includes/partials/header.php';
?>

<section class="container story-hero">
  <div>
    <span class="pill-amber"><?= icon('seal', 'ico ico-xs') ?> Since 2020 • Traditional Godavari sweet craft</span>
    <h1 class="serif">The Living Heritage of Marteru Vari Palakova</h1>
    <p>Founded by <strong>Munesh Balam</strong> in the verdant river lands of West Godavari, Sri Venkateswara's Kova House continues the sacred art of slow-simmered pure delta milk, native cow ghee, and heirloom unrefined palm jaggery.</p>
    <div class="row-start gap-12">
      <a class="btn btn-green" href="#chronicle">Read The Chronicle <?= icon('arrow-down', 'ico ico-sm') ?></a>
      <span class="chip static gold-chip"><?= icon('seal', 'ico ico-xs') ?> Preservative Free • 100% Buffalo &amp; Cow Milk</span>
    </div>
  </div>
  <figure class="story-hero-img">
    <img src="<?= e(asset('images/story-hero-kova.jpg')) ?>" alt="Fresh thumb-pressed bellam kova on a plate over a banana leaf" width="1000" height="750">
    <figcaption><span class="seal-ico"><?= icon('check-circle', 'ico ico-sm') ?></span><span><strong>Sri Venkateswara's Seal</strong><small>Certified pure artisanal brass &amp; iron cauldron cookery</small></span></figcaption>
  </figure>
</section>

<section class="story-band" id="chronicle">
  <div class="container origin-grid">
    <figure class="origin-img">
      <img src="<?= e(asset('images/story-origin-kadai.jpg')) ?>" alt="Milk slow-simmering in a heavy iron kadai over a woodfire hearth" loading="lazy" width="1000" height="750">
      <span class="img-tag">Old bus stand, Marteru (2020)</span>
    </figure>
    <div>
      <span class="caps tiny gold strong">Our origins</span>
      <h2 class="serif">How Munesh Balam Began at Marteru Old Bus Stand</h2>
      <p>In 2020, beside the pilgrimage corridor to the ancient Sri Someswara Swamy Temple in Marteru, Munesh Balam set up a modest brick-and-mortar woodfire hearth. His creed was simple yet unyielding: pure delta milk boiled down to its golden essence, without quickeners, wheat flour fillers, or chemical refined sugars.</p>
      <p>Travelers along the Godavari district trails halted their bullock carts and village buses solely for the scent of simmering kova perfumed with green cardamom. What began as a single iron vessel today stands as an enduring Andhra icon of purity.</p>
      <blockquote class="founder-quote"><span class="q">99</span>"True Kova cannot be rushed. It asks for the pure sweetness of grass-fed Godavari cattle and the patient devotion of an iron pan."<cite>— Munesh Balam, Founder</cite></blockquote>
    </div>
  </div>
</section>

<section class="container process">
  <header class="section-head"><span class="caps tiny gold strong">Artisanal process</span><h2 class="serif">The Sacred 4-Hour Kadai Method</h2><p class="muted">Every single batch is cooked without shortcuts, adhering to time-honoured, hand-turned Godavari craftsmanship.</p></header>
  <ol class="process-grid">
    <li><span class="step-box">01</span><h3 class="serif-md">Dawn Milk Procurement</h3><p>Fresh unadulterated whole milk gathered at 5:00 AM from pastoral delta dairy farmers grazing grass-fed buffaloes along the Godavari river basin.</p></li>
    <li><span class="step-box">02</span><h3 class="serif-md">4-Hour Woodfire Churn</h3><p>Continuous hand-stirring in heavy cast iron kadais over controlled wood embers until 10 liters of milk reduce into dense, amber solid mawa.</p></li>
    <li><span class="step-box">03</span><h3 class="serif-md">Organic Palm Jaggery</h3><p>Infusion of unbleached Natu Bellam (country jaggery) and freshly ground Malabar cardamom, bestowing its distinct caramelized earthiness.</p></li>
    <li><span class="step-box">04</span><h3 class="serif-md">Iconic Dimple Press</h3><p>Each warm portion is individually hand-molded and thumb-pressed into the signature concave medallion shape, then hermetically packed for freshness.</p></li>
  </ol>
</section>

<section class="story-band grey">
  <div class="container">
    <div class="row-between pillars-head">
      <div><span class="caps tiny gold strong">The purity oath</span><h2 class="serif m0">Pillars of Godavari Confectionery</h2></div>
      <span class="fssai-pill"><?= icon('shield', 'ico ico-xs') ?> FSSAI License: <?= e(FSSAI_LICENSE) ?></span>
    </div>
    <div class="pillar-grid">
      <div><?= icon('drop', 'ico ico-lg gold') ?><h3 class="serif-md">Zero Starch or Milk Powder</h3><p>Never reconstituted or cut with artificial fats. Only 100% thick, pure river-delta bovine milk.</p></div>
      <div><?= icon('pot', 'ico ico-lg gold') ?><h3 class="serif-md">Cast Iron Kadai Enrichment</h3><p>Traditional heavy-gauge vessels imbue every kova disc with natural iron goodness and deeper flavor depth.</p></div>
      <div><?= icon('truck', 'ico ico-lg gold') ?><h3 class="serif-md">Daily Highway Dispatch</h3><p>Dispatched straight from Marteru stoves to Hyderabad, Vijayawada, and Bengaluru within 24 hours.</p></div>
      <div><?= icon('lab', 'ico ico-lg gold') ?><h3 class="serif-md">Daily Kitchen Laboratory Tests</h3><p>Rigorous daily dairy fat &amp; bacteriological checks ensuring unblemished festival and temple safety.</p></div>
    </div>
  </div>
</section>

<section class="container geography">
  <span class="caps tiny gold strong">Sacred geography</span>
  <h2 class="serif">From Someswara Temple Road to Hyderabad</h2>
  <p class="muted">Tracing our journey from Marteru to Hyderabad while keeping the beating heart of our recipes firmly rooted in Marteru village.</p>
  <div class="geo-grid">
    <?php foreach ($storyBranches as $b): ?>
      <article class="geo-card">
        <img src="<?= e(image_url($b['story_image'])) ?>" alt="<?= e($b['story_title']) ?>" loading="lazy" width="500" height="280">
        <div>
          <span class="caps tiny gold strong"><?= e($b['story_label']) ?></span>
          <h3 class="serif-md"><?= e($b['story_title']) ?></h3>
          <p class="small muted"><?= e($b['story_text']) ?></p>
          <p class="tiny strong"><?= icon('clock', 'ico ico-xs gold') ?> Open Daily: <?= e($b['timings']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="photo-credits">Photos via Wikimedia Commons: iron kadai on woodfire by Raman Deep (CC BY-SA 4.0); KPHB Colony metro station by Batthini Vinay Kumar Goud (CC BY-SA 4.0); Someswara Swamy temple by Adityamadhav83 (CC BY-SA 3.0); Godavari bridge by Godavariguy (CC0).</p>
</section>

<?php if ($storyReviews): ?>
<section class="story-band">
  <div class="container">
    <header class="section-head"><span class="caps tiny gold strong">Devoted voices</span><h2 class="serif">Generations of Sacred Trust</h2></header>
    <div class="testimonial-grid">
      <?php foreach ($storyReviews as $t): ?>
        <figure class="tcard story">
          <blockquote>"<?= e($t['quote']) ?>"</blockquote>
          <figcaption><span class="t-initials"><?= e(initials($t['name'])) ?></span><span><strong><?= e($t['name']) ?></strong><small><?= e($t['meta']) ?></small></span></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta-band">
  <div class="container center">
    <span class="caps tiny amber strong">Unchanged generational purity</span>
    <h2 class="serif">Taste Unchanged Godavari Tradition</h2>
    <p>Experience slow-simmered whole milk kova made fresh daily in cast-iron pans. Delivered safely in sealed packaging to your home.</p>
    <div class="cta-actions">
      <a class="btn btn-amber" href="<?= e(url('index.php#best-sellers')) ?>"><?= icon('basket', 'ico ico-sm') ?> Explore Fresh Kadai Sweets</a>
      <a class="btn btn-outline-light" href="<?= e(whatsapp_link('Hello Master Halwai Desk')) ?>" target="_blank" rel="noopener"><?= icon('phone', 'ico ico-sm') ?> Connect with Master Halwai Desk (<?= e(SUPPORT_PHONE) ?>)</a>
    </div>
    <p class="cta-foot"><span><?= icon('check-circle', 'ico ico-xs') ?> Fresh Dispatch from Marteru Stoves</span><span><?= icon('check-circle', 'ico ico-xs') ?> Wedding &amp; Bulk Gifting Desk: <?= e(SUPPORT_EMAIL) ?></span><span><?= icon('check-circle', 'ico ico-xs') ?> FSSAI Lic: <?= e(FSSAI_LICENSE) ?></span></p>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
