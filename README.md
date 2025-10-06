# Plateforme de Gouvernance Documentaire ANEP

## Description

Cette plateforme web interne développée en Laravel (PHP) avec MySQL vise à centraliser et structurer les documents liés à la gouvernance des comités stratégiques de l'ANEP.

## Fonctionnalités

### 🏢 Gestion des Comités
- **Comité d'Audit** : Contrôle et supervision financière
- **Comité de Gouvernance** : Politiques et procédures
- **Comité des orientations Stratégiques** : Vision et stratégie long terme
- **Conseil d'Administration** : Direction exécutive

### 📁 Structure Documentaire
- Organisation hiérarchique par comité et dossiers
- Gestion des documents avec métadonnées complètes
- Système de versions et statuts
- Recherche et filtrage avancés

### 🔐 Sécurité et Accès
- Authentification utilisateur
- Gestion des rôles et permissions
- Traçabilité des actions
- Archivage sécurisé

## Installation

### Prérequis
- PHP 8.1+
- Composer
- MySQL 8.0+
- Node.js (pour les assets)

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone [url-du-repo]
cd anep_governance_laravel
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**
Éditer le fichier `.env` avec vos paramètres MySQL :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=anep_governance
DB_USERNAME=root
DB_PASSWORD=
```

5. **Migrer et peupler la base de données**
```bash
php artisan migrate:fresh --seed
```

6. **Installer les dépendances frontend**
```bash
npm install
npm run dev
```

7. **Démarrer le serveur**
```bash
php artisan serve
```

## Structure de la Base de Données

### Tables Principales

#### `committees`
- `id` : Identifiant unique
- `name` : Nom du comité
- `type` : Type (audit, governance, strategic, board)
- `description` : Description du comité

#### `folders`
- `id` : Identifiant unique
- `name` : Nom du dossier
- `parent_id` : Dossier parent (hiérarchie)
- `committee_id` : Comité associé

#### `documents`
- `id` : Identifiant unique
- `name` : Nom du document
- `type` : Type de fichier
- `path` : Chemin de stockage
- `folder_id` : Dossier associé
- `committee_id` : Comité associé

## Utilisation

### Accès à la Plateforme
1. Ouvrir `http://localhost:8000`
2. Se connecter avec les identifiants par défaut
3. Naviguer vers "Gestion Documents"

### Fonctionnalités Principales

#### Structure des Comités
- **Panneau gauche** : Arborescence hiérarchique des comités et dossiers
- **Expansion/Réduction** : Cliquer sur les flèches pour développer les comités
- **Sélection** : Cliquer sur un comité ou dossier pour le sélectionner
- **Compteurs** : Affichage du nombre de documents par dossier

#### Gestion des Documents
- **Vue Grille/Liste** : Basculer entre les modes d'affichage
- **Recherche** : Filtrer les documents par nom
- **Filtres avancés** : Filtrer par type, statut, comité
- **Import** : Importer de nouveaux documents
- **Création de dossiers** : Ajouter de nouveaux dossiers

#### Actions Rapides
- **Nouveau dossier** : Créer un dossier dans un comité
- **Importer documents** : Ajouter des fichiers
- **Stockage** : Suivi de l'espace utilisé

## Développement

### Architecture
- **Backend** : Laravel 10 avec Eloquent ORM
- **Frontend** : Blade templates avec Alpine.js
- **Base de données** : MySQL avec migrations
- **Assets** : Tailwind CSS + Vite

### Structure des Fichiers
```
app/
├── Http/Controllers/     # Contrôleurs
├── Models/              # Modèles Eloquent
├── Providers/           # Fournisseurs de services
resources/
├── views/               # Templates Blade
│   ├── documents/       # Pages de gestion documentaire
│   ├── committees/      # Pages des comités
│   └── layouts/         # Layouts principaux
database/
├── migrations/          # Migrations de base de données
├── seeders/            # Seeders pour les données de test
```

### API Endpoints
- `GET /committees/json` : Liste des comités avec dossiers
- `GET /folders` : Liste des dossiers
- `POST /folders` : Créer un dossier
- `POST /documents/upload` : Importer des documents

## Personnalisation

### Ajouter un Nouveau Comité
1. Ajouter l'entrée dans `CommitteeSeeder.php`
2. Créer les dossiers associés dans `FolderSeeder.php`
3. Exécuter `php artisan db:seed --class=CommitteeSeeder`

### Modifier les Icônes et Couleurs
Éditer le mapping dans `CommitteeController::indexJson()` :
```php
$icon = match($committee->type) {
    'audit' => 'shield',
    'governance' => 'settings',
    // ...
};
```

### Ajouter de Nouveaux Types de Documents
1. Étendre la fonction `getFileIcon()` dans la vue
2. Ajouter les icônes SVG correspondantes
3. Mettre à jour les validations si nécessaire

## Maintenance

### Sauvegarde
```bash
# Sauvegarder la base de données
mysqldump -u root -p anep_governance > backup.sql

# Sauvegarder les fichiers uploadés
tar -czf documents_backup.tar.gz storage/app/public/documents/
```

### Logs
Les logs sont disponibles dans `storage/logs/laravel.log`

### Cache
```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Support

Pour toute question ou problème :
1. Vérifier les logs dans `storage/logs/`
2. Consulter la documentation Laravel
3. Contacter l'équipe de développement

## Licence

Projet interne ANEP - Tous droits réservés

# ANEP Governance Platform — Notes PDF

- Pour l'export PDF et le partage d'agenda, l'application utilise `barryvdh/laravel-dompdf`.
- En environnement local, installez PHP et Composer, puis exécutez:

```
composer install
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

- Assurez-vous d'avoir configuré `MAIL_MAILER` dans `.env` pour l'envoi des emails.