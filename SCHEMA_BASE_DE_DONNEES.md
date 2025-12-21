# 🗄️ SCHÉMA COMPLET DE LA BASE DE DONNÉES

## 📊 VUE D'ENSEMBLE

```
┌─────────────────────────────────────────────────────────────┐
│                    SYSTÈME DE RÉSERVATION                   │
│                      4 TABLES PRINCIPALES                   │
└─────────────────────────────────────────────────────────────┘
                              │
                ┌─────────────┼─────────────┐
                │             │             │
                ▼             ▼             ▼
         ┌──────────┐  ┌──────────┐  ┌──────────┐
         │  ADMIN   │  │  USERS   │  │AVAILABIL.│
         │          │  │(Clients) │  │ (Dispos) │
         └──────────┘  └──────────┘  └──────────┘
                              │             │
                              └─────┬───────┘
                                    ▼
                            ┌──────────────┐
                            │ RESERVATIONS │
                            │   (Lien)     │
                            └──────────────┘
```

---

## 📋 TABLE 1 : ADMIN

### Objectif
Stocker les informations de l'administrateur (le coiffeur)

### Structure

```sql
CREATE TABLE admin (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Détails des colonnes

| Colonne | Type | Contraintes | Description |
|---------|------|-------------|-------------|
| `id` | INT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique |
| `username` | VARCHAR(50) | NOT NULL, UNIQUE | Nom d'utilisateur pour connexion |
| `password` | VARCHAR(255) | NOT NULL | Mot de passe hashé (bcrypt) |
| `created_at` | TIMESTAMP | NULL | Date de création |
| `updated_at` | TIMESTAMP | NULL | Date de dernière modification |

### Index
- **PRIMARY KEY** : `id`
- **UNIQUE KEY** : `username`

### Exemple de données

| id | username | password | created_at | updated_at |
|----|----------|----------|------------|------------|
| 1 | admin | $2y$12$xYz... | 2025-12-20 10:00:00 | 2025-12-20 10:00:00 |

### Relations
- Aucune relation directe actuellement
- **Évolution future** : Ajouter `admin_id` dans `availabilities` pour gérer plusieurs coiffeurs

### Notes importantes
✅ Utilise le système d'authentification Laravel
✅ Password automatiquement hashé avec bcrypt
✅ Table au singulier (convention Laravel pour auth)

---

## 👥 TABLE 2 : USERS (Clients)

### Objectif
Stocker les informations des clients qui réservent

### Structure

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    email VARCHAR(150) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_phone (phone),
    INDEX idx_email (email)
);
```

### Détails des colonnes

| Colonne | Type | Contraintes | Description |
|---------|------|-------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique du client |
| `full_name` | VARCHAR(120) | NOT NULL | Nom complet (prénom + nom) |
| `phone` | VARCHAR(40) | NOT NULL | Numéro de téléphone |
| `email` | VARCHAR(150) | NULL | Email (optionnel) |
| `created_at` | TIMESTAMP | NULL | Date de première réservation |
| `updated_at` | TIMESTAMP | NULL | Date de dernière modification |

### Index
- **PRIMARY KEY** : `id`
- **INDEX** : `phone` (pour recherche rapide)
- **INDEX** : `email` (pour recherche rapide)

### Exemple de données

| id | full_name | phone | email | created_at |
|----|-----------|-------|-------|------------|
| 1 | Jean Dupont | +33612345678 | jean@email.com | 2025-12-20 09:00:00 |
| 2 | Marie Martin | +33698765432 | NULL | 2025-12-20 10:30:00 |
| 3 | Pierre Durand | +33623456789 | pierre@test.fr | 2025-12-21 14:15:00 |

### Relations
- **HAS MANY** → `reservations` (Un client peut avoir plusieurs réservations)

### Notes importantes
✅ `phone` est le vrai identifiant (utilisé pour détecter doublons)
✅ `email` est optionnel (certains clients n'ont pas d'email)
✅ Pas de système d'authentification (clients ne se connectent pas)
✅ Données conservées pour historique

### Requêtes courantes

**Trouver ou créer un client :**
```php
$user = User::firstOrCreate(
    ['phone' => '+33612345678'],
    [
        'full_name' => 'Jean Dupont',
        'email' => 'jean@email.com'
    ]
);
```

**Récupérer toutes les réservations d'un client :**
```php
$user = User::find(1);
$reservations = $user->reservations()->with('availability')->get();
```

---

## 📅 TABLE 3 : AVAILABILITIES (Disponibilités)

### Objectif
Stocker tous les créneaux horaires où le coiffeur est disponible

### Structure

```sql
CREATE TABLE availabilities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_booked BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_slot (date, start_time),
    INDEX idx_date (date),
    INDEX idx_is_booked (is_booked)
);
```

### Détails des colonnes

| Colonne | Type | Contraintes | Description |
|---------|------|-------------|-------------|
| `id` | INT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique |
| `date` | DATE | NOT NULL | Jour de la disponibilité |
| `start_time` | TIME | NOT NULL | Heure de début (ex: 10:00) |
| `end_time` | TIME | NOT NULL | Heure de fin (ex: 10:45) |
| `is_booked` | BOOLEAN | DEFAULT FALSE | Créneau réservé ou libre |
| `created_at` | TIMESTAMP | NULL | Date de création |
| `updated_at` | TIMESTAMP | NULL | Date de modification |

### Index et contraintes
- **PRIMARY KEY** : `id`
- **UNIQUE KEY** : `(date, start_time)` → Impossible de créer 2 créneaux identiques
- **INDEX** : `date` (recherche par date)
- **INDEX** : `is_booked` (filtrer créneaux libres)

### Règles métier

**Contrainte de durée :**
```
end_time DOIT toujours être = start_time + 45 minutes

Exemples valides :
- 09:00 → 09:45 ✅
- 14:30 → 15:15 ✅

Exemples invalides :
- 09:00 → 09:30 ❌ (trop court)
- 09:00 → 10:00 ❌ (trop long)
```

**Contrainte de chevauchement :**
```
Impossible d'avoir :
Créneau A : 10:00 - 10:45
Créneau B : 10:30 - 11:15  ❌ Chevauchement !

Valide :
Créneau A : 10:00 - 10:45
Créneau B : 10:45 - 11:30  ✅ Pas de chevauchement
```

### Exemple de données

| id | date | start_time | end_time | is_booked | created_at |
|----|------|------------|----------|-----------|------------|
| 1 | 2025-12-23 | 09:00:00 | 09:45:00 | 0 | 2025-12-20 08:00:00 |
| 2 | 2025-12-23 | 10:00:00 | 10:45:00 | 1 | 2025-12-20 08:00:00 |
| 3 | 2025-12-23 | 11:00:00 | 11:45:00 | 0 | 2025-12-20 08:00:00 |
| 4 | 2025-12-23 | 14:00:00 | 14:45:00 | 0 | 2025-12-20 08:00:00 |

### Relations
- **HAS ONE** → `reservation` (Une disponibilité peut avoir AU MAXIMUM une réservation)

### États possibles

```
ÉTAT 1 : Libre (is_booked = FALSE)
├─ Visible pour les clients
├─ Peut être réservé
└─ Peut être supprimé par admin

ÉTAT 2 : Réservé (is_booked = TRUE)
├─ Non visible pour les clients
├─ Ne peut plus être réservé
├─ Ne peut être supprimé (sauf si réservation annulée)
└─ Lié à une réservation active
```

### Requêtes courantes

**Créneaux disponibles pour une date :**
```php
$availabilities = Availability::where('date', '2025-12-23')
    ->where('is_booked', false)
    ->orderBy('start_time')
    ->get();
```

**Créneaux disponibles pour les 30 prochains jours :**
```php
$availabilities = Availability::where('date', '>=', Carbon::today())
    ->where('date', '<=', Carbon::today()->addDays(30))
    ->where('is_booked', false)
    ->orderBy('date')
    ->orderBy('start_time')
    ->get();
```

**Vérifier si un créneau existe déjà :**
```php
$exists = Availability::where('date', '2025-12-23')
    ->where('start_time', '10:00')
    ->exists();
```

---

## 🎫 TABLE 4 : RESERVATIONS

### Objectif
Lier un client à une disponibilité + gérer le statut de la réservation

### Structure

```sql
CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    availability_id INT UNSIGNED NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    note TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (availability_id) REFERENCES availabilities(id) ON DELETE CASCADE,

    INDEX idx_user_id (user_id),
    INDEX idx_availability_id (availability_id),
    INDEX idx_status (status)
);
```

### Détails des colonnes

| Colonne | Type | Contraintes | Description |
|---------|------|-------------|-------------|
| `id` | INT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique |
| `user_id` | BIGINT UNSIGNED | NOT NULL, FK → users.id | Qui a réservé |
| `availability_id` | INT UNSIGNED | NOT NULL, FK → availabilities.id | Quel créneau |
| `status` | ENUM | 'pending', 'confirmed', 'cancelled' | État de la réservation |
| `note` | TEXT | NULL | Demande spéciale du client |
| `created_at` | TIMESTAMP | NULL | Date de réservation |
| `updated_at` | TIMESTAMP | NULL | Date de modification |

### Relations et contraintes
- **FOREIGN KEY** : `user_id` → `users.id` (CASCADE on delete)
- **FOREIGN KEY** : `availability_id` → `availabilities.id` (CASCADE on delete)
- **INDEX** : `user_id` (recherche par client)
- **INDEX** : `availability_id` (recherche par créneau)
- **INDEX** : `status` (filtrer par statut)

### États possibles

```
┌──────────┐
│ PENDING  │ Nouvelle réservation, en attente de confirmation
└────┬─────┘
     │
     ├──→ Admin CONFIRME
     │        ↓
     │   ┌───────────┐
     │   │CONFIRMED  │ Réservation validée
     │   └───────────┘
     │
     └──→ Admin REFUSE ou Client annule
              ↓
         ┌───────────┐
         │CANCELLED  │ Réservation annulée
         └───────────┘
```

**PENDING (En attente) :**
- Réservation vient d'être créée
- Client attend confirmation
- Admin doit valider ou refuser
- `availability.is_booked = TRUE`

**CONFIRMED (Confirmé) :**
- Admin a validé la réservation
- Client est notifié
- Rendez-vous programmé
- `availability.is_booked = TRUE`

**CANCELLED (Annulé) :**
- Réservation annulée (par admin ou système)
- Créneau redevient libre
- `availability.is_booked = FALSE`

### Exemple de données

| id | user_id | availability_id | status | note | created_at |
|----|---------|-----------------|--------|------|------------|
| 1 | 1 | 2 | confirmed | Coupe + barbe | 2025-12-20 11:00:00 |
| 2 | 2 | 5 | pending | NULL | 2025-12-20 14:30:00 |
| 3 | 1 | 8 | cancelled | NULL | 2025-12-19 09:00:00 |

### Relations

**Vers User :**
```php
// Dans Reservation.php
public function user() {
    return $this->belongsTo(User::class);
}

// Utilisation
$reservation = Reservation::find(1);
$clientName = $reservation->user->full_name;
```

**Vers Availability :**
```php
// Dans Reservation.php
public function availability() {
    return $this->belongsTo(Availability::class);
}

// Utilisation
$reservation = Reservation::find(1);
$date = $reservation->availability->date;
$heure = $reservation->availability->start_time;
```

### Requêtes courantes

**Réservations en attente :**
```php
$pending = Reservation::where('status', 'pending')
    ->with(['user', 'availability'])
    ->orderBy('created_at', 'desc')
    ->get();
```

**Réservations d'aujourd'hui :**
```php
$today = Reservation::whereHas('availability', function($q) {
    $q->where('date', Carbon::today());
})->with(['user', 'availability'])->get();
```

**Historique d'un client :**
```php
$reservations = Reservation::where('user_id', 1)
    ->with('availability')
    ->orderBy('created_at', 'desc')
    ->get();
```

### Triggers automatiques

**Lors de la création d'une réservation :**
```
1. Vérifier que availability.is_booked = FALSE
2. Créer la réservation avec status = 'pending'
3. Mettre availability.is_booked = TRUE
4. Envoyer email à admin (nouvelle réservation)
5. Envoyer email au client (confirmation)
```

**Lors de l'annulation :**
```
1. Mettre reservation.status = 'cancelled'
2. Mettre availability.is_booked = FALSE
3. Envoyer email au client (annulation)
```

---

## 🔗 SCHÉMA RELATIONNEL COMPLET

```
┌─────────────────────┐
│       ADMIN         │
│─────────────────────│
│ PK  id              │
│     username (UQ)   │
│     password        │
│     created_at      │
│     updated_at      │
└─────────────────────┘
         │
         │ (1 admin gère N disponibilités)
         │ [Relation implicite, pas de FK]
         │
         ▼
┌─────────────────────────┐
│    AVAILABILITIES       │
│─────────────────────────│
│ PK  id                  │
│     date                │
│     start_time          │
│     end_time            │
│     is_booked           │
│     created_at          │
│     updated_at          │
│ UQ  (date, start_time)  │
└─────────────────────────┘
         │
         │ 1
         │
         │ (1 dispo a 0-1 réservation)
         │
         ▼
┌─────────────────────────┐
│     RESERVATIONS        │
│─────────────────────────│
│ PK  id                  │
│ FK  user_id         ────┼──┐
│ FK  availability_id     │  │
│     status              │  │
│     note                │  │
│     created_at          │  │
│     updated_at          │  │
└─────────────────────────┘  │
         │                   │
         │ N                 │
         │                   │
         │ (N réservations   │
         │  pour 1 user)     │
         │                   │
         ▼                   │
┌─────────────────────┐      │
│       USERS         │◄─────┘
│─────────────────────│
│ PK  id              │
│     full_name       │
│     phone           │
│     email           │
│     created_at      │
│     updated_at      │
└─────────────────────┘
```

### Lecture du schéma

**1 → N (One-to-Many) :**
```
users → reservations
Un client peut avoir PLUSIEURS réservations
Une réservation appartient à UN SEUL client
```

**1 → 0..1 (One-to-Zero-or-One) :**
```
availabilities → reservations
Une dispo peut avoir ZÉRO ou UNE réservation
Une réservation concerne UNE SEULE dispo
```

**Cascade DELETE :**
```
Si User supprimé → Ses réservations sont supprimées
Si Availability supprimée → Sa réservation est supprimée
```

---

## 📊 VOLUMÉTRIE ESTIMÉE

### Première année (1 coiffeur)

| Table | Nombre de lignes | Croissance |
|-------|------------------|------------|
| `admin` | 1 | Fixe |
| `users` | ~200 | +10-20/mois |
| `availabilities` | ~500 | +50-100/mois |
| `reservations` | ~600 | +50-100/mois |

**Total :** ~1300 lignes

### Après 3 ans

| Table | Nombre de lignes | Taille estimée |
|-------|------------------|----------------|
| `admin` | 1 | < 1 KB |
| `users` | ~600 | ~50 KB |
| `availabilities` | ~1500 | ~200 KB |
| `reservations` | ~1800 | ~300 KB |

**Total :** ~550 KB (insignifiant)

**Conclusion :** Aucun problème de performance prévisible.

---

## 🔐 SÉCURITÉ ET INTÉGRITÉ

### Contraintes d'intégrité

✅ **Clés primaires** sur toutes les tables
✅ **Clés étrangères** avec CASCADE
✅ **Index** sur colonnes de recherche fréquente
✅ **Contraintes UNIQUE** pour éviter doublons

### Validation applicative

**Au niveau Laravel (en plus de la BDD) :**
```php
// Validation lors de création de réservation
$request->validate([
    'user_id' => 'required|exists:users,id',
    'availability_id' => 'required|exists:availabilities,id',
    'note' => 'nullable|string|max:500'
]);

// Vérification que la dispo est libre
$availability = Availability::where('id', $id)
    ->where('is_booked', false)
    ->lockForUpdate()
    ->firstOrFail();
```

### Protection contre race conditions

**Problème :**
```
Client A réserve créneau 10h
Client B réserve créneau 10h EN MÊME TEMPS
→ Double booking possible !
```

**Solution : Transaction avec Lock**
```php
DB::transaction(function () use ($data) {
    $availability = Availability::where('id', $data['availability_id'])
        ->where('is_booked', false)
        ->lockForUpdate() // ← VERROUILLE la ligne
        ->firstOrFail();

    // Créer réservation et marquer dispo comme réservée
});
```

---

## 🎯 ÉVOLUTIONS FUTURES

### Court terme (3-6 mois)

**Ajouter column `admin_id` dans availabilities :**
```sql
ALTER TABLE availabilities
ADD COLUMN admin_id INT UNSIGNED NULL,
ADD FOREIGN KEY (admin_id) REFERENCES admin(id);
```

**Pourquoi ?**
- Préparer la gestion de plusieurs coiffeurs
- Chaque dispo est liée à un coiffeur spécifique

### Moyen terme (6-12 mois)

**Table `services` :**
```sql
CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    duration INT NOT NULL, -- en minutes
    price DECIMAL(10, 2) NOT NULL,
    description TEXT
);
```

**Modifier `availabilities` :**
```sql
ALTER TABLE availabilities
ADD COLUMN service_id INT UNSIGNED NULL,
ADD FOREIGN KEY (service_id) REFERENCES services(id);
```

**Pourquoi ?**
- Gérer différents types de services (coupe simple, coupe+barbe, coloration)
- Durées variables selon le service
- Tarification différente

### Long terme (12+ mois)

**Table `payments` :**
```sql
CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'refunded'),
    stripe_payment_id VARCHAR(255),
    created_at TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);
```

**Pourquoi ?**
- Demander un acompte pour éviter no-shows
- Tracer les paiements

---

## ✅ CHECKLIST DE VALIDATION

### Structure
- [ ] 4 tables créées (admin, users, availabilities, reservations)
- [ ] Toutes les colonnes présentes
- [ ] Types de données corrects
- [ ] Clés primaires définies
- [ ] Index créés

### Relations
- [ ] Foreign keys configurées
- [ ] Cascade DELETE activé
- [ ] Relations Eloquent dans les modèles

### Contraintes
- [ ] `admin.username` UNIQUE
- [ ] `(availabilities.date, availabilities.start_time)` UNIQUE
- [ ] Enum `status` avec 3 valeurs

### Tests
- [ ] Insertion dans chaque table fonctionne
- [ ] Relations fonctionnent (avec tinker)
- [ ] Cascade delete fonctionne

---

**Votre base de données est maintenant prête ! 🎉**
