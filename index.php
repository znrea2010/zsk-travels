<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Discover Pakistan';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="hero-shade"></div>
    <div class="container hero-content">
      <span class="eyebrow">PAKISTAN • VISA ASSISTANCE • TRAVEL EXPERIENCES</span>
      <h1>Your journey to<br><em>Pakistan</em> starts here.</h1>
      <p>Thoughtful travel planning and clear visa guidance for your visit to Pakistan.</p>
      <div class="hero-actions">
        <a class="btn btn-coral" href="visa-assistance.php">Explore visa assistance</a>
        <a class="btn btn-outline-light" href="destinations.php">Discover Pakistan</a>
      </div>
    </div>
  </section>

  <section class="section container">
    <div class="section-heading">
      <span class="eyebrow">HOW CAN WE HELP?</span>
      <h2>One destination. Two ways to explore.</h2>
      <p>Choose the support that best fits your journey.</p>
    </div>
    <div class="two-cards">
      <article class="feature-card visa-card">
        <div class="card-icon">✦</div><h3>Visa assistance</h3>
        <p>Understand the official Pakistan visa process and request help preparing your application.</p>
        <a class="text-link" href="visa-assistance.php">Explore visa assistance →</a>
      </article>
      <article class="feature-card travel-card">
        <div class="card-icon">⌖</div><h3>Travel experiences</h3>
        <p>Explore Pakistan's landscapes, culture and cities, and tell us what kind of trip you have in mind.</p>
        <a class="text-link" href="destinations.php">Discover destinations →</a>
      </article>
    </div>
  </section>

  <section class="section section-soft">
    <div class="container">
      <div class="section-heading">
        <span class="eyebrow">A COUNTRY TO DISCOVER</span>
        <h2>Find your Pakistan</h2>
        <p>From historic streets to extraordinary mountain scenery.</p>
      </div>
      <div class="destination-grid">
        <a class="destination-tile hunza" href="destination.php?slug=hunza"><span>Hunza Valley</span></a>
        <a class="destination-tile lahore" href="destination.php?slug=lahore"><span>Lahore</span></a>
        <a class="destination-tile skardu" href="destination.php?slug=skardu"><span>Skardu</span></a>
      </div>
      <div class="center"><a class="btn btn-dark" href="destinations.php">View all destinations</a></div>
    </div>
  </section>

  <section class="section container split">
    <div>
      <span class="eyebrow">A CLEARER WAY TO PLAN</span>
      <h2>Guidance at every step.</h2>
      <p class="muted">Tell us about your visit. Our team can review your enquiry, explain the next steps and help you find the relevant official information.</p>
      <a class="btn btn-coral" href="how-it-works.php">See how it works</a>
    </div>
    <div class="steps-box">
      <div class="step"><b>01</b><div><strong>Share your plans</strong><small>Tell us your nationality, purpose and travel interests.</small></div></div>
      <div class="step"><b>02</b><div><strong>Receive guidance</strong><small>We review your enquiry and respond with relevant information.</small></div></div>
      <div class="step"><b>03</b><div><strong>Track your request</strong><small>Use your reference number to check ZSK's assistance progress.</small></div></div>
    </div>
  </section>
  <section class="cta-band"><div class="container"><div><span class="eyebrow">LET'S PLAN SOMETHING MEMORABLE</span><h2>Pakistan is waiting to be discovered.</h2></div><a class="btn btn-light" href="contact.php">Talk to our team</a></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
