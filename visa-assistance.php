<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Pakistan Visa Assistance';
require __DIR__ . '/includes/header.php';
?>
<main><section class="page-hero"><div class="container"><span class="eyebrow">PLAN YOUR VISIT</span><h1>Pakistan visa assistance</h1><p>Understand the official process and request guidance for your visit.</p></div></section>
<section class="section container narrow">
<div class="notice"><strong>Important:</strong> Visa rules depend on nationality and travel purpose and can change. Always confirm current eligibility, requirements, fees and submission steps through the <a href="https://visa.nadra.gov.pk/" target="_blank" rel="noopener">official Pakistan Online Visa System</a>. ZSK Travels is an independent assistance service and cannot guarantee a visa decision.</div>
<h2>Request visa assistance</h2><p class="muted">Share basic details and our team can respond to your enquiry. Do not submit passport scans or sensitive identity documents through this initial form.</p>
<form class="form-card" method="post" action="submit-enquiry.php">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="type" value="visa">
<div class="form-grid"><label>Full name<input required name="name" maxlength="120" autocomplete="name"></label><label>Email address<input required type="email" name="email" maxlength="190" autocomplete="email"></label>
<label>Nationality / passport country<input required name="nationality" maxlength="100" placeholder="e.g. Canada"></label><label>Purpose of visit<select required name="purpose"><option value="">Select purpose</option><option>Tourism</option><option>Business</option><option>Family visit</option><option>Study</option><option>Other</option></select></label>
<label class="full">Approximate travel date (optional)<input type="date" name="travel_date"></label><label class="full">How can we help?<textarea name="message" rows="4" maxlength="2000" placeholder="Tell us briefly about your plans."></textarea></label></div>
<label class="check"><input type="checkbox" required name="consent" value="1"> I agree that ZSK Travels may contact me about this enquiry.</label><button class="btn btn-coral" type="submit">Submit visa enquiry</button>
</form></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
