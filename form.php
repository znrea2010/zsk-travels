<?php
function enquiry_form(string $type, string $button): void { ?>
<form class="form-card" method="post">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Full name<input name="full_name" required maxlength="120" autocomplete="name"></label>
<label>Email address<input type="email" name="email" required maxlength="190" autocomplete="email"></label>
<label>Country of residence<input name="country" required maxlength="100" placeholder="e.g. United Kingdom"></label>
<label>Expected travel date <span class="muted">(optional)</span><input type="date" name="travel_date" min="<?= date('Y-m-d') ?>"></label>
<label class="full">How can we help?<textarea name="details" required rows="5" maxlength="4000" placeholder="Share your question or travel plans. Do not include passport numbers or sensitive identity information."></textarea></label>
<div class="full"><button class="btn btn-coral" type="submit"><?= e($button) ?></button></div>
</form><?php } ?>