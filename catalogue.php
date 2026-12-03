<?php
require __DIR__ . '/data/livres.php';
require __DIR__ . '/includes/fonctions.php';

$titrePage = 'Catalogue';
$categories = listerCategories($livres);
$erreur = null;
$livresAffiches = $livres;
$categorieChoisie = '';

// On accepte uniquement une valeur texte pour le paramètre GET.
if (isset($_GET['categorie']) && $_GET['categorie'] !== '') {
    if (!is_string($_GET['categorie'])) {
        $erreur = 'Le paramètre de catégorie est invalide.';
        $livresAffiches = [];
    } else {
        $categorieChoisie = strtolower(trim($_GET['categorie']));
        if (in_array($categorieChoisie, $categories, true)) {
            $livresAffiches = filtrerParCategorie($livres, $categorieChoisie);
        } else {
            $erreur = 'La catégorie demandée n’existe pas.';
            $livresAffiches = [];
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<h2>Catalogue des livres</h2>
<form method="get" action="catalogue.php" class="filtre">
    <label for="categorie">Filtrer par catégorie :</label>
    <select name="categorie" id="categorie">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $cat === $categorieChoisie ? 'selected' : '' ?>>
                <?= e(ucfirst($cat)) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<p class="liens-cat">
    <a href="catalogue.php">Toutes</a>
    <?php foreach ($categories as $cat): ?>
        | <a href="catalogue.php?categorie=<?= urlencode($cat) ?>"><?= e(ucfirst($cat)) ?></a>
    <?php endforeach; ?>
</p>

<?php if ($erreur !== null): ?>
    <p class="erreur"><?= e($erreur) ?></p>
    <p><a class="btn" href="catalogue.php">Revenir au catalogue complet</a></p>
<?php else: ?>
    <p><strong><?= e((string) count($livresAffiches)) ?></strong> livre(s) affiché(s).</p>
    <?php if ($categorieChoisie !== ''): ?>
        <p><a href="catalogue.php">Revenir à l'affichage complet</a></p>
    <?php endif; ?>
    <div class="grille">
        <?php foreach ($livresAffiches as $livre): ?>
            <?= afficherLivre($livre) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
