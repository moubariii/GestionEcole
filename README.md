# GestionEcole

Application PHP et MySQL de gestion d’une école de langues. Les visiteurs consultent le catalogue, les étudiants envoient leurs demandes d’inscription et les administrateurs gèrent les cours, les étudiants et les paiements.

## Fonctionnalités

- **Accueil** · Catalogue des cours à venir, tarifs et places disponibles.
- **Espace étudiant** · Connexion, modification du profil, demande d’inscription et annulation d’une demande en attente.
- **Espace administrateur** · Tableau de bord, ajout, modification et suppression des cours et des étudiants, validation des demandes et suivi des paiements.

La capacité d’un cours tient compte des places déjà réservées. Un cours associé à des inscriptions est conservé.

## Captures d’écran

Les captures utilisent des comptes et des cours de démonstration.

| Accueil | Connexion administrateur |
| --- | --- |
| ![Catalogue des cours et liens de connexion](docs/captures/accueil.png) | ![Formulaire de connexion administrateur](docs/captures/connexion-admin.png) |

| Tableau de bord | Gestion des cours |
| --- | --- |
| ![Tableau de bord administrateur affichant quatre indicateurs](docs/captures/tableau-de-bord.png) | ![Formulaire et liste de gestion des cours](docs/captures/gestion-cours.png) |

## Installation locale

1. Clonez ou téléchargez ce dépôt et placez son dossier dans `C:\xampp\htdocs\gestionEcole`.
2. Démarrez Apache et MySQL dans XAMPP.
3. Ouvrez `db.php`. Vérifiez le nom de la base, l’hôte, le port et l’utilisateur MySQL. Le projet utilise par défaut la base `Gestion d’une école de langue` sur `127.0.0.1:3306`, avec la configuration locale XAMPP.
4. Si vous partez d’une base vide, exécutez [database/schema.sql](database/schema.sql) dans MySQL Workbench ou phpMyAdmin. Les quatre tables peuvent aussi être celles de votre installation existante.
5. Ouvrez [http://localhost/gestionEcole/](http://localhost/gestionEcole/).

Les écrans de connexion utilisent les comptes des tables `admin` et `Etudiant`. Le schéma crée des tables vides. Pour une première installation de test, créez un compte dans `admin` avec les champs `login`, `email` et `password`. Connectez-vous ensuite à l’espace administrateur pour ajouter les étudiants et les cours.

Cette version locale compare les mots de passe des comptes en clair. Leur stockage sécurisé reste à mettre en place avant un hébergement accessible sur Internet.

## Structure du projet

| Fichier | Rôle |
| --- | --- |
| `index.php`, `cours.php` | Accueil et catalogue public |
| `login.php`, `profile.php`, `inscription.php` | Connexion et parcours étudiant |
| `loginadmin.php`, `dashbord.php` | Connexion et tableau de bord administrateur |
| `coursAdmin.php`, `etudiants.php` | Gestion des cours et des étudiants |
| `db.php` | Connexion MySQL avec PDO |
| `database/schema.sql` | Structure MySQL pour une installation vide |
| `docs/captures/` | Captures de l’application |

**Technologies** · PHP, PDO, MySQL ou MariaDB, HTML, CSS et Bootstrap 5.
