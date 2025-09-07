# Système de Suivi des Actions - ANEP Governance Platform

## Vue d'ensemble

Le système de suivi des actions est une fonctionnalité complète de la plateforme de gouvernance ANEP qui permet de gérer et suivre les actions issues des comités stratégiques (Comité d'audit, Comité de gouvernance, Comité des orientations stratégiques, Comité du conseil d'administration).

## Fonctionnalités principales

### 1. Gestion des Actions
- **Création d'actions** : Créer de nouvelles actions avec titre, description, priorité, échéance
- **Assignation** : Assigner des actions à des utilisateurs spécifiques
- **Suivi de progression** : Barre de progression visuelle et pourcentage de completion
- **Statuts multiples** : Nouveau, En cours, En attente, Terminé, Annulé
- **Priorités** : Critique, Élevée, Moyenne, Faible

### 2. Filtrage et Recherche
- **Recherche textuelle** : Recherche dans les titres et descriptions
- **Filtres par comité** : Filtrer par comité spécifique
- **Filtres par statut** : Filtrer par statut d'avancement
- **Filtres par priorité** : Filtrer par niveau de priorité
- **Filtres par assigné** : Filtrer par personne responsable
- **Tri** : Tri par date d'échéance, priorité, progression, titre

### 3. Interface Utilisateur
- **Dashboard statistiques** : Vue d'ensemble avec métriques clés
- **Liste des actions** : Tableau interactif avec toutes les actions
- **Vue détaillée** : Page détaillée pour chaque action
- **Actions rapides** : Boutons pour changer rapidement le statut
- **Commentaires** : Système de commentaires pour chaque action

### 4. Fonctionnalités AJAX
- **Mise à jour en temps réel** : Changement de statut sans rechargement
- **Mise à jour de progression** : Modification de la progression en temps réel
- **Ajout de commentaires** : Commentaires ajoutés dynamiquement
- **Actions en lot** : Mise à jour multiple d'actions sélectionnées

## Structure de la Base de Données

### Table `action_items`
```sql
- id (bigint, primary key)
- title (varchar(255))
- description (text, nullable)
- meeting_id (bigint, foreign key, nullable)
- committee_id (bigint, foreign key, nullable)
- status (enum: 'nouveau', 'en_cours', 'en_attente', 'terminé', 'annulé')
- assigned_to (bigint, foreign key, nullable)
- created_by (bigint, foreign key, nullable)
- due_date (date, nullable)
- priority (enum: 'critique', 'élevée', 'moyenne', 'faible')
- progress (integer, default: 0)
- comments_count (integer, default: 0)
- attachments_count (integer, default: 0)
- created_at (timestamp)
- updated_at (timestamp)
```

### Table `action_item_comments`
```sql
- id (bigint, primary key)
- action_item_id (bigint, foreign key)
- user_id (bigint, foreign key)
- content (text)
- created_at (timestamp)
- updated_at (timestamp)
```

### Table `action_item_attachments`
```sql
- id (bigint, primary key)
- action_item_id (bigint, foreign key)
- filename (varchar(255))
- original_filename (varchar(255))
- file_path (varchar(255))
- file_size (integer)
- mime_type (varchar(255))
- uploaded_by (bigint, foreign key)
- created_at (timestamp)
- updated_at (timestamp)
```

## Modèles Eloquent

### ActionItem
- Relations : `meeting()`, `committee()`, `assignee()`, `creator()`, `comments()`, `attachments()`
- Accesseurs : `status_label`, `priority_label`, `is_overdue`, `days_until_due`, `due_date_color`, `status_color`, `priority_color`
- Scopes : `byStatus()`, `byPriority()`, `byCommittee()`, `byAssignee()`, `search()`, `overdue()`

### ActionItemComment
- Relations : `actionItem()`, `user()`
- Accesseurs : `formatted_date`, `time_ago`

### ActionItemAttachment
- Relations : `actionItem()`, `uploadedBy()`
- Accesseurs : `formatted_size`, `file_icon`, `file_color`

## Contrôleur

### ActionItemController
Méthodes principales :
- `index()` : Liste des actions avec filtres et pagination
- `create()` : Formulaire de création
- `store()` : Sauvegarde d'une nouvelle action
- `show()` : Affichage détaillé d'une action
- `edit()` : Formulaire de modification
- `update()` : Mise à jour d'une action
- `destroy()` : Suppression d'une action

Méthodes AJAX :
- `updateStatus()` : Mise à jour du statut
- `updateProgress()` : Mise à jour de la progression
- `updateAssignee()` : Changement d'assignation
- `addComment()` : Ajout de commentaire
- `bulkUpdate()` : Actions en lot
- `getStats()` : Statistiques

## Routes

```php
// Routes principales
Route::resource('action-items', ActionItemController::class);

// Routes AJAX
Route::post('/action-items/{actionItem}/status', [ActionItemController::class, 'updateStatus']);
Route::post('/action-items/{actionItem}/progress', [ActionItemController::class, 'updateProgress']);
Route::post('/action-items/{actionItem}/assignee', [ActionItemController::class, 'updateAssignee']);
Route::post('/action-items/{actionItem}/comments', [ActionItemController::class, 'addComment']);
Route::post('/action-items/bulk-update', [ActionItemController::class, 'bulkUpdate']);
Route::get('/action-items/stats', [ActionItemController::class, 'getStats']);
```

## Vues

### `action_items/index.blade.php`
- Dashboard avec statistiques
- Filtres de recherche
- Tableau des actions avec pagination
- Actions en lot

### `action_items/show.blade.php`
- Détails complets d'une action
- Barre de progression interactive
- Actions rapides
- Système de commentaires
- Informations sur l'assignation et les échéances

### `action_items/create.blade.php` et `action_items/edit.blade.php`
- Formulaires de création et modification
- Sélection de comité et d'assigné
- Gestion des échéances et priorités

## JavaScript

### `public/js/action-items.js`
Classe `ActionItemsManager` avec :
- Gestion des événements AJAX
- Mise à jour en temps réel
- Notifications toast
- Gestion des formulaires
- Utilitaires de formatage

## Installation et Configuration

### 1. Migrations
```bash
php artisan migrate
```

### 2. Seeders
```bash
php artisan db:seed --class=ActionItemSeeder
```

### 3. Assets
Le fichier JavaScript est automatiquement inclus dans les vues via :
```php
@push('scripts')
<script src="{{ asset('js/action-items.js') }}"></script>
@endpush
```

## Utilisation

### Accès au système
1. Se connecter à la plateforme
2. Naviguer vers "Suivi des Actions" dans le menu
3. Utiliser les filtres pour trouver les actions pertinentes
4. Cliquer sur une action pour voir les détails

### Création d'une action
1. Cliquer sur "Nouvelle Action"
2. Remplir le formulaire avec les informations requises
3. Assigner à un utilisateur
4. Définir la priorité et l'échéance
5. Sauvegarder

### Suivi d'une action
1. Ouvrir la vue détaillée d'une action
2. Utiliser les boutons d'action rapide pour changer le statut
3. Ajuster la progression avec la barre de progression
4. Ajouter des commentaires pour documenter l'avancement

## Personnalisation

### Ajout de nouveaux statuts
1. Modifier l'enum dans la migration
2. Ajouter les labels dans le modèle ActionItem
3. Mettre à jour les vues avec les nouveaux statuts

### Ajout de nouveaux champs
1. Créer une migration pour ajouter le champ
2. Mettre à jour le modèle avec le nouveau champ
3. Modifier les vues pour afficher le nouveau champ
4. Mettre à jour le contrôleur si nécessaire

## Support et Maintenance

### Logs
Les erreurs sont loggées dans `storage/logs/laravel.log`

### Performance
- Pagination des résultats (20 par page)
- Index sur les colonnes de recherche
- Relations eager loading pour éviter les requêtes N+1

### Sécurité
- Validation des données côté serveur
- Protection CSRF sur toutes les requêtes AJAX
- Vérification des permissions utilisateur

## Évolutions futures

- Notifications par email pour les échéances
- Export des actions en PDF/Excel
- Intégration avec le calendrier
- Workflow d'approbation
- Rapports et analytics avancés
- API REST pour intégration externe 