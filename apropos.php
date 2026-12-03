<?php
require __DIR__ . '/includes/fonctions.php';
$titrePage = 'À propos';
require __DIR__ . '/includes/header.php';
?>
<h2>À propos de la Médiathèque IPNET</h2>
<p>La Médiathèque IPNET met à la disposition des étudiants et du personnel un fonds de livres variés :
   romans, ouvrages jeunesse, informatique et histoire.</p>
<p>Ce site est un premier prototype développé en PHP dans le cadre de l'UE IT 231 - Développement Web I.
   Les données sont stockées dans des tableaux PHP (sans base de données).</p>
<p>📅 Nous sommes le <strong><?= e(dateDuJour()) ?></strong>.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
