<?php
require __DIR__ . '/includes/bootstrap.php';
$user = current_user();

$pageTitle   = 'Contact Us';
$activeNav   = 'contact';
$bodyClass   = 'page-contact';
$pageScripts = ['js/contact.js'];
require __DIR__ . '/includes/partials/header.php';
?>

<div class="container crumbs-row">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url('index.php')) ?>">Home</a> / <span>Contact Us</span></nav>
  <span class="gold small strong"><?= icon('seal', 'ico ico-xs') ?> Heritage Sweetmakers • Founded by Munesh Balam</span>
</div>

<div class="container">
  <section class="contact-hero">
    <div class="ch-copy">
      <span class="pill-amber"><?= icon('truck', 'ico ico-xs') ?> Express mithai parcels across India</span>
      <h1 class="serif">Get in Touch with Sri Venkateswara's Kova House</h1>
      <p>Have questions about bulk orders, wedding gifting thalis, or highway courier dispatches? Our master halwai desk is here to assist you with authentic Godavari sweetness.</p>
      <p class="ch-meta"><span><?= icon('clock', 'ico ico-sm amber') ?> Average response time: &lt; 2 hours</span><span><?= icon('shield', 'ico ico-sm amber') ?> FSSAI License: <?= e(FSSAI_LICENSE) ?></span></p>
    </div>
    <div class="ch-side">
      <div class="ch-tile"><span class="caps tiny amber strong">Fast dispatch counter <?= icon('bolt', 'ico ico-xs') ?></span><p>Same-day fresh batch packing for Hyderabad, Vijayawada, Vizag &amp; Godavari routes.</p></div>
      <div class="ch-tile"><span class="caps tiny amber strong">Direct WhatsApp chat <?= icon('chat', 'ico ico-xs') ?></span><p>Instant quote generator for marriage orders above 15kg with custom gift boxes.</p></div>
    </div>
  </section>

  <section class="contact-cards">
    <article class="ccard">
      <span class="ccard-tag amber"><?= icon('phone', 'ico ico-xs') ?> Direct helpline &amp; WhatsApp</span>
      <span class="caps tiny muted">Immediate assistance</span>
      <h3 class="serif"><?= e(SUPPORT_PHONE) ?></h3>
      <p class="small muted">Spoken support: Telugu, English &amp; Hindi. Daily 6:30 AM – 10:00 PM IST.</p>
      <a class="btn btn-green btn-block btn-sm" href="<?= e(whatsapp_link('Hello, I have an inquiry.')) ?>" target="_blank" rel="noopener"><?= icon('chat', 'ico ico-xs') ?> Direct WhatsApp Chat</a>
      <a class="btn btn-grey btn-block btn-sm" href="tel:<?= e(preg_replace('/\s/', '', SUPPORT_PHONE)) ?>"><?= icon('phone', 'ico ico-xs') ?> Call Desk Now</a>
    </article>
    <article class="ccard">
      <span class="ccard-tag amber"><?= icon('mail', 'ico ico-xs') ?> Official inquiries &amp; bulk</span>
      <span class="caps tiny muted">Corporate &amp; export desks</span>
      <h3 class="ccard-email"><?= e(SUPPORT_EMAIL) ?></h3>
      <p class="tiny gold strong"><?= icon('clock', 'ico ico-xs') ?> Guaranteed reply within 2 hours</p>
      <p class="small muted">Send bulk requirements, purchase orders, and temple prasad delivery schedules.</p>
      <a class="btn btn-green btn-block btn-sm" href="mailto:<?= e(SUPPORT_EMAIL) ?>"><?= icon('arrow', 'ico ico-xs') ?> Compose Mail</a>
      <button type="button" class="btn btn-grey btn-block btn-sm" data-copy="<?= e(SUPPORT_EMAIL) ?>"><?= icon('receipt', 'ico ico-xs') ?> Copy Email Address</button>
    </article>
    <article class="ccard">
      <span class="ccard-tag grey"><?= icon('pot', 'ico ico-xs') ?> Master kitchen &amp; flagship</span>
      <span class="caps tiny muted">Marteru heritage unit</span>
      <h3 class="serif-md">Sri Bhaskara Complex</h3>
      <p class="small muted">Maruteru, Velagaleru, Andhra Pradesh - 534122</p>
      <p class="small gold">Landmark: Opposite Sangamitra School</p>
      <span class="timing-chip">Counter Timings <strong>6:30 AM – 10:00 PM</strong></span>
      <a class="btn btn-grey btn-block btn-sm" target="_blank" rel="noopener" href="<?= e(MARTERU_MAPS_URL) ?>"><?= icon('arrow', 'ico ico-xs') ?> Directions via Maps</a>
    </article>
    <article class="ccard">
      <span class="ccard-tag grey"><?= icon('sparkle', 'ico ico-xs') ?> Capital region hub</span>
      <span class="caps tiny muted">Hyderabad &amp; regional hub</span>
      <h3 class="serif-md">KPHB Kova House</h3>
      <p class="small muted">926, Kukatpally Housing Board Colony, KPHB Phase 2<br>Kukatpally, Hyderabad, Telangana - 500072</p>
      <p class="small gold">Landmark: Near KPHB Temple Bus Stop</p>
      <span class="timing-chip">Daily Store Hours <strong>9:00 AM – 10:30 PM</strong></span>
      <a class="btn btn-grey btn-block btn-sm" target="_blank" rel="noopener" href="<?= e(branch_maps_url(['address' => '926, Near KPHB Temple Bus Stop, KPHB Phase 2, Kukatpally, Hyderabad, Telangana - 500072'])) ?>"><?= icon('target', 'ico ico-xs') ?> Locate KPHB Kova House</a>
    </article>
    <?php foreach (branches() as $bb): if ($bb['name'] !== 'Bhimavaram') continue; ?>
    <article class="ccard">
      <span class="ccard-tag grey"><?= icon('pin', 'ico ico-xs') ?> Godavari delta counter</span>
      <span class="caps tiny muted">Bhimavaram branch</span>
      <h3 class="serif-md">Bhimavaram Kova House</h3>
      <p class="small muted"><?= e($bb['address']) ?></p>
      <p class="small gold">Landmark: Opposite Vijetha supermarket</p>
      <span class="timing-chip">Counter Timings <strong><?= e(str_replace(' - ', ' – ', $bb['timings'])) ?></strong></span>
      <a class="btn btn-grey btn-block btn-sm" target="_blank" rel="noopener" href="<?= e(branch_maps_url($bb)) ?>"><?= icon('arrow', 'ico ico-xs') ?> Directions via Maps</a>
    </article>
    <?php endforeach; ?>
  </section>
</div>

<section class="container inquiry-grid">
  <form class="panel-card inquiry-form" id="inquiryForm" novalidate>
    <span class="caps tiny gold strong"><?= icon('edit', 'ico ico-xs') ?> Artisanal inquiry desk</span>
    <h2 class="serif">Send a Bulk Order or Gifting Message</h2>
    <p class="muted">Every package is freshly handmade from simmered whole milk without chemical starch or thickeners. Fill the inquiry form and our family team will confirm delivery dates and custom packaging.</p>
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="form-grid">
      <div><label class="field-label" for="cfName">Your Full Name *</label><input id="cfName" name="name" class="input" placeholder="e.g., K. Venkata Rao" value="<?= e($user['name'] ?? '') ?>" required></div>
      <div><label class="field-label" for="cfMobile">Mobile Number (WhatsApp) *</label><div class="phone-input"><span>+91</span><input id="cfMobile" name="mobile" inputmode="numeric" maxlength="10" placeholder="10-digit mobile number" value="<?= e($user['mobile'] ?? '') ?>" required></div></div>
      <div><label class="field-label" for="cfEmail">Email Address *</label><input id="cfEmail" name="email" type="email" class="input" placeholder="you@example.com" value="<?= e($user['email'] ?? '') ?>" required></div>
      <div><label class="field-label" for="cfType">Inquiry Type *</label>
        <select id="cfType" name="inquiry_type" class="input">
          <option>Wedding Mithai Gifting (Thalis &amp; Hampers)</option>
          <option>Corporate / Festival Gifting</option>
          <option>Temple Prasadam Orders</option>
          <option>Bulk Order (Export / Courier)</option>
          <option>Feedback or Order Support</option>
        </select></div>
      <fieldset class="span-2 qty-set">
        <legend class="field-label">Estimated Sweet Quantity (Optional)</legend>
        <label class="radio-pill"><input type="radio" name="quantity" value="2kg – 5kg (Family Celebrations)"> 2kg – 5kg (Family Celebrations)</label>
        <label class="radio-pill"><input type="radio" name="quantity" value="10kg – 25kg (Wedding &amp; Engagements)" checked> 10kg – 25kg (Wedding &amp; Engagements)</label>
        <label class="radio-pill"><input type="radio" name="quantity" value="50kg+ (Corporate / Mega Events)"> 50kg+ (Corporate / Mega Events)</label>
      </fieldset>
      <div class="span-2"><label class="field-label" for="cfMsg">Your Message or Custom Packaging Needs *</label>
        <textarea id="cfMsg" name="message" class="input textarea" placeholder="Mention preferred delivery date, destination pincode, special tin packing requirements, or specific sweet variants (e.g., Pure Kova, Bellam Kova, Bandar Laddu)..." required></textarea></div>
    </div>
    <p class="form-error" id="inquiryError" role="alert"></p>
    <p class="form-success" id="inquiryOk" role="status"></p>
    <button type="submit" class="btn btn-green btn-lg">Send Inquiry to Munesh Balam Desk <?= icon('arrow', 'ico ico-sm') ?></button>
  </form>

  <div class="inquiry-side">
    <figure class="photo-card">
      <img src="<?= e(url('assets/images/kitchen-kadai.jpg')) ?>" alt="Fresh palakova plated beside the woodfire kitchen" loading="lazy" width="700" height="440">
      <figcaption>
        <span class="caps tiny gold strong"><?= icon('shield', 'ico ico-xs') ?> Unadulterated tradition</span>
        <h3 class="serif-md">Every Batch Crafted in Marteru</h3>
        <p class="small muted">Unlike industrial commercial kova made using milk powder, our authentic Marteru Palakova is prepared by continuous 3-hour woodfire churning of whole buffaloes' milk and organic cane sugar.</p>
      </figcaption>
    </figure>
    <div class="wa-card">
      <div class="row-between"><strong><?= icon('chat', 'ico ico-sm amber') ?> Need Instant Confirmation?</strong><span class="pill-amber sm">Online now</span></div>
      <p class="small">For urgent festival boxes, same-day highway courier dispatch, or emergency wedding tray additions, ping us directly on WhatsApp.</p>
      <a class="btn btn-amber btn-sm" target="_blank" rel="noopener" href="<?= e(whatsapp_link('Urgent order inquiry')) ?>"><?= icon('arrow', 'ico ico-xs') ?> WhatsApp: <?= e(SUPPORT_PHONE) ?></a>
    </div>
    <div class="network-card">
      <strong><?= icon('truck', 'ico ico-sm gold') ?> Express Delivery Network</strong>
      <p class="small muted">We deliver fresh sweets within 24 hours to Hyderabad, Vijayawada, Rajahmundry, Kakinada, and Visakhapatnam. Guaranteed air express packaging for Bangalore, Chennai, Mumbai, and Delhi within 48 hours.</p>
    </div>
  </div>
</section>

<section class="promise-band">
  <div class="container">
    <header class="section-head"><span class="caps tiny gold strong">Purity guarantees</span><h2 class="serif">The Godavari Dairy Craft Promise</h2></header>
    <div class="promise-cards">
      <div><span class="sq-icon"><?= icon('drop') ?></span><span><strong>100% Pure Buffalo Milk</strong><small>Sourced fresh daily from local canal-fed Godavari delta dairy farmers. High natural cream content without artificial fat additions.</small></span></div>
      <div><span class="sq-icon"><?= icon('hourglass') ?></span><span><strong>Zero Chemical Preservatives</strong><small>No sorbates, synthetic essences, or starch extenders. Prepared with classic hand-pressed texture that melts naturally.</small></span></div>
      <div><span class="sq-icon"><?= icon('thermo') ?></span><span><strong>Temperature-Controlled Foil Seal</strong><small>Triple-layered barrier pouches with food-grade foil retain rich caramelized aromas and ensure up to 15 days shelf life naturally.</small></span></div>
    </div>
  </div>
</section>

<section class="container find-us">
  <div class="row-between find-head">
    <div><span class="caps tiny gold strong">Heritage locations</span><h2 class="serif m0">Find Our Master Kitchen in Marteru</h2></div>
    <p class="small muted">Visitors traveling on the Tadepalligudem – Palakollu highway frequently stop at our traditional counter for freshly baked warm palakova batches.</p>
  </div>
  <div class="map-large">
    <iframe title="Map of Marteru" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= MARTERU_LAT ?>,<?= MARTERU_LNG ?>+(Kova+House+Marteru+Palakova)&amp;z=16&amp;output=embed"></iframe>
    <div class="map-card"><span><strong>Sri Venkateswara's Kova House</strong><small>Sri Bhaskara Complex, Opp. Sangamitra School, Maruteru - 534122</small></span>
      <a class="btn btn-green btn-xs" target="_blank" rel="noopener" href="<?= e(MARTERU_MAPS_URL) ?>">Open GPS</a></div>
  </div>
</section>

<?php require __DIR__ . '/includes/partials/footer.php'; ?>
