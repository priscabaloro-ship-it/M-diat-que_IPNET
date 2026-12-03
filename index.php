<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil';
$totalLivres = count($livres);
$totalDispo  = compterLivresDisponibles($livres);

require __DIR__ . '/includes/header.php';
?>
<h2>Bienvenue à la Médiathèque IPNET</h2>
<p>Découvrez notre catalogue de livres : romans, jeunesse, informatique, histoire...</p>

<div class="stats">
    <p>📖 Nombre total de livres : <strong><?= e((string) $totalLivres) ?></strong></p>
    <p>✅ Livres disponibles : <strong><?= e((string) $totalDispo) ?></strong></p>
</div>

<p><a class="btn" href="catalogue.php">Consulter le catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
