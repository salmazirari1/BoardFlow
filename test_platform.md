# Guide de Test - Plateforme de Gouvernance ANEP

## Test de la Structure des Comités

### 1. Vérification de l'API des Comités

**Endpoint** : `GET /committees/json`

**Test manuel** :
```bash
curl -X GET http://localhost:8000/committees/json \
  -H "Accept: application/json" \
  -H "X-Requested-With: XMLHttpRequest"
```

**Résultat attendu** :
```json
[
  {
    "id": 1,
    "name": "Comité d'Audit",
    "type": "audit",
    "icon": "shield",
    "color": "text-blue-600",
    "totalDocuments": 246,
    "folders": [
      {
        "id": 1,
        "name": "Rapports d'audit",
        "count": 24
      },
      {
        "id": 2,
        "name": "Recommandations",
        "count": 18
      }
    ]
  }
]
```

### 2. Vérification de l'Interface Utilisateur

**Étapes de test** :

1. **Accès à la page** :
   - Ouvrir `http://localhost:8000/documents`
   - Vérifier que la page se charge sans erreur

2. **Panneau gauche - Structure des Comités** :
   - ✅ Vérifier que les 4 comités sont affichés
   - ✅ Vérifier les icônes et couleurs :
     - Comité d'Audit : Bouclier bleu
     - Comité de Gouvernance : Engrenage vert
     - Orientations Stratégiques : Cible violette
     - Conseil d'Administration : Couronne ambrée
   - ✅ Cliquer sur les flèches pour développer/réduire
   - ✅ Vérifier que les dossiers s'affichent avec leurs compteurs
   - ✅ Vérifier la sélection (changement de couleur)

3. **Actions rapides** :
   - ✅ Bouton "Nouveau dossier" fonctionne
   - ✅ Bouton "Importer documents" fonctionne
   - ✅ Affichage du stockage utilisé (2.4 GB / 10 GB)

4. **Panneau central - Documents** :
   - ✅ Header avec titre et description
   - ✅ Boutons d'action (Importer, Nouveau document)
   - ✅ Barre de recherche
   - ✅ Filtres et tri
   - ✅ Basculement Vue grille/Vue liste
   - ✅ Affichage des documents avec métadonnées

### 3. Test des Fonctionnalités Interactives

**JavaScript Alpine.js** :
- ✅ Chargement automatique des comités au démarrage
- ✅ Expansion automatique du premier comité
- ✅ Sélection de comité et dossier
- ✅ Recherche en temps réel
- ✅ Basculement des vues

**API Calls** :
- ✅ `fetchCommittees()` : Récupération des comités
- ✅ `fetchFolders()` : Récupération des dossiers
- ✅ `fetchDocumentCounts()` : Récupération des compteurs

### 4. Vérification de la Base de Données

**Requêtes de vérification** :

```sql
-- Vérifier les comités
SELECT * FROM committees;

-- Vérifier les dossiers avec leurs comités
SELECT f.name as folder_name, c.name as committee_name, c.type
FROM folders f
JOIN committees c ON f.committee_id = c.id
ORDER BY c.type, f.name;

-- Vérifier les documents avec comptage
SELECT 
    c.name as committee_name,
    f.name as folder_name,
    COUNT(d.id) as document_count
FROM committees c
LEFT JOIN folders f ON f.committee_id = c.id
LEFT JOIN documents d ON d.folder_id = f.id
GROUP BY c.id, f.id
ORDER BY c.name, f.name;
```

### 5. Test de Performance

**Métriques à vérifier** :
- ⏱️ Temps de chargement de la page < 2 secondes
- ⏱️ Temps de réponse API < 500ms
- 📊 Utilisation mémoire < 100MB
- 🔄 Pas d'erreurs JavaScript dans la console

### 6. Test de Responsive Design

**Breakpoints à tester** :
- 📱 Mobile (320px - 768px)
- 📱 Tablet (768px - 1024px)
- 💻 Desktop (1024px+)

**Éléments à vérifier** :
- ✅ Panneau gauche se réduit/agrandit
- ✅ Grille de documents s'adapte
- ✅ Boutons restent accessibles
- ✅ Texte reste lisible

## Résolution des Problèmes

### Problème : Comités ne s'affichent pas
**Solution** :
1. Vérifier la console JavaScript
2. Vérifier l'endpoint `/committees/json`
3. Vérifier les données en base

### Problème : Erreurs 500
**Solution** :
1. Vérifier les logs : `tail -f storage/logs/laravel.log`
2. Vérifier la configuration de la base de données
3. Vérifier les permissions des dossiers

### Problème : Styles CSS manquants
**Solution** :
1. Exécuter `npm run dev`
2. Vérifier que Vite fonctionne
3. Vérifier les imports CSS

## Validation Finale

### ✅ Checklist de Validation

- [ ] **Base de données** : 4 comités, 20 dossiers, documents de test
- [ ] **API** : Endpoints fonctionnels et données correctes
- [ ] **Interface** : Structure identique à l'image de référence
- [ ] **Interactivité** : JavaScript fonctionnel
- [ ] **Responsive** : Adaptation mobile/tablet/desktop
- [ ] **Performance** : Temps de chargement acceptables
- [ ] **Sécurité** : Authentification et autorisations

### 🎯 Critères de Réussite

La plateforme est considérée comme fonctionnelle si :
1. La structure des comités s'affiche exactement comme dans l'image React
2. Toutes les interactions JavaScript fonctionnent
3. Les données sont récupérées depuis la base de données réelle
4. L'interface est responsive et moderne
5. Aucune erreur n'apparaît dans la console

## Prochaines Étapes

Une fois la validation réussie :
1. **Déploiement** : Configuration serveur de production
2. **Sécurité** : Audit de sécurité et permissions
3. **Formation** : Documentation utilisateur
4. **Maintenance** : Plan de sauvegarde et monitoring 