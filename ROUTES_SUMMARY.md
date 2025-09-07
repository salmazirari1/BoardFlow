# Routes Laravel - Correspondance avec React

## Routes principales (correspondant aux routes React)

| Route React | Route Laravel | Contrôleur | Vue | Statut |
|-------------|---------------|------------|-----|--------|
| `/` | `/` → `/dashboard` | DashboardController@index | dashboard.blade.php | ✅ Opérationnel |
| `/executive-dashboard` | `/executive-dashboard` | DashboardController@index | dashboard.blade.php | ✅ Opérationnel |
| `/authentication-and-role-selection` | `/authentication-and-role-selection` → `/login` | Redirect vers auth Laravel | auth/login.blade.php | ✅ Existant |
| `/meeting-management-workspace` | `/meeting-management-workspace` | MeetingController@index | meetings/index.blade.php | ✅ Existant |
| `/committee-specific-workspaces` | `/committee-specific-workspaces` | CommitteeWorkspaceController@index | committee-workspaces/index.blade.php | ✅ Existant |
| `/document-management-center` | `/document-management-center` | DocumentController@index | documents/index.blade.php | ✅ Existant |
| `/action-item-tracking-system` | `/action-item-tracking-system` | ActionItemController@index | action_items/index.blade.php | ✅ Existant |

## Routes supplémentaires Laravel (fonctionnalités existantes)

- **Meetings** : `/meetings/*` - Gestion complète des réunions
- **Documents** : `/documents/*` - Gestion des documents  
- **Action Items** : `/action-items/*` - Gestion des actions
- **Committees** : `/committees/*` - Gestion des comités
- **Notifications** : `/notifications/*` - Système de notifications
- **Profile** : `/profile` - Gestion du profil utilisateur
- **Auth** : Routes d'authentification Laravel Breeze

## Navigation

Pour naviguer entre les pages :

```blade
<!-- Lien vers le dashboard -->
<a href="{{ route('dashboard') }}">Dashboard</a>

<!-- Lien vers l'authentification -->
<a href="{{ route('login') }}">Authentification</a>

<!-- Lien vers la gestion des réunions -->
<a href="{{ route('meetings.index') }}">Gestion Réunions</a>

<!-- Lien vers les espaces comités -->
<a href="{{ route('committee-workspaces.index') }}">Espaces Comités</a>

<!-- Lien vers la gestion des documents -->
<a href="{{ route('documents.index') }}">Gestion Documents</a>

<!-- Lien vers le suivi des actions -->
<a href="{{ route('action-items.index') }}">Suivi Actions</a>
```

## Notes

1. **Route racine** (`/`) : Redirige vers le dashboard si l'utilisateur est connecté, sinon affiche la page d'accueil
2. **Authentification** : Toutes les routes principales sont protégées par le middleware `auth`
3. **Vues créées** : Les nouvelles vues sont des modèles de base qui peuvent être développés selon les composants React correspondants
4. **Cohérence** : La structure des routes Laravel correspond exactement à celle de React pour faciliter la migration

## Tests

Pour tester les routes :

```bash
# Tester les routes depuis le navigateur
http://localhost:8000/dashboard
http://localhost:8000/executive-dashboard  
http://localhost:8000/authentication-and-role-selection  # → redirige vers /login
http://localhost:8000/meeting-management-workspace       # → meetings/index.blade.php
http://localhost:8000/committee-specific-workspaces      # → committee-workspaces/index.blade.php
http://localhost:8000/document-management-center         # → documents/index.blade.php
http://localhost:8000/action-item-tracking-system        # → action_items/index.blade.php
```