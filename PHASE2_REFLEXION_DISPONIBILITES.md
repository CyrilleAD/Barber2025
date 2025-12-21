# Phase 2 - Réflexion: Gestion des Disponibilités

## 📋 Contexte et Besoins

### Besoin métier
L'admin doit pouvoir gérer les créneaux horaires de 45 minutes pour permettre aux clients de réserver des rendez-vous.

### Contraintes identifiées
1. **Durée fixe**: Chaque créneau = exactement 45 minutes
2. **Unicité**: Pas de doublons (date + heure de début unique)
3. **Cohérence**: end_time doit être automatiquement calculé (start_time + 45min)
4. **État**: is_booked reflète si le créneau a une réservation
5. **Validation**: Pas de créneaux qui se chevauchent

## 🎯 Fonctionnalités à Implémenter

### 1. Vue Liste (Index)
**Route**: `GET /admin/availabilities`

**Besoins**:
- Afficher toutes les disponibilités futures (pas le passé)
- Filtrage par:
  - Date (calendrier)
  - Statut (libre/réservé)
  - Période (aujourd'hui, cette semaine, ce mois)
- Tri par date puis heure
- Pagination (20 par page)
- Indicateurs visuels:
  - Badge vert: Libre
  - Badge rouge: Réservé (avec nom du client si réservé)
- Actions rapides:
  - Voir détails
  - Modifier
  - Supprimer (seulement si non réservé)

**Données à afficher**:
```
Date | Heure début | Heure fin | Statut | Client (si réservé) | Actions
```

### 2. Vue Création (Create)
**Route**: `GET /admin/availabilities/create`

**Approches possibles**:

#### Option A: Création manuelle une par une ❌
- Admin saisit date + heure de début
- end_time calculé automatiquement
- Tedieux pour créer plusieurs créneaux

#### Option B: Création par plage horaire ✅ RECOMMANDÉ
- Admin sélectionne:
  - Date ou plage de dates
  - Heure de début (ex: 09:00)
  - Heure de fin (ex: 17:00)
  - Jours de la semaine (Lun, Mar, Mer, etc.)
- Système génère automatiquement tous les créneaux de 45min
- Gestion des pauses déjeuner (optionnel)

**Exemple**:
```
Date: 2025-12-23 au 2025-12-30
Horaires: 09:00 - 12:00 et 14:00 - 18:00
Jours: Lun, Mar, Mer, Jeu, Ven, Sam
→ Génère automatiquement ~36 créneaux/semaine
```

**Validation**:
- Date >= aujourd'hui
- Heure de début < Heure de fin
- Pas de conflits avec créneaux existants
- Vérifier la contrainte UNIQUE (date, start_time)

### 3. Vue Modification (Edit)
**Route**: `GET /admin/availabilities/{id}/edit`

**Restrictions**:
- ❌ NE PAS permettre de modifier si `is_booked = true`
- ✅ Permettre uniquement si créneau libre
- Modification possible:
  - Date
  - Heure de début (end_time recalculé automatiquement)
- Afficher un message clair si non modifiable

### 4. Suppression (Delete)
**Route**: `DELETE /admin/availabilities/{id}`

**Logique**:
- ❌ Interdire suppression si `is_booked = true`
- ✅ Permettre uniquement si créneau libre
- Confirmation avant suppression (modal)
- Message d'erreur clair si tentative de supprimer un créneau réservé

### 5. Vue Calendrier (Optionnel mais très utile)
**Route**: `GET /admin/availabilities/calendar`

**Avantages**:
- Vue mensuelle des disponibilités
- Clic sur une date pour voir/créer créneaux
- Indicateurs de couleur:
  - Vert: Journée avec créneaux libres
  - Orange: Partiellement réservé
  - Rouge: Tout réservé
  - Gris: Aucun créneau

## 🏗️ Architecture Technique

### Contrôleur
**Fichier**: `app/Http/Controllers/Admin/AvailabilityController.php`

**Méthodes**:
```php
index()          // Liste paginée avec filtres
create()         // Formulaire de création (génération par plage)
store()          // Traitement création (génération multiple)
show($id)        // Détails d'un créneau (optionnel)
edit($id)        // Formulaire modification
update($id)      // Traitement modification
destroy($id)     // Suppression (avec vérification is_booked)
calendar()       // Vue calendrier (optionnel)
```

### Request Validation
**Fichiers**: `app/Http/Requests/`

1. **StoreAvailabilityRequest** (création par plage):
```php
- start_date: required|date|after_or_equal:today
- end_date: required|date|after_or_equal:start_date
- start_time: required|date_format:H:i
- end_time: required|date_format:H:i|after:start_time
- days_of_week: required|array (0=dim, 1=lun, ..., 6=sam)
- break_start: nullable|date_format:H:i
- break_end: nullable|date_format:H:i|after:break_start
```

2. **UpdateAvailabilityRequest**:
```php
- date: required|date|after_or_equal:today
- start_time: required|date_format:H:i
- Vérifier is_booked = false avant update
```

### Service Layer (Recommandé)
**Fichier**: `app/Services/AvailabilityService.php`

**Responsabilités**:
```php
generateSlots($startDate, $endDate, $startTime, $endTime, $daysOfWeek, $breakStart, $breakEnd)
  → Retourne array de créneaux à créer
  → Gère la logique de calcul end_time (+45min)
  → Exclut les créneaux déjà existants
  → Gère les pauses déjeuner

canModify($availability)
  → Vérifie si is_booked = false

canDelete($availability)
  → Vérifie si is_booked = false

calculateEndTime($startTime)
  → Ajoute 45 minutes à start_time
```

### Vues Blade
**Structure**:
```
resources/views/admin/availabilities/
├── index.blade.php      (liste avec filtres)
├── create.blade.php     (formulaire génération par plage)
├── edit.blade.php       (formulaire modification simple)
├── calendar.blade.php   (vue calendrier - optionnel)
└── _partials/
    ├── filter-form.blade.php
    ├── table-row.blade.php
    └── delete-modal.blade.php
```

## 🔗 Intégration avec l'Existant

### 1. Routes
Ajouter dans `routes/web.php` (groupe admin protégé):
```php
Route::resource('availabilities', AvailabilityController::class);
Route::get('availabilities/calendar', [AvailabilityController::class, 'calendar'])
    ->name('availabilities.calendar');
```

### 2. Navigation
Mettre à jour `resources/views/layouts/admin.blade.php`:
```php
<a href="{{ route('admin.availabilities.index') }}">
    Disponibilités
</a>
```

### 3. Dashboard
Mettre à jour les liens "Actions rapides" dans `dashboard.blade.php`:
```php
<a href="{{ route('admin.availabilities.index') }}">
    Gérer les disponibilités
</a>
```

### 4. Modèle Availability
Ajouter méthodes utilitaires:
```php
// Vérifier si modifiable
public function isModifiable(): bool
{
    return !$this->is_booked;
}

// Obtenir le nom du client si réservé
public function getClientName(): ?string
{
    return $this->reservation?->user?->full_name;
}

// Accesseur pour affichage formaté
public function getFormattedSlotAttribute(): string
{
    return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
}
```

## 🎨 Expérience Utilisateur (UX)

### Création intelligente
1. Admin ouvre formulaire de création
2. Sélectionne période (ex: toute la semaine prochaine)
3. Définit horaires de travail (09:00-18:00)
4. Coche les jours (Lun-Sam)
5. Optionnel: Définit pause déjeuner (12:00-14:00)
6. Clique "Générer"
7. Aperçu des créneaux qui seront créés (nombre total)
8. Confirme → Tous les créneaux sont créés d'un coup

### Filtrage intelligent
- Boutons rapides: "Aujourd'hui", "Cette semaine", "Ce mois"
- Filtres: "Tous", "Libres seulement", "Réservés seulement"
- Barre de recherche par date

### Indicateurs visuels clairs
```
🟢 Libre      → Badge vert "Disponible"
🔴 Réservé    → Badge rouge "Réservé par: [Nom Client]"
```

### Messages de feedback
```
✅ "45 créneaux créés avec succès pour la période du 23/12 au 30/12"
✅ "Créneau modifié avec succès"
❌ "Impossible de supprimer: Ce créneau est réservé par Jean Dupont"
⚠️  "Attention: 12 créneaux existent déjà et n'ont pas été recréés"
```

## 🔒 Règles de Sécurité

1. **Middleware**: Toutes les routes protégées par middleware 'admin'
2. **Validation**: Form Requests avec règles strictes
3. **Autorisation**: Vérifier is_booked avant toute modification/suppression
4. **CSRF**: Protection automatique Laravel sur tous les formulaires
5. **Mass Assignment**: Seulement fillable fields
6. **SQL Injection**: Eloquent protège automatiquement

## 📊 Base de Données - Rappel Structure

```sql
availabilities
├── id (bigint PK)
├── date (date) - Indexé
├── start_time (time)
├── end_time (time)
├── is_booked (boolean, default: false) - Indexé
├── created_at
├── updated_at
└── UNIQUE(date, start_time)
```

## ✅ Checklist d'Implémentation

### Backend
- [ ] Créer AvailabilityController
- [ ] Créer StoreAvailabilityRequest
- [ ] Créer UpdateAvailabilityRequest
- [ ] Créer AvailabilityService (logique métier)
- [ ] Ajouter méthodes utilitaires au modèle Availability
- [ ] Configurer les routes
- [ ] Tester la génération multiple de créneaux

### Frontend
- [ ] Créer layout index avec filtres
- [ ] Créer formulaire de création (par plage)
- [ ] Créer formulaire de modification
- [ ] Ajouter modals de confirmation
- [ ] Mettre à jour la navigation
- [ ] Mettre à jour le dashboard
- [ ] Ajouter messages flash

### Tests Manuels
- [ ] Créer plusieurs créneaux d'un coup
- [ ] Filtrer par date/statut
- [ ] Modifier un créneau libre
- [ ] Tenter de modifier un créneau réservé (doit échouer)
- [ ] Supprimer un créneau libre
- [ ] Tenter de supprimer un créneau réservé (doit échouer)
- [ ] Vérifier unicité (date, start_time)
- [ ] Vérifier que end_time = start_time + 45min

## 🚀 Optimisations Futures (Hors scope Phase 2)

1. **Création récurrente**:
   - "Tous les lundis de janvier 09:00-18:00"

2. **Templates d'horaires**:
   - Sauvegarder des plages horaires réutilisables
   - "Mon horaire habituel" (Lun-Ven 09:00-18:00)

3. **Gestion des exceptions**:
   - Jours fériés
   - Vacances
   - Fermeture exceptionnelle

4. **Notifications**:
   - Alert si peu de créneaux disponibles
   - Rappel de créer créneaux pour la semaine suivante

## 🎯 Décision Finale

**Approche retenue**: Création par plage horaire avec génération automatique

**Justification**:
1. ✅ Gain de temps énorme pour l'admin
2. ✅ Moins d'erreurs (calcul automatique end_time)
3. ✅ UX fluide et professionnelle
4. ✅ Respecte toutes les contraintes métier
5. ✅ Extensible pour futures améliorations

**Prochaine étape**: Implémentation selon ce plan
