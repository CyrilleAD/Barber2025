# Phase 3 - Réflexion: Interface Publique de Réservation

## 📋 Contexte et Besoins

### Besoin métier
Les clients doivent pouvoir consulter les créneaux disponibles et réserver un rendez-vous de 45 minutes chez le barbier, sans avoir besoin de créer un compte.

### Utilisateurs cibles
- **Clients du barbier** (grand public)
- Pas de compte utilisateur requis
- Interface simple, mobile-friendly
- Processus de réservation rapide (2-3 étapes max)

### Contraintes identifiées
1. **Pas d'authentification client**: Les clients ne se connectent pas, ils remplissent juste un formulaire
2. **Données minimales**: Nom complet, téléphone, email optionnel
3. **Statut initial**: Toutes les réservations sont en statut "pending" (attente confirmation admin)
4. **Unicité**: Un créneau = une seule réservation possible
5. **Disponibilité**: Afficher seulement les créneaux futurs et libres (is_booked = false)
6. **Visibilité**: Le client voit les créneaux disponibles uniquement

## 🎯 User Flow (Parcours Utilisateur)

### Parcours Idéal
```
1. Client arrive sur le site
   ↓
2. Voit la page d'accueil avec bouton "Prendre rendez-vous"
   ↓
3. Voit un calendrier ou liste des dates disponibles
   ↓
4. Sélectionne une date
   ↓
5. Voit les créneaux horaires disponibles pour cette date
   ↓
6. Sélectionne un créneau
   ↓
7. Remplit ses coordonnées (nom, téléphone, email, note optionnelle)
   ↓
8. Confirme la réservation
   ↓
9. Reçoit une confirmation avec récapitulatif
   ↓
10. Admin reçoit notification et confirme/refuse
```

### Parcours Alternatifs
- **Aucun créneau disponible**: Afficher message "Aucune disponibilité pour le moment"
- **Créneau pris entre-temps**: Message d'erreur et proposition de choisir un autre créneau
- **Erreur de validation**: Afficher les erreurs sur le formulaire

## 🏗️ Architecture Technique

### 1. Contrôleur Public
**Fichier**: `app/Http/Controllers/BookingController.php`

**Responsabilités**:
```php
index()               // Page d'accueil publique
availabilities()      // Liste des dates avec disponibilités
selectDate($date)     // Afficher les créneaux pour une date
createReservation()   // Formulaire de réservation
storeReservation()    // Traitement de la réservation
confirmation($id)     // Page de confirmation après réservation
```

**Logique métier**:
- Afficher uniquement les créneaux futurs (date >= aujourd'hui)
- Afficher uniquement les créneaux libres (is_booked = false)
- Grouper par date pour faciliter la navigation
- Vérifier la disponibilité avant création (race condition)
- Créer le User si inexistant (basé sur téléphone)
- Créer la Reservation avec statut 'pending'
- Marquer Availability comme is_booked = true
- Transaction atomique pour éviter les doublons

### 2. Validation des Données
**Fichier**: `app/Http/Requests/StoreReservationRequest.php`

**Règles de validation**:
```php
availability_id: required|exists:availabilities,id
full_name: required|string|max:120
phone: required|string|max:40 (format français: 06/07 ou 01-09)
email: nullable|email|max:150
note: nullable|string|max:500
```

**Validations métier supplémentaires**:
- Vérifier que availability_id est bien disponible (is_booked = false)
- Vérifier que la date est future
- Nettoyer le numéro de téléphone (espaces, tirets)

### 3. Service Layer
**Fichier**: `app/Services/ReservationService.php`

**Méthodes**:
```php
getAvailableDates($startDate, $endDate)
  → Retourne les dates qui ont au moins 1 créneau libre
  → Groupé par date

getSlotsForDate($date)
  → Retourne tous les créneaux libres pour une date donnée
  → Triés par heure

findOrCreateUser($fullName, $phone, $email)
  → Cherche un user existant par téléphone
  → Sinon crée un nouveau user
  → Retourne l'instance User

createReservation($availabilityId, $userId, $note)
  → Vérifie disponibilité (double-check)
  → Crée la réservation (status: pending)
  → Marque availability as booked
  → Transaction DB
  → Retourne la Reservation

isAvailabilityStillAvailable($availabilityId)
  → Vérifie en temps réel si le créneau est libre
  → Protection contre race condition
```

### 4. Structure des Routes
**Fichier**: `routes/web.php`

```php
// Routes publiques (pas de middleware)
Route::get('/', [BookingController::class, 'index'])->name('home');
Route::get('/reserver', [BookingController::class, 'availabilities'])->name('booking.availabilities');
Route::get('/reserver/{date}', [BookingController::class, 'selectDate'])->name('booking.select-date');
Route::post('/reserver', [BookingController::class, 'storeReservation'])->name('booking.store');
Route::get('/confirmation/{reservation}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
```

### 5. Vues Blade

**Structure**:
```
resources/views/
├── layouts/
│   └── public.blade.php          (Layout pour le site public)
└── booking/
    ├── index.blade.php            (Page d'accueil)
    ├── availabilities.blade.php   (Sélection de la date)
    ├── select-date.blade.php      (Créneaux pour une date)
    └── confirmation.blade.php     (Confirmation après réservation)
```

**Design Pattern**:
- Layout séparé pour le public (différent de l'admin)
- Design moderne, responsive, mobile-first
- Palette de couleurs cohérente (bleu/blanc pour calme et confiance)

## 🎨 Interface Utilisateur Détaillée

### Page 1: Accueil (`index.blade.php`)
**Objectif**: Présentation du salon et call-to-action

**Contenu**:
```
┌─────────────────────────────────────────┐
│  🪒 BARBER BOOKING                      │
│  Votre salon de coiffure de confiance  │
│                                         │
│  [Photo hero du salon]                 │
│                                         │
│  ⏱️  Durée: 45 minutes                  │
│  📍 Adresse du salon                    │
│  📞 Téléphone                           │
│                                         │
│  [ 📅 PRENDRE RENDEZ-VOUS ]            │
│                                         │
└─────────────────────────────────────────┘
```

### Page 2: Sélection Date (`availabilities.blade.php`)
**Objectif**: Choisir une date parmi les jours disponibles

**Design Option A - Vue Calendrier** (Recommandé):
```
┌─────────────────────────────────────────┐
│  Choisissez une date                    │
│                                         │
│  Décembre 2025                          │
│  ┌─────┬─────┬─────┬─────┬─────┐      │
│  │ Lun │ Mar │ Mer │ Jeu │ Ven │      │
│  ├─────┼─────┼─────┼─────┼─────┤      │
│  │ [21]│ [22]│ [23]│ [24]│ [25]│      │
│  │  8  │  9  │  8  │  7  │  9  │      │ (nombre de créneaux)
│  └─────┴─────┴─────┴─────┴─────┘      │
│                                         │
│  Cliquez sur une date pour voir        │
│  les créneaux disponibles               │
└─────────────────────────────────────────┘
```

**Design Option B - Liste Simple**:
```
┌─────────────────────────────────────────┐
│  Dates disponibles                      │
│                                         │
│  ┌─────────────────────────────────┐   │
│  │ Vendredi 20 Décembre 2025       │   │
│  │ 8 créneaux disponibles          │   │
│  │ [ Voir les horaires → ]         │   │
│  └─────────────────────────────────┘   │
│                                         │
│  ┌─────────────────────────────────┐   │
│  │ Samedi 21 Décembre 2025         │   │
│  │ 9 créneaux disponibles          │   │
│  │ [ Voir les horaires → ]         │   │
│  └─────────────────────────────────┘   │
└─────────────────────────────────────────┘
```

**Décision**: Option A (Calendrier) pour UX moderne

### Page 3: Sélection Créneau (`select-date.blade.php`)
**Objectif**: Choisir l'heure précise

```
┌─────────────────────────────────────────┐
│  ← Retour                               │
│                                         │
│  Vendredi 20 Décembre 2025             │
│                                         │
│  Matin                                  │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐  │
│  │ 09:00   │ │ 09:45   │ │ 10:30   │  │
│  │ 09:45   │ │ 10:30   │ │ 11:15   │  │
│  └─────────┘ └─────────┘ └─────────┘  │
│                                         │
│  Après-midi                             │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐  │
│  │ 14:00   │ │ 14:45   │ │ 15:30   │  │
│  │ 14:45   │ │ 15:30   │ │ 16:15   │  │
│  └─────────┘ └─────────┘ └─────────┘  │
│                                         │
│  Cliquez sur un horaire                │
└─────────────────────────────────────────┘
```

**Au clic sur un créneau**: Modal ou page avec formulaire

### Page 4: Formulaire Réservation (Modal ou Section)
**Objectif**: Collecter les coordonnées

```
┌─────────────────────────────────────────┐
│  Confirmer votre réservation            │
│                                         │
│  📅 Vendredi 20 Décembre 2025           │
│  ⏰ 14:00 - 14:45                       │
│                                         │
│  ─────────────────────────────────────  │
│                                         │
│  Nom complet *                          │
│  [_____________________________]        │
│                                         │
│  Téléphone *                            │
│  [_____________________________]        │
│                                         │
│  Email (optionnel)                      │
│  [_____________________________]        │
│                                         │
│  Note ou demande spéciale               │
│  [_____________________________]        │
│  [_____________________________]        │
│                                         │
│  [ Annuler ]  [ Confirmer la RDV ]     │
└─────────────────────────────────────────┘
```

### Page 5: Confirmation (`confirmation.blade.php`)
**Objectif**: Rassurer le client

```
┌─────────────────────────────────────────┐
│  ✅ Réservation enregistrée !           │
│                                         │
│  Votre rendez-vous est en attente      │
│  de confirmation.                       │
│                                         │
│  ─────────────────────────────────────  │
│                                         │
│  📅 Date: Vendredi 20 Décembre 2025    │
│  ⏰ Heure: 14:00 - 14:45               │
│  👤 Nom: Jean Dupont                    │
│  📞 Tél: 06 12 34 56 78                │
│                                         │
│  ─────────────────────────────────────  │
│                                         │
│  ℹ️  L'admin va confirmer votre RDV    │
│  sous peu. Vous serez contacté         │
│  par téléphone.                         │
│                                         │
│  [ Retour à l'accueil ]                │
└─────────────────────────────────────────┘
```

## 🔒 Sécurité et Validations

### 1. Protection Race Condition
**Problème**: Deux clients réservent le même créneau simultanément

**Solution**:
```php
DB::transaction(function () use ($availabilityId, $userId, $note) {
    // Lock pessimiste sur la ligne availability
    $availability = Availability::where('id', $availabilityId)
        ->where('is_booked', false)
        ->lockForUpdate()
        ->first();

    if (!$availability) {
        throw new \Exception('Créneau plus disponible');
    }

    // Créer réservation
    $reservation = Reservation::create([...]);

    // Marquer comme réservé
    $availability->update(['is_booked' => true]);

    return $reservation;
});
```

### 2. Validation Téléphone
**Format acceptés**:
- 06 12 34 56 78
- 0612345678
- +33 6 12 34 56 78
- 07.12.34.56.78

**Nettoyage**:
```php
$phone = preg_replace('/[^0-9+]/', '', $request->phone);
```

### 3. Prévention Spam
**Mesures**:
- Limite de 3 réservations par téléphone/jour
- CAPTCHA optionnel (Google reCAPTCHA v3)
- Honeypot field (champ caché anti-bot)

### 4. Validation Côté Client
**JavaScript**:
- Vérification format téléphone en temps réel
- Validation email
- Compteur de caractères pour la note

## 📱 Responsive Design

### Mobile First
```css
/* Mobile (< 768px) */
- Navigation simplifiée
- Boutons full-width
- Grille 1 colonne pour créneaux
- Touch-friendly (min 44px tap targets)

/* Tablet (768px - 1024px) */
- Grille 2 colonnes pour créneaux
- Navigation horizontale

/* Desktop (> 1024px) */
- Grille 3-4 colonnes pour créneaux
- Layout sidebar + content
```

## 🔗 Intégration avec l'Existant

### 1. Base de Données
Utilise les tables existantes:
- `users` - Stockage des clients (sans auth)
- `availabilities` - Créneaux disponibles
- `reservations` - Réservations créées

### 2. Modèles Eloquent
Utilise les modèles existants:
- `User::class`
- `Availability::class`
- `Reservation::class`

Aucune modification nécessaire!

### 3. Workflow Complet
```
Client réserve (Phase 3)
    ↓
Reservation créée (status: pending)
    ↓
Availability marquée (is_booked: true)
    ↓
Admin voit dans dashboard (Phase 1)
    ↓
Admin confirme ou refuse (Phase 4)
    ↓
Email envoyé au client (Phase 5)
```

## 🎨 Design System

### Palette de Couleurs
```
Primaire:    #3B82F6 (Bleu confiance)
Secondaire:  #1F2937 (Gris foncé)
Success:     #10B981 (Vert)
Warning:     #F59E0B (Orange)
Error:       #EF4444 (Rouge)
Background:  #F9FAFB (Gris clair)
```

### Typographie
```
Titres:   Font Poppins (bold)
Corps:    Font Inter (regular)
Tailles:
  - H1: 2.5rem (40px)
  - H2: 2rem (32px)
  - Body: 1rem (16px)
  - Small: 0.875rem (14px)
```

### Composants Réutilisables
```
- Bouton primaire (CTA)
- Bouton secondaire
- Card créneau horaire
- Alerte/Message flash
- Modal de confirmation
- Formulaire groupe (label + input + error)
```

## 📊 Métriques et Optimisations

### Performance
- **Pagination**: 30 créneaux/page max
- **Caching**: Cache des dates disponibles (15 min)
- **Eager Loading**: `->with('availability')` pour éviter N+1
- **Index DB**: Sur (date, is_booked) pour requêtes rapides

### SEO (Optionnel)
- Meta description
- Schema.org markup pour LocalBusiness
- Open Graph pour partage social

## ✅ Checklist d'Implémentation

### Backend
- [ ] Créer ReservationService
- [ ] Créer BookingController
- [ ] Créer StoreReservationRequest
- [ ] Configurer les routes publiques
- [ ] Ajouter protection race condition
- [ ] Implémenter logique de réservation

### Frontend
- [ ] Créer layout public
- [ ] Page d'accueil (index)
- [ ] Page sélection date (calendrier)
- [ ] Page sélection créneau
- [ ] Modal/Form réservation
- [ ] Page confirmation
- [ ] Messages flash et erreurs
- [ ] Rendre responsive

### Tests
- [ ] Tester réservation complète
- [ ] Tester race condition (2 clients simultanés)
- [ ] Tester validation formulaire
- [ ] Tester créneaux déjà pris
- [ ] Tester responsive mobile
- [ ] Tester création User existant vs nouveau

## 🚀 Optimisations Futures (Hors scope Phase 3)

1. **Recherche intelligente**:
   - "Prochain créneau disponible"
   - Filtre par heure préférée (matin/après-midi)

2. **Rappels automatiques**:
   - SMS/Email 24h avant RDV

3. **Système d'annulation**:
   - Lien unique pour annuler
   - Libération automatique du créneau

4. **Multi-barbiers**:
   - Sélection du coiffeur
   - Calendrier par barbier

## 🎯 Décision Finale

**Approche retenue**: Interface publique simple en 3 étapes

**Justification**:
1. ✅ Pas de compte requis (friction minimale)
2. ✅ Process rapide (3 clics + formulaire)
3. ✅ Mobile-friendly (calendrier tactile)
4. ✅ Protection race condition (transaction DB)
5. ✅ Réutilise 100% des modèles existants
6. ✅ UX moderne et intuitive
7. ✅ Sécurisé et performant

**Flow final**:
```
Accueil → Sélection Date → Sélection Heure → Formulaire → Confirmation
   1           2                 3              4            5
```

**Prochaine étape**: Implémentation selon ce plan détaillé
