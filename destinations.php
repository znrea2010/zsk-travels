<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Discover Pakistan';
$places = [
['Hunza Valley','hunza','Mountain scenery, historic forts and welcoming valley communities.'],
['Skardu','skardu','Lakes, high mountains and gateways to remarkable landscapes.'],
['Lahore','lahore','Historic architecture, gardens, museums and celebrated food culture.'],
['Islamabad','islamabad','A modern capital framed by the Margalla Hills.'],
['Swat Valley','swat','River valleys, forests and mountain scenery.'],
['Chitral','chitral','Mountain culture, valleys and distinctive local traditions.']
];
require __DIR__ . '/includes/header.php';
?>
<main><section class="page-hero"><div class="container"><span class="eyebrow">EXPLORE THE COUNTRY</span><h1>Discover Pakistan</h1><p>Find inspiration for a journey through Pakistan's cities, valleys and mountain regions.</p></div></section>
<section class="section container"><div class="destination-list"><?php foreach($places as $p): ?><article class="destination-row"><div class="destination-thumb <?= e($p[1]) ?>"></div><div><span class="eyebrow">PAKISTAN</span><h2><?= e($p[0]) ?></h2><p><?= e($p[2]) ?></p><a class="text-link" href="destination.php?slug=<?= e($p[1]) ?>">Explore destination →</a></div></article><?php endforeach; ?></div></section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
