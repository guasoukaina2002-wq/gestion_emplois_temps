# Application de Gestion des Emplois du Temps

Application web développée avec Laravel 11 pour planifier, gérer et consulter les emplois du temps des groupes de formation du pôle Digital et IA (CMC Rabat-Salé-Kénitra). Ce projet répond au cahier des charges de la formatrice IMANE FRITET pour l'année 2025/2026.

## Prérequis
- **PHP** ^8.2
- **Composer** installé
- **Node.js** & **NPM** installés
- Serveur de base de données (ex: MySQL via XAMPP)

## 1. Étapes d'installation

Clonez ce projet ou extrayez l'archive dans votre répertoire racine serveur (`htdocs` pour XAMPP) puis exécutez ces commandes :

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Installer les dépendances JS/CSS (Tailwind v4)
npm install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate
```

Modifiez ensuite le fichier `.env` pour le connecter à votre base de données MySQL :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_emplois_du_temps
DB_USERNAME=root
DB_PASSWORD=
```

## 2. Commandes à exécuter (Base de données et Lancement)

Exécutez la migration et le remplissage (seeding) de la base de données. *Cette commande créera les filières, les groupes, les salles, les formateurs, et générera des données de test.*

```bash
php artisan migrate:fresh --seed
```

Lancez ensuite les serveurs de développement :

```bash
# Dans un premier terminal (pour compiler Tailwind / Vite)
npm run dev

# Dans un deuxième terminal (pour lancer Laravel)
php artisan serve
```
L'application sera accessible sur `http://localhost:8000`.

## 3. Accès aux comptes de test

Le mot de passe pour tous les utilisateurs créés par défaut est : **`password`**

**Espace Administrateur** (Gestion complète, planification, CRUD)
- Email : `admin@ofppt.ma`
- Mot de passe : `password`

**Espace Formateur** (Consultation de son planning et export PDF)
- Email : `i.fritet@ofppt.ma` (ou `m.guelsa@ofppt.ma`)
- Mot de passe : `password`

**Espace Stagiaire** (Connexion optionnelle de test, car le planning est public)
- Email : `stagiaire@ofppt.ma`
- Mot de passe : `password`

> **Note :** La page d'accueil affiche le planning publiquement pour les stagiaires sans nécessiter de connexion. Il suffit de sélectionner la *Filière* puis le *Groupe*.

## 4. Fonctionnalités Implémentées

- Authentification et gestion des rôles (Admin, Formateur, Stagiaire).
- CRUD complet des entités (Groupes, Formateurs, Salles, Séances).
- Moteur de planification avec **contrôle des conflits** (détection de chevauchement formateur, salle ou groupe).
- Espace public interactif (filtrage par listes dépendantes AJAX).
- **Exportation en PDF** de haute qualité des emplois du temps (groupes, formateurs, salles) correspondant au modèle officiel de l'OFPPT/CMC.
