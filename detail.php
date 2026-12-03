<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Détail du livre';
$erreur = null;
$livre = null;

// Vérification de la présence et du format de l'identifiant.
if (!isset($_GET['id']) || !is_string($_GET['id']) || $_GET['id'] === '') {
    $erreur = 'Aucun identifiant valide n’a été fourni.';
} else {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        $erreur = 'L’identifiant fourni est invalide.';
    } else {
        $livre = trouverLivreParId($livres, $id);
        if ($livre === null) {
            $erreur = 'Aucun livre ne correspond à cet identifiant.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<h2>Détail du livre</h2>
<?php if ($erreur !== null): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php else: ?>
    <h3><?= e($livre['titre']) ?></h3>
    <table class="detail">
        <tr><th>Identifiant</th><td><?= e((string) $livre['id']) ?></td></tr>
        <tr><th>Titre</th><td><?= e($livre['titre']) ?></td></tr>
        <tr><th>Auteur</th><td><?= e($livre['auteur']) ?></td></tr>
        <tr><th>Année</th><td><?= e((string) $livre['annee']) ?></td></tr>
        <tr><th>Catégorie</th><td><?= e(ucfirst($livre['categorie'])) ?></td></tr>
        <tr><th>Prix</th><td><?= e(number_format($livre['prix'], 0, ',', ' ')) ?> FCFA</td></tr>
        <tr><th>Disponibilité</th><td><?= $livre['disponible'] ? 'Disponible' : 'Indisponible' ?></td></tr>
    </table>
<?php endif; ?>
<p><a class="btn" href="catalogue.php">Retour au catalogue</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
