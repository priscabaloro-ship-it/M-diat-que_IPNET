<?php
/**
 * Fonctions utilitaires du site Médiathèque IPNET.
 */

/** Raccourci sécurisé : échappe une valeur avant affichage (protection XSS). */
function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

/** Retourne le HTML d'une carte de livre (toutes les données sont échappées). */
function afficherLivre(array $livre): string
{
    $dispo  = $livre['disponible'] ? 'Disponible' : 'Indisponible';
    $classe = $livre['disponible'] ? 'dispo' : 'indispo';

    $html  = '<article class="carte">';
    $html .= '<h3>' . e($livre['titre']) . '</h3>';
    $html .= '<p><strong>Auteur :</strong> ' . e($livre['auteur']) . '</p>';
    $html .= '<p><strong>Année :</strong> ' . e((string) $livre['annee']) . '</p>';
    $html .= '<p><strong>Catégorie :</strong> ' . e(ucfirst($livre['categorie'])) . '</p>';
    $html .= '<p><strong>Prix :</strong> ' . e(number_format($livre['prix'], 0, ',', ' ')) . ' FCFA</p>';
    $html .= '<p class="' . $classe . '">' . e($dispo) . '</p>';
    $html .= '<a class="btn" href="detail.php?id=' . (int) $livre['id'] . '">Voir le détail</a>';
    $html .= '</article>';

    return $html;
}

/** Retourne uniquement les livres d'une catégorie donnée. */
function filtrerParCategorie(array $livres, string $categorie): array
{
    $resultat = [];
    foreach ($livres as $livre) {
        if (strtolower($livre['categorie']) === strtolower($categorie)) {
            $resultat[] = $livre;
        }
    }
    return $resultat;
}

/** Retourne le livre correspondant à l'id, ou null s'il n'existe pas. */
function trouverLivreParId(array $livres, int $id): ?array
{
    foreach ($livres as $livre) {
        if ($livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

/** Compte les livres dont 'disponible' vaut true. */
function compterLivresDisponibles(array $livres): int
{
    $total = 0;
    foreach ($livres as $livre) {
        if ($livre['disponible']) {
            $total++;
        }
    }
    return $total;
}

/** Liste des catégories distinctes (utile pour le menu et la validation). */
function listerCategories(array $livres): array
{
    $categories = array_unique(array_column($livres, 'categorie'));
    sort($categories);
    return $categories;
}

/** Date du jour en français, ex. : dimanche 15 novembre 2026. */
function dateDuJour(): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois  = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
              'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $maintenant = new DateTime('now', new DateTimeZone('Africa/Lome'));

    return $jours[(int) $maintenant->format('w')] . ' '
         . $maintenant->format('j') . ' '
         . $mois[(int) $maintenant->format('n')] . ' '
         . $maintenant->format('Y');
}
