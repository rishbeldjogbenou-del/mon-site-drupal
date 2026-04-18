# Guide d'installation - Thème MonLogement

## Étape 1 — Copier le thème dans Drupal

1. Ouvre ton explorateur de fichiers
2. Va dans ton dossier Drupal :
   C:\Users\HP-Pro\mon-site-drupal\web\themes\custom\
3. Crée le dossier `custom` s'il n'existe pas
4. Copie le dossier `monlogement` dedans

Le chemin final doit être :
   C:\Users\HP-Pro\mon-site-drupal\web\themes\custom\monlogement\

## Étape 2 — Activer le thème dans Drupal

1. Ouvre ton navigateur sur http://localhost:8000
2. Va dans : Apparence (menu admin en haut)
3. Trouve "MonLogement" dans la liste des thèmes
4. Clique sur "Installer et définir par défaut"

## Étape 3 — Vider le cache

Dans le terminal PowerShell :
   cd C:\Users\HP-Pro\mon-site-drupal
   php vendor/drush/drush/drush cr

OU depuis l'interface Drupal :
   Admin → Configuration → Performances → Vider tous les caches

## Structure des fichiers du thème

monlogement/
├── monlogement.info.yml       ← Infos du thème
├── monlogement.libraries.yml  ← Déclaration CSS/JS
├── css/
│   └── style.css              ← Tous les styles
├── js/
│   └── main.js                ← JavaScript
└── templates/
    ├── page.html.twig          ← Template page générique
    └── page--front.html.twig   ← Template page d'accueil

## Prochaines étapes

Après installation du thème :
1. Créer le type de contenu "Logement"
2. Ajouter des logements via l'interface Drupal
3. Créer les vues (listes de logements)
4. Configurer les rôles utilisateurs (étudiant / propriétaire)
