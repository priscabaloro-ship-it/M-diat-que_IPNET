# Journal de bord — TP 1 PHP (IT 231)

**Étudiante :** BALORO FOUMILOLA PRISCA  
**Filière :** Génie Logiciel (GL) — Licence 2  
**Année académique :** 2026–2027

## Difficultés rencontrées

Au cours de la réalisation, les principales difficultés ont été de comprendre comment organiser les pages dans plusieurs fichiers PHP et comment faire passer une information d'une page à une autre à l'aide des paramètres de l'URL. Il fallait également penser à vérifier les valeurs reçues avant de les utiliser et à sécuriser les informations affichées.

## Solutions apportées

J'ai organisé le projet en séparant les pages, les fonctions, les données et les éléments communs du site. J'ai utilisé `require` pour intégrer l'en-tête, le pied de page, les fonctions et le tableau des livres. Pour le filtrage, j'ai vérifié que la catégorie reçue existe dans la liste des catégories. Pour la page détail, j'ai contrôlé que l'identifiant est présent, entier et correspond à un livre. Enfin, j'ai utilisé `htmlspecialchars()` pour protéger l'affichage des données.

## Ce que j'ai appris

Ce TP m'a permis de mieux comprendre les bases de PHP : les variables, les tableaux associatifs, les conditions, les boucles et les fonctions. J'ai aussi appris à générer des pages HTML dynamiques, à organiser un petit site avec plusieurs fichiers et à effectuer des vérifications simples sur les paramètres reçus dans une URL.
