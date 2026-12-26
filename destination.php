<?php
require_once __DIR__ . '/includes/bootstrap.php';
$places = [
'hunza'=>['Hunza Valley','A scenic mountain region known for dramatic peaks, valley villages and historic sites.','hunza'],
'skardu'=>['Skardu','A mountain destination with lakes, valleys and access to some of the world's highest peaks.','skardu'],
'lahore'=>['Lahore','A cultural city with historic monuments, gardens, museums and lively food streets.','lahore'],
'islamabad'=>['Islamabad','Pakistan’s capital, known for green spaces, modern architecture and the Margalla Hills.','islamabad'],
'swat'=>['Swat Valley','A region of rivers, forests and mountain landscapes.','swat'],
'chitral'=>['Chitral','A northern region with mountain scenery and distinctive cultural traditions.','chitral']
];
$slug = (string)($_GET['slug'] ?? ''); $place = $places[$slug] ?? null;
if (!$place) { http_response_code(404); $pageTitle='Destination not found'; } else $pageTitle=$place[0];
require __DIR__ . '/includes/header.php';
?>
<main><?php if($place): ?><section class="destination-banner <?= e($place[2]) ?>"><div class="container"><span class="eyebrow">DISCOVER PAKISTAN</span><h1><?= e($place[0]) ?></h1><p><?= e($place[1]) ?></p><a class="btn btn-coral" href="contact.php">Plan a visit</a></div></section><section class="section container narrow"><h2>Make this journey your own</h2><p class="muted">Tell us your interests and approximate dates. Our team can review your travel enquiry and discuss possible planning support.</p><a class="btn btn-dark" href="contact.php">Send a travel enquiry</a></section><?php else: ?><section class="section container"><h1>Destination not found</h1><a href="destinations.php">Return to destinations</a></section><?php endif; ?></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
