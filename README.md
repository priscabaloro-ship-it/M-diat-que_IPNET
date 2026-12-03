# Médiathèque IPNET — TP 1 PHP (IT 231)

**Étudiante :** BALORO FOUMILOLA PRISCA  
**Filière :** Génie Logiciel (GL)  
**Niveau :** Licence 2 — Semestre 3  
**Année académique :** 2026–2027  
**UE :** IT 231 — Développement Web I  
**Chargé du cours :** M. EDOU Dodji

## 1. Description du projet

Ce mini-site présente un catalogue dynamique de livres pour la Médiathèque IPNET. Il est réalisé en PHP 8 sans framework et sans base de données. Les informations des livres sont enregistrées dans un tableau associatif situé dans `data/livres.php`.

## 2. Prérequis

- PHP version 8.0 ou supérieure ;
- XAMPP, WAMP, MAMP ou le serveur intégré de PHP ;
- Un navigateur web.

## 3. Installation et lancement

### Avec XAMPP
1. Décompresser le dossier du projet.
2. Copier le dossier `mediatheque-mp1` dans le répertoire `C:\xampp\htdocs\`.
3. Ouvrir XAMPP et démarrer le module **Apache**.
4. Dans un navigateur, ouvrir : `http://localhost/mediatheque-mp1/`.

### Avec le serveur intégré de PHP
1. Ouvrir un terminal dans le dossier `mediatheque-mp1`.
2. Exécuter la commande : `php -S localhost:8000`.
3. Ouvrir `http://localhost:8000` dans le navigateur.

## 4. Fonctionnalités réalisées

- **Accueil (`index.php`) :** message de bienvenue, lien vers le catalogue, nombre total de livres et nombre de livres disponibles.
- **Catalogue (`catalogue.php`) :** affichage des livres avec titre, auteur, année, catégorie, prix et disponibilité ; compteur de livres affichés.
- **Filtrage :** filtre par catégorie avec menu déroulant et liens ; contrôle du paramètre URL et message en cas de catégorie inconnue ; retour à l'affichage complet.
- **Détail (`detail.php`) :** affichage des informations d'un livre à partir de son identifiant ; gestion des identifiants absents, invalides ou inexistants.
- **À propos (`apropos.php`) :** présentation de la médiathèque et affichage de la date du jour.
- **Sécurité :** échappement des données affichées avec `htmlspecialchars()` et validation des paramètres reçus par URL.

## 5. Organisation des fichiers

```text
mediatheque-mp1/
├── index.php
├── catalogue.php
├── detail.php
├── apropos.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── fonctions.php
├── data/
│   └── livres.php
├── css/
│   └── style.css
├── README.md
└── JOURNAL_DE_BORD.md
```

## 6. Fonctions PHP demandées

Les fonctions suivantes sont définies dans `includes/fonctions.php` :

- `afficherLivre(array $livre): string`
- `filtrerParCategorie(array $livres, string $categorie): array`
- `trouverLivreParId(array $livres, int $id): ?array`
- `compterLivresDisponibles(array $livres): int`

Des fonctions complémentaires permettent d'échapper les données, de lister les catégories et d'afficher la date en français.

## 7. Dépôt Git

Le projet est organisé pour être suivi avec Git. Pour créer un dépôt local et enregistrer les versions :

```bash
git init
git add .
git commit -m "Initialisation du projet Mediatheque IPNET"
```

Pour publier le dépôt, créer un dépôt distant sur une plateforme Git, puis ajouter son adresse et envoyer les commits :

```bash
git remote add origin ADRESSE_DU_DEPOT
git branch -M main
git push -u origin main
```

## 8. Vérification

Les fichiers PHP du projet ont été contrôlés avec la commande `php -l` afin de vérifier leur syntaxe.
