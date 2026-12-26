<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Contact ZSK Travels';
require __DIR__ . '/includes/header.php';
?>
<main><section class="page-hero"><div class="container"><span class="eyebrow">WE'RE HERE TO HELP</span><h1>Let's talk about your trip.</h1><p>Send us your travel enquiry and tell us what you have in mind.</p></div></section>
<section class="section container narrow"><form class="form-card" method="post" action="submit-enquiry.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="type" value="travel">
<div class="form-grid"><label>Full name<input required name="name" maxlength="120"></label><label>Email address<input required type="email" name="email" maxlength="190"></label><label>Nationality<input name="nationality" maxlength="100"></label><label>Destination of interest<input name="destination" maxlength="120" placeholder="e.g. Hunza, Lahore, Skardu"></label><label>Purpose<select name="purpose"><option>Tourism</option><option>Family visit</option><option>Business</option><option>Other</option></select></label><label>Approximate travel date<input type="date" name="travel_date"></label><label class="full">Message<textarea name="message" rows="5" maxlength="2000"></textarea></label></div>
<label class="check"><input type="checkbox" required name="consent" value="1"> I agree that ZSK Travels may contact me about this enquiry.</label><button class="btn btn-coral">Send enquiry</button></form></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
