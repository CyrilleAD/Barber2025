# ANALYSE COMPLÈTE - SYSTÈME DE RÉSERVATION POUR SALON DE COIFFURE

## 📋 TABLE DES MATIÈRES
1. [Vue d'ensemble du projet](#vue-densemble-du-projet)
2. [Analyse de l'existant](#analyse-de-lexistant)
3. [Logique métier détaillée](#logique-métier-détaillée)
4. [Architecture de la base de données](#architecture-de-la-base-de-données)
5. [Flux de travail complets](#flux-de-travail-complets)
6. [Problèmes détectés et solutions](#problèmes-détectés-et-solutions)
7. [APIs et services externes nécessaires](#apis-et-services-externes-nécessaires)
8. [Plan de développement par phases](#plan-de-développement-par-phases)

---

## 1. VUE D'ENSEMBLE DU PROJET

### 1.1 Objectif principal
Créer un système de gestion de réservations pour un salon de coiffure permettant :
- À l'administrateur (le coiffeur) de gérer ses disponibilités
- Aux clients de réserver des créneaux disponibles
- Une communication bidirectionnelle entre admin et clients

### 1.2 Contexte d'apprentissage
Ce projet sert à votre formation en :
- **Laravel** (framework PHP principal)
- **AJAX** (pour les interactions asynchrones)
- **Gestion de base de données relationnelle**
- **Architecture MVC (Model-View-Controller)**

### 1.3 Contraintes métier
- **Durée d'une coiffure** : 45 minutes fixe
- **Authentification simple** : Mot de passe basique pour l'admin (pas de système complexe)
- **Clients non authentifiés** : Les clients n'ont pas de compte, ils fournissent juste leurs infos lors de la réservation

---

## 2. ANALYSE DE L'EXISTANT

### 2.1 État actuel du projet

#### Configuration détectée :
```
- Framework : Laravel 12.0 (version très récente)
- PHP : 8.2+
- Base de données : MySQL (barber_booking_cl)
- Serveur : localhost (127.0.0.1:3306)
- Environnement : Développement local
```

#### Fichiers de migration existants :
✅ `create_admin_table.php` - Table pour l'administrateur
✅ `create_users_table.php` - Table pour les clients
✅ `create_availabilities_table.php` - Table pour les disponibilités
✅ `create_reservations_table.php` - Table pour les réservations
✅ `add_foreign_keys_to_reservations_table.php` - Relations entre tables

#### Modèles Eloquent détectés :
✅ `User.php` - Modèle pour les clients
✅ `Admin.php` - Modèle pour l'admin
✅ `Avaibilities.php` - Modèle pour les disponibilités (ATTENTION: faute d'orthographe)
✅ `Reservations.php` - Modèle pour les réservations

### 2.2 Observations importantes

#### ⚠️ INCOHÉRENCES DÉTECTÉES :

**1. Conflit dans la table `users` :**
- La migration personnalisée crée : `full_name`, `phone`, `email`
- Le modèle User (Laravel par défaut) attend : `name`, `email`, `password`
- **PROBLÈME** : Les colonnes ne correspondent pas !

**2. Duplication de migration `users` :**
- `0001_01_01_000000_create_users_table.php` (migration Laravel par défaut)
- `2025_12_20_061103_create_users_table.php` (migration personnalisée)
- **PROBLÈME** : Conflit de création de table !

**3. Faute d'orthographe :**
- Fichier : `Avaibilities.php` devrait être `Availabilities.php`

**4. Absence de système d'authentification pour l'admin :**
- Table admin existe mais pas de système de login configuré

---

## 3. LOGIQUE MÉTIER DÉTAILLÉE

### 3.1 Acteurs du système

#### 3.1.1 L'ADMINISTRATEUR (Le Coiffeur)
**Rôle** : Gérer son emploi du temps et ses rendez-vous

**Responsabilités** :
1. Se connecter à l'interface d'administration
2. Créer/Modifier/Supprimer ses disponibilités
3. Voir tous les rendez-vous (en temps réel)
4. Confirmer ou annuler des réservations
5. Reprogrammer des rendez-vous
6. Recevoir des notifications (email/SMS) pour nouvelles réservations

**Cas d'usage typiques** :
- "Je veux ajouter mes horaires pour la semaine prochaine"
- "Je dois annuler mes rendez-vous de jeudi car je suis malade"
- "Je veux voir qui vient aujourd'hui"
- "Je veux déplacer le rendez-vous de 14h à 15h"

#### 3.1.2 LE CLIENT
**Rôle** : Réserver un créneau pour se faire coiffer

**Responsabilités** :
1. Consulter les disponibilités du coiffeur
2. Sélectionner un créneau disponible
3. Remplir ses informations (nom, téléphone, email)
4. Confirmer sa réservation
5. Recevoir une confirmation (email/SMS)

**Cas d'usage typiques** :
- "Je veux me faire couper les cheveux mardi prochain"
- "Quels sont les créneaux disponibles cette semaine ?"
- "Je veux réserver pour 10h le samedi"

### 3.2 Concepts métier essentiels

#### 3.2.1 DISPONIBILITÉ (Availability)
**Définition** : Un créneau temporel où le coiffeur est disponible pour travailler

**Propriétés** :
- Date (ex: 2025-12-25)
- Heure de début (ex: 09:00)
- Heure de fin (ex: 09:45) - **Toujours 45 minutes après le début**
- Statut : Libre ou Réservé

**Règles métier** :
1. Une disponibilité = 45 minutes exactement
2. Pas de chevauchement de créneaux
3. Ne peut pas créer de disponibilité dans le passé
4. Une fois réservée, la disponibilité ne peut plus être réservée par un autre client

**Exemples** :
```
Lundi 22/12/2025
- 09:00 - 09:45 (Libre)
- 10:00 - 10:45 (Réservé par Jean Dupont)
- 11:00 - 11:45 (Libre)
- 14:00 - 14:45 (Libre)
```

#### 3.2.2 RÉSERVATION (Reservation)
**Définition** : Lien entre un client et une disponibilité

**Propriétés** :
- Client (qui réserve)
- Disponibilité (quel créneau)
- Statut : En attente / Confirmé / Annulé
- Note optionnelle (ex: "Coupe + barbe")
- Date de création

**États possibles** :
1. **PENDING (En attente)** : Réservation créée, en attente de confirmation admin
2. **CONFIRMED (Confirmé)** : Admin a validé la réservation
3. **CANCELLED (Annulé)** : Réservation annulée (par admin ou automatiquement)

**Règles métier** :
1. Un client peut avoir plusieurs réservations (passées et futures)
2. Une disponibilité ne peut avoir qu'UNE SEULE réservation active
3. Si réservation annulée, la disponibilité redevient libre
4. Notification automatique lors de changement de statut

#### 3.2.3 CLIENT (User)
**Définition** : Personne qui souhaite prendre rendez-vous

**Informations requises** :
- Nom complet (obligatoire)
- Numéro de téléphone (obligatoire) - pour rappeler en cas de problème
- Email (optionnel) - pour envoyer confirmations

**Point important** :
Les clients n'ont PAS de compte utilisateur. Ils fournissent leurs infos à chaque réservation.
Cependant, on garde l'historique pour :
- Éviter les doublons (même téléphone = même personne)
- Voir l'historique des rendez-vous
- Identifier les clients réguliers vs nouveaux

---

## 4. ARCHITECTURE DE LA BASE DE DONNÉES

### 4.1 Schéma relationnel

```
┌─────────────────┐
│     ADMIN       │
├─────────────────┤
│ id (PK)         │
│ username        │
│ password        │
│ created_at      │
│ updated_at      │
└─────────────────┘
         │
         │ (administre)
         │
         ▼
┌─────────────────────────┐
│   AVAILABILITIES        │
├─────────────────────────┤
│ id (PK)                 │
│ date                    │
│ start_time              │
│ end_time                │
│ is_booked               │
│ created_at              │
│ updated_at              │
└─────────────────────────┘
         │
         │ (est réservé via)
         │
         ▼
┌─────────────────────────┐
│    RESERVATIONS         │
├─────────────────────────┤
│ id (PK)                 │
│ user_id (FK) ────────┐  │
│ availability_id (FK)  │  │
│ status                │  │
│ note                  │  │
│ created_at            │  │
│ updated_at            │  │
└───────────────────────│──┘
                        │
                        │
                        ▼
                ┌─────────────────┐
                │     USERS       │
                ├─────────────────┤
                │ id (PK)         │
                │ full_name       │
                │ phone           │
                │ email           │
                │ created_at      │
                │ updated_at      │
                └─────────────────┘
```

### 4.2 Description détaillée des tables

#### 4.2.1 Table `admin`
**Objectif** : Stocker les informations du coiffeur administrateur

```sql
Colonnes :
- id : INT, Clé primaire auto-incrémentée
- username : VARCHAR(50), Unique, Identifiant de connexion
- password : VARCHAR(255), Mot de passe hashé
- created_at : TIMESTAMP
- updated_at : TIMESTAMP

Contraintes :
- username UNIQUE
- password doit être hashé (bcrypt)

Exemple de donnée :
id | username  | password                          | created_at          | updated_at
1  | admin     | $2y$12$xYz...                       | 2025-12-20 10:00:00 | 2025-12-20 10:00:00
```

**Pourquoi cette table ?**
Même si c'est "simple", on sépare admin et users car :
- Droits différents (admin peut tout faire, users sont passifs)
- Authentification différente (admin a login/password, users non)
- Évolutivité (plus tard, plusieurs coiffeurs possibles)

#### 4.2.2 Table `users` (Clients)
**Objectif** : Stocker les informations des clients

```sql
Colonnes :
- id : INT, Clé primaire auto-incrémentée
- full_name : VARCHAR(120), Nom complet du client
- phone : VARCHAR(40), Numéro de téléphone
- email : VARCHAR(150), Nullable, Email optionnel
- created_at : TIMESTAMP
- updated_at : TIMESTAMP

Contraintes :
- full_name NOT NULL
- phone NOT NULL (car indispensable pour contact)
- email NULL OK (optionnel)

Exemple de données :
id | full_name       | phone         | email              | created_at
1  | Jean Dupont     | +33612345678  | jean@email.com     | 2025-12-20 09:00:00
2  | Marie Martin    | +33698765432  | NULL               | 2025-12-20 10:30:00
```

**Points importants :**
- Pas de password : les clients ne se connectent pas
- Phone est la vraie clé d'identification (on peut rechercher par téléphone)
- Email optionnel mais recommandé (pour notifications)

#### 4.2.3 Table `availabilities` (Disponibilités)
**Objectif** : Stocker tous les créneaux où le coiffeur est disponible

```sql
Colonnes :
- id : INT, Clé primaire auto-incrémentée
- date : DATE, Jour de la disponibilité
- start_time : TIME, Heure de début
- end_time : TIME, Heure de fin (toujours +45min)
- is_booked : BOOLEAN, Default FALSE, Indique si réservé
- created_at : TIMESTAMP
- updated_at : TIMESTAMP

Contraintes :
- date >= CURRENT_DATE (pas de dispo dans le passé)
- end_time = start_time + 45 minutes
- Combinaison (date, start_time) UNIQUE

Exemple de données :
id | date       | start_time | end_time | is_booked | created_at
1  | 2025-12-23 | 09:00:00   | 09:45:00 | 0         | 2025-12-20 08:00:00
2  | 2025-12-23 | 10:00:00   | 10:45:00 | 1         | 2025-12-20 08:00:00
3  | 2025-12-23 | 11:00:00   | 11:45:00 | 0         | 2025-12-20 08:00:00
```

**Logique de gestion :**
1. Admin crée des disponibilités (batch ou une par une)
2. is_booked = FALSE par défaut
3. Quand client réserve : is_booked passe à TRUE
4. Si réservation annulée : is_booked repasse à FALSE

**Évolution possible :**
On pourrait ajouter :
- `admin_id` : pour gérer plusieurs coiffeurs
- `service_type` : coupe simple, coupe+barbe, etc.
- `price` : tarif du service

#### 4.2.4 Table `reservations` (Réservations)
**Objectif** : Lien entre clients et disponibilités + gestion du statut

```sql
Colonnes :
- id : INT, Clé primaire auto-incrémentée
- user_id : INT, Foreign Key vers users(id)
- availability_id : INT, Foreign Key vers availabilities(id)
- status : ENUM('pending', 'confirmed', 'cancelled'), Statut de la réservation
- note : TEXT, Nullable, Note/demande spéciale du client
- created_at : TIMESTAMP
- updated_at : TIMESTAMP

Contraintes :
- user_id FOREIGN KEY REFERENCES users(id) ON DELETE CASCADE
- availability_id FOREIGN KEY REFERENCES availabilities(id) ON DELETE CASCADE
- availability_id UNIQUE (une dispo = une réservation max)
- status DEFAULT 'pending'

Exemple de données :
id | user_id | availability_id | status    | note              | created_at
1  | 1       | 2               | confirmed | Coupe classique   | 2025-12-20 11:00:00
2  | 2       | 5               | pending   | NULL              | 2025-12-20 14:30:00
3  | 1       | 8               | cancelled | NULL              | 2025-12-19 09:00:00
```

**Cycle de vie d'une réservation :**
```
1. Client réserve → Status = 'pending'
2. Admin reçoit notification
3. Admin confirme → Status = 'confirmed'
   OU
   Admin refuse → Status = 'cancelled'
4. Si 'cancelled' → availability.is_booked = FALSE
```

### 4.3 Relations entre tables

**1. users → reservations (One-to-Many)**
- Un client peut avoir plusieurs réservations
- Une réservation appartient à un seul client
- Si client supprimé → ses réservations sont supprimées (CASCADE)

**2. availabilities → reservations (One-to-One)**
- Une disponibilité peut avoir au maximum UNE réservation active
- Une réservation concerne UNE disponibilité
- Si disponibilité supprimée → réservation supprimée (CASCADE)

**3. admin → availabilities (implicite)**
- Actuellement pas de FK directe
- Logique : l'admin unique crée toutes les dispos
- **À améliorer** : Ajouter `admin_id` dans availabilities pour multi-coiffeurs

### 4.4 Index et performance

**Index recommandés :**
```sql
-- Sur users
CREATE INDEX idx_users_phone ON users(phone);
CREATE INDEX idx_users_email ON users(email);

-- Sur availabilities
CREATE INDEX idx_avail_date_time ON availabilities(date, start_time);
CREATE INDEX idx_avail_is_booked ON availabilities(is_booked);

-- Sur reservations
CREATE INDEX idx_reservations_status ON reservations(status);
CREATE INDEX idx_reservations_user_id ON reservations(user_id);
CREATE INDEX idx_reservations_availability_id ON reservations(availability_id);
```

**Pourquoi ces index ?**
- Recherche rapide de disponibilités par date
- Filtrage des créneaux libres (is_booked = FALSE)
- Recherche de client par téléphone
- Tri des réservations par statut

---

## 5. FLUX DE TRAVAIL COMPLETS

### 5.1 FLUX ADMIN : Création de disponibilités

**Scénario** : Le coiffeur veut ajouter ses horaires de travail pour la semaine

**Étapes détaillées :**

```
1. CONNEXION ADMIN
   │
   ├─ Admin va sur /admin/login
   ├─ Saisit username + password
   ├─ Laravel vérifie credentials
   │  ├─ Si OK → Session créée → Redirection /admin/dashboard
   │  └─ Si KO → Message erreur → Reste sur /admin/login
   │
2. ACCÈS AU DASHBOARD
   │
   ├─ Dashboard affiche :
   │  ├─ Calendrier du mois en cours
   │  ├─ Liste des rendez-vous du jour
   │  ├─ Statistiques (nombre de RDV cette semaine, etc.)
   │  └─ Bouton "Gérer mes disponibilités"
   │
3. PAGE GESTION DISPONIBILITÉS
   │
   ├─ Admin clique "Gérer mes disponibilités"
   ├─ Affichage d'un formulaire :
   │  ├─ Sélecteur de date (date picker)
   │  ├─ Heure de début (ex: 09:00)
   │  ├─ Heure de fin (calculée auto : 09:45)
   │  └─ Option "Créer plusieurs créneaux" (mode batch)
   │
4. CRÉATION SIMPLE (1 créneau)
   │
   ├─ Admin choisit : Date = 2025-12-23, Début = 10:00
   ├─ Fin auto-calculée : 10:45
   ├─ Clique "Ajouter"
   ├─ AJAX envoie requête POST /admin/availabilities
   │  │
   │  ├─ Controller reçoit :
   │  │  {
   │  │    date: '2025-12-23',
   │  │    start_time: '10:00',
   │  │    end_time: '10:45'
   │  │  }
   │  │
   │  ├─ VALIDATIONS :
   │  │  ├─ Date >= aujourd'hui ? ✓
   │  │  ├─ end_time = start_time + 45min ? ✓
   │  │  ├─ Pas de chevauchement ? ✓
   │  │  └─ Format valide ? ✓
   │  │
   │  ├─ Si validations OK :
   │  │  ├─ INSERT dans table availabilities
   │  │  ├─ Retour JSON : { success: true, availability: {...} }
   │  │  └─ Frontend met à jour calendrier (sans rechargement)
   │  │
   │  └─ Si erreur :
   │     ├─ Retour JSON : { success: false, errors: [...] }
   │     └─ Affichage message erreur
   │
5. CRÉATION BATCH (plusieurs créneaux)
   │
   ├─ Admin active "Mode batch"
   ├─ Choisit :
   │  ├─ Date de début : 2025-12-23
   │  ├─ Date de fin : 2025-12-27 (5 jours)
   │  ├─ Horaires : 09:00 à 17:00
   │  └─ Pause : 12:00 à 14:00
   │
   ├─ Système calcule automatiquement tous les créneaux :
   │  │
   │  │ 23/12 : 09:00, 09:45, 10:30, 11:15 | 14:00, 14:45, 15:30, 16:15
   │  │ 24/12 : 09:00, 09:45, 10:30, 11:15 | 14:00, 14:45, 15:30, 16:15
   │  │ ... (même chose pour chaque jour)
   │  │
   │  │ Total : 40 créneaux
   │
   ├─ Affiche prévisualisation
   ├─ Admin confirme
   ├─ AJAX envoie POST /admin/availabilities/batch
   ├─ Backend crée tous les créneaux en une transaction
   └─ Retour : { success: true, count: 40 }
```

**Code conceptuel (pseudo-code) :**
```php
// Controller : AdminAvailabilityController.php

public function store(Request $request) {
    // 1. Validation
    $validated = $request->validate([
        'date' => 'required|date|after_or_equal:today',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time'
    ]);

    // 2. Vérification durée = 45min
    $start = Carbon::parse($validated['start_time']);
    $end = Carbon::parse($validated['end_time']);
    if ($end->diffInMinutes($start) !== 45) {
        return response()->json(['error' => 'Durée doit être 45min'], 422);
    }

    // 3. Vérification pas de chevauchement
    $overlap = Availability::where('date', $validated['date'])
        ->where(function($q) use ($validated) {
            $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
              ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
        })
        ->exists();

    if ($overlap) {
        return response()->json(['error' => 'Créneau chevauche une dispo existante'], 422);
    }

    // 4. Création
    $availability = Availability::create($validated);

    // 5. Retour
    return response()->json(['success' => true, 'data' => $availability]);
}
```

### 5.2 FLUX CLIENT : Réservation d'un créneau

**Scénario** : Un client veut réserver pour mardi prochain à 14h

**Étapes détaillées :**

```
1. ACCÈS AU SITE PUBLIC
   │
   ├─ Client va sur www.moncoiffeur.com
   ├─ Page d'accueil affiche :
   │  ├─ Présentation du salon
   │  ├─ Services proposés
   │  ├─ Bouton "Prendre rendez-vous"
   │  └─ Coordonnées du salon
   │
2. PAGE DE RÉSERVATION
   │
   ├─ Client clique "Prendre rendez-vous"
   ├─ Redirection vers /booking
   ├─ Affichage :
   │  ├─ Calendrier des 30 prochains jours
   │  ├─ Jours avec dispos = en vert
   │  ├─ Jours sans dispos = en gris
   │  └─ Jours passés = désactivés
   │
3. SÉLECTION DE LA DATE
   │
   ├─ Client clique sur "Mardi 24/12"
   ├─ AJAX GET /api/availabilities?date=2025-12-24
   │  │
   │  ├─ Backend :
   │  │  SELECT * FROM availabilities
   │  │  WHERE date = '2025-12-24'
   │  │  AND is_booked = FALSE
   │  │  ORDER BY start_time ASC
   │  │
   │  └─ Retour : [
   │      { id: 10, start_time: "09:00", end_time: "09:45" },
   │      { id: 11, start_time: "10:00", end_time: "10:45" },
   │      { id: 14, start_time: "14:00", end_time: "14:45" },
   │      ...
   │    ]
   │
   ├─ Frontend affiche liste des créneaux disponibles :
   │  │
   │  │ Créneaux disponibles pour le mardi 24 décembre :
   │  │ ○ 09:00 - 09:45
   │  │ ○ 10:00 - 10:45
   │  │ ○ 14:00 - 14:45  ← Client sélectionne celui-ci
   │  │ ○ 15:00 - 15:45
   │
4. FORMULAIRE INFORMATIONS CLIENT
   │
   ├─ Client clique sur "14:00 - 14:45"
   ├─ Apparition d'un formulaire :
   │  │
   │  │ Vos informations :
   │  │ ┌─────────────────────────────┐
   │  │ │ Nom complet * : [________] │
   │  │ │ Téléphone *   : [________] │
   │  │ │ Email        : [________] │
   │  │ │ Note (opt.)  : [________] │
   │  │ │                             │
   │  │ │ [Confirmer ma réservation] │
   │  │ └─────────────────────────────┘
   │
5. SOUMISSION DE LA RÉSERVATION
   │
   ├─ Client remplit et clique "Confirmer"
   ├─ Validation côté frontend :
   │  ├─ Nom complet renseigné ? ✓
   │  ├─ Téléphone valide (format) ? ✓
   │  ├─ Email valide (si renseigné) ? ✓
   │
   ├─ AJAX POST /api/reservations
   │  │
   │  │ Payload :
   │  │ {
   │  │   availability_id: 14,
   │  │   full_name: "Jean Dupont",
   │  │   phone: "+33612345678",
   │  │   email: "jean@email.com",
   │  │   note: "Coupe + barbe"
   │  │ }
   │  │
   │  ├─ Backend ReservationController :
   │  │  │
   │  │  ├─ TRANSACTION SQL COMMENCE
   │  │  │
   │  │  ├─ 1. Vérifier que availability_id existe et is_booked = FALSE
   │  │  │     (Sécurité : éviter double booking)
   │  │  │
   │  │  ├─ 2. Chercher si user existe (par téléphone)
   │  │  │     SELECT * FROM users WHERE phone = '+33612345678'
   │  │  │     │
   │  │  │     ├─ Si trouvé : Récupérer user_id
   │  │  │     └─ Si non : Créer nouveau user
   │  │  │         INSERT INTO users (full_name, phone, email)
   │  │  │
   │  │  ├─ 3. Créer la réservation
   │  │  │     INSERT INTO reservations
   │  │  │     (user_id, availability_id, status, note)
   │  │  │     VALUES (5, 14, 'pending', 'Coupe + barbe')
   │  │  │
   │  │  ├─ 4. Marquer la disponibilité comme réservée
   │  │  │     UPDATE availabilities
   │  │  │     SET is_booked = TRUE
   │  │  │     WHERE id = 14
   │  │  │
   │  │  ├─ 5. COMMIT TRANSACTION
   │  │  │
   │  │  └─ 6. Déclencher notifications
   │  │     ├─ Email à l'admin : "Nouvelle réservation !"
   │  │     ├─ SMS à l'admin (optionnel)
   │  │     └─ Email au client : "Confirmation de votre RDV"
   │  │
   │  └─ Retour : { success: true, reservation_id: 42 }
   │
6. PAGE DE CONFIRMATION
   │
   ├─ Redirection vers /booking/confirmation/42
   ├─ Affichage :
   │  │
   │  │ ✓ Votre réservation est confirmée !
   │  │
   │  │ Détails de votre rendez-vous :
   │  │ • Date : Mardi 24 décembre 2025
   │  │ • Heure : 14:00 - 14:45
   │  │ • Nom : Jean Dupont
   │  │ • Téléphone : +33612345678
   │  │
   │  │ Un email de confirmation vous a été envoyé.
   │  │ Le coiffeur vous contactera si besoin.
   │  │
   │  │ [Retour à l'accueil]
   │
   └─ Client reçoit email de confirmation
```

**Code conceptuel (pseudo-code) :**
```php
// Controller : ReservationController.php

public function store(Request $request) {
    // 1. Validation
    $validated = $request->validate([
        'availability_id' => 'required|exists:availabilities,id',
        'full_name' => 'required|string|max:120',
        'phone' => 'required|string|max:40',
        'email' => 'nullable|email|max:150',
        'note' => 'nullable|string'
    ]);

    // 2. Transaction pour éviter race conditions
    return DB::transaction(function () use ($validated) {

        // 2a. Vérifier disponibilité encore libre (avec LOCK)
        $availability = Availability::where('id', $validated['availability_id'])
            ->where('is_booked', false)
            ->lockForUpdate()
            ->first();

        if (!$availability) {
            throw new Exception('Ce créneau n\'est plus disponible');
        }

        // 2b. Trouver ou créer le user
        $user = User::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'full_name' => $validated['full_name'],
                'email' => $validated['email']
            ]
        );

        // 2c. Créer la réservation
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'availability_id' => $availability->id,
            'status' => 'pending',
            'note' => $validated['note'] ?? null
        ]);

        // 2d. Marquer la dispo comme réservée
        $availability->update(['is_booked' => true]);

        // 2e. Envoyer notifications
        // Mail::to(config('admin.email'))->send(new NewReservationMail($reservation));
        // Mail::to($user->email)->send(new ReservationConfirmationMail($reservation));

        return response()->json([
            'success' => true,
            'reservation_id' => $reservation->id
        ]);
    });
}
```

### 5.3 FLUX ADMIN : Gestion des réservations

**Scénario** : L'admin consulte et gère ses rendez-vous

```
1. TABLEAU DE BORD ADMIN
   │
   ├─ Admin se connecte à /admin/dashboard
   ├─ Affichage en temps réel :
   │  │
   │  │ ╔════════════════════════════════════════╗
   │  │ ║  TABLEAU DE BORD - Mes Rendez-vous    ║
   │  │ ╠════════════════════════════════════════╣
   │  │ ║                                        ║
   │  │ ║  📅 Aujourd'hui : Vendredi 20/12      ║
   │  │ ║  ⏰ Rendez-vous aujourd'hui : 5        ║
   │  │ ║  ⏳ En attente : 2                     ║
   │  │ ║  ✓ Confirmés : 3                      ║
   │  │ ║                                        ║
   │  │ ╚════════════════════════════════════════╝
   │  │
   │  │  CALENDRIER DE LA SEMAINE
   │  │  ┌─────┬─────┬─────┬─────┬─────┬─────┬─────┐
   │  │  │ Lun │ Mar │ Mer │ Jeu │ Ven │ Sam │ Dim │
   │  │  ├─────┼─────┼─────┼─────┼─────┼─────┼─────┤
   │  │  │  3  │  4  │  2  │  0  │  5  │  8  │  0  │
   │  │  │ RDV │ RDV │ RDV │ RDV │ RDV │ RDV │ RDV │
   │  │  └─────┴─────┴─────┴─────┴─────┴─────┴─────┘
   │
2. LISTE DES RÉSERVATIONS DU JOUR
   │
   ├─ Affichage automatique (rechargement AJAX toutes les 30s)
   │  │
   │  │  RENDEZ-VOUS DU JOUR (Vendredi 20/12)
   │  │  ┌────────────────────────────────────────────────────┐
   │  │  │ 09:00 - 09:45                                      │
   │  │  │ 👤 Marie Dubois                                    │
   │  │  │ 📱 +33698765432                                    │
   │  │  │ ✉️  marie@email.com                                │
   │  │  │ 📝 Note : Coupe courte                             │
   │  │  │ 🔵 Statut : EN ATTENTE                             │
   │  │  │ [Confirmer] [Annuler] [Reprogrammer]               │
   │  │  ├────────────────────────────────────────────────────┤
   │  │  │ 10:00 - 10:45                                      │
   │  │  │ 👤 Jean Martin                                     │
   │  │  │ 📱 +33612345678                                    │
   │  │  │ 📝 Note : Coupe + barbe                            │
   │  │  │ ✅ Statut : CONFIRMÉ                               │
   │  │  │ [Annuler] [Reprogrammer]                           │
   │  │  └────────────────────────────────────────────────────┘
   │
3. ACTION : CONFIRMER UNE RÉSERVATION
   │
   ├─ Admin clique sur [Confirmer] pour Marie Dubois (09:00)
   ├─ AJAX PUT /admin/reservations/42/confirm
   │  │
   │  ├─ Backend :
   │  │  UPDATE reservations
   │  │  SET status = 'confirmed'
   │  │  WHERE id = 42
   │  │
   │  ├─ Notification client :
   │  │  Email : "Votre RDV est confirmé !"
   │  │
   │  └─ Retour : { success: true }
   │
   ├─ Frontend met à jour statut sans rechargement
   │  🔵 EN ATTENTE → ✅ CONFIRMÉ
   │
4. ACTION : ANNULER UNE RÉSERVATION
   │
   ├─ Admin clique sur [Annuler] pour Jean Martin (10:00)
   ├─ Popup de confirmation :
   │  │
   │  │  ⚠️  Confirmer l'annulation ?
   │  │
   │  │  Client : Jean Martin
   │  │  Date : 20/12/2025 10:00
   │  │
   │  │  [Annuler définitivement] [Retour]
   │
   ├─ Admin confirme
   ├─ AJAX PUT /admin/reservations/43/cancel
   │  │
   │  ├─ Backend (transaction) :
   │  │  │
   │  │  ├─ UPDATE reservations
   │  │  │  SET status = 'cancelled'
   │  │  │  WHERE id = 43
   │  │  │
   │  │  └─ UPDATE availabilities
   │  │     SET is_booked = FALSE
   │  │     WHERE id = (SELECT availability_id FROM reservations WHERE id = 43)
   │  │
   │  ├─ Notification client :
   │  │  Email + SMS : "Votre RDV du 20/12 à 10h est annulé"
   │  │
   │  └─ Retour : { success: true }
   │
   ├─ Frontend retire la réservation de la liste
   ├─ Créneau 10:00-10:45 redevient disponible pour booking
   │
5. ACTION : REPROGRAMMER UNE RÉSERVATION
   │
   ├─ Admin clique sur [Reprogrammer] pour Jean Martin
   ├─ Modal s'ouvre :
   │  │
   │  │  📅 Reprogrammer le rendez-vous
   │  │
   │  │  Client : Jean Martin (+33612345678)
   │  │  Actuellement : 20/12/2025 10:00
   │  │
   │  │  Nouvelle date : [Sélecteur de date]
   │  │  Nouveau créneau : [Liste des dispos libres]
   │  │
   │  │  [Confirmer] [Annuler]
   │
   ├─ Admin choisit : 23/12/2025 14:00
   ├─ AJAX PUT /admin/reservations/43/reschedule
   │  │
   │  │ Payload :
   │  │ {
   │  │   new_availability_id: 78
   │  │ }
   │  │
   │  ├─ Backend (transaction) :
   │  │  │
   │  │  ├─ 1. Libérer l'ancienne disponibilité
   │  │  │     UPDATE availabilities
   │  │  │     SET is_booked = FALSE
   │  │  │     WHERE id = (ancien availability_id)
   │  │  │
   │  │  ├─ 2. Mettre à jour la réservation
   │  │  │     UPDATE reservations
   │  │  │     SET availability_id = 78,
   │  │  │         status = 'confirmed'
   │  │  │     WHERE id = 43
   │  │  │
   │  │  └─ 3. Réserver la nouvelle disponibilité
   │  │       UPDATE availabilities
   │  │       SET is_booked = TRUE
   │  │       WHERE id = 78
   │  │
   │  ├─ Notification client :
   │  │  Email : "Votre RDV a été reprogrammé au 23/12 à 14h"
   │  │
   │  └─ Retour : { success: true }
   │
   └─ Frontend met à jour l'affichage
```

**Code conceptuel (pseudo-code) :**
```php
// Controller : AdminReservationController.php

public function cancel($id) {
    return DB::transaction(function () use ($id) {
        // 1. Récupérer la réservation
        $reservation = Reservation::findOrFail($id);

        // 2. Annuler la réservation
        $reservation->update(['status' => 'cancelled']);

        // 3. Libérer la disponibilité
        $reservation->availability->update(['is_booked' => false]);

        // 4. Notifier le client
        // Mail::to($reservation->user->email)->send(...);

        return response()->json(['success' => true]);
    });
}

public function reschedule($id, Request $request) {
    $validated = $request->validate([
        'new_availability_id' => 'required|exists:availabilities,id'
    ]);

    return DB::transaction(function () use ($id, $validated) {
        $reservation = Reservation::findOrFail($id);

        // Vérifier nouvelle dispo libre
        $newAvailability = Availability::where('id', $validated['new_availability_id'])
            ->where('is_booked', false)
            ->lockForUpdate()
            ->firstOrFail();

        // Libérer ancienne dispo
        $reservation->availability->update(['is_booked' => false]);

        // Mettre à jour réservation
        $reservation->update([
            'availability_id' => $newAvailability->id,
            'status' => 'confirmed'
        ]);

        // Réserver nouvelle dispo
        $newAvailability->update(['is_booked' => true]);

        // Notifier
        // Mail::to($reservation->user->email)->send(...);

        return response()->json(['success' => true]);
    });
}
```

---

## 6. PROBLÈMES DÉTECTÉS ET SOLUTIONS

### 6.1 Problème 1 : Duplication de la migration `users`

**Détails du problème :**
```
Fichier 1 : 0001_01_01_000000_create_users_table.php (migration Laravel par défaut)
Colonnes : id, name, email, password, remember_token, email_verified_at

Fichier 2 : 2025_12_20_061103_create_users_table.php (migration personnalisée)
Colonnes : id, full_name, phone, email

→ CONFLIT : Impossible de créer deux fois la même table
```

**Impact :**
- `php artisan migrate` va échouer
- La base de données ne peut pas se créer

**Solution recommandée :**

**Option A (Recommandée) : Modifier la migration par défaut**
```php
// 0001_01_01_000000_create_users_table.php
public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('full_name', 120); // Au lieu de 'name'
        $table->string('phone', 40);      // Nouveau
        $table->string('email', 150)->nullable();
        $table->timestamps();
    });
}
```
Et **SUPPRIMER** le fichier `2025_12_20_061103_create_users_table.php`

**Option B : Renommer la table personnalisée**
```php
// Renommer en 'clients' au lieu de 'users'
Schema::create('clients', function (Blueprint $table) {
    ...
});
```
Mais cela nécessite de changer partout dans le code.

**Ma recommandation : Option A** car :
- Plus simple
- Respecte les conventions Laravel
- Pas besoin de renommer partout

### 6.2 Problème 2 : Incohérence du modèle User

**Détails du problème :**
```php
// Migration attend :
full_name, phone, email

// Modèle User.php a :
protected $fillable = ['name', 'email', 'password'];

→ INCOHÉRENCE : Les colonnes ne correspondent pas !
```

**Impact :**
- Mass assignment ne fonctionnera pas
- Erreurs lors de la création de users
- Relations peuvent échouer

**Solution :**
```php
// app/Models/User.php

class User extends Model // RETIRER "extends Authenticatable"
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',  // Au lieu de 'name'
        'phone',      // Nouveau
        'email'       // Reste
        // RETIRER 'password' car les clients n'ont pas de password
    ];

    // RETIRER les attributs liés à l'authentification
    // protected $hidden = [...];
    // protected $casts = [...];

    // GARDER seulement les relations
    public function reservations()
    {
        return $this->hasMany(Reservation::class); // Singulier !
    }
}
```

**Pourquoi retirer `Authenticatable` ?**
Car les `users` (clients) ne se connectent PAS. Seul l'admin se connecte.
User doit juste être un modèle Eloquent simple.

### 6.3 Problème 3 : Faute d'orthographe `Avaibilities`

**Détails du problème :**
```
Fichier : app/Models/Avaibilities.php
Devrait être : app/Models/Availability.php (ou Availabilities.php)
```

**Impact :**
- Confusion dans le code
- Erreurs d'autoloading possibles
- Non-respect des conventions Laravel

**Solution :**
1. Renommer le fichier : `Avaibilities.php` → `Availability.php`
2. Renommer la classe : `class Avaibilities` → `class Availability`
3. Mettre au singulier (convention Laravel)

```php
// app/Models/Availability.php (SINGULIER)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Availability extends Model
{
    use HasFactory;

    protected $table = 'availabilities'; // Pluriel pour la table

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'is_booked'
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_booked' => 'boolean'
    ];

    // Relation : Une disponibilité peut avoir UNE réservation
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
}
```

### 6.4 Problème 4 : Absence d'authentification Admin

**Détails du problème :**
- Table `admin` existe
- Mais pas de système de login/logout
- Pas de middleware de protection
- Pas de guard configuré

**Impact :**
- N'importe qui peut accéder à /admin
- Pas de sécurité

**Solution complète :**

**Étape 1 : Créer le modèle Admin**
```php
// app/Models/Admin.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin'; // Table au singulier

    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed' // Auto-hash du password
    ];
}
```

**Étape 2 : Configurer le guard dans `config/auth.php`**
```php
'guards' => [
    'web' => [...], // Pour les users (si besoin plus tard)

    'admin' => [  // NOUVEAU guard pour admin
        'driver' => 'session',
        'provider' => 'admins',
    ],
],

'providers' => [
    'users' => [...],

    'admins' => [  // NOUVEAU provider
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
],
```

**Étape 3 : Créer le contrôleur d'authentification**
```php
// app/Http/Controllers/Admin/AuthController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'username' => 'Identifiants incorrects'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
```

**Étape 4 : Créer un middleware**
```php
// app/Http/Middleware/AdminAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        }

        return $next($request);
    }
}
```

**Étape 5 : Routes protégées**
```php
// routes/web.php

// Routes admin publiques (login)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

// Routes admin protégées
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
    Route::post('/admin/logout', [AuthController::class, 'logout']);
    Route::resource('/admin/availabilities', AdminAvailabilityController::class);
    Route::resource('/admin/reservations', AdminReservationController::class);
});
```

### 6.5 Problème 5 : Gestion des créneaux de 45 minutes

**Détails du problème :**
Actuellement, rien n'empêche de créer des créneaux de durées différentes (30min, 1h, etc.)

**Solution : Validation et auto-calcul**

**Option A : Auto-calculer end_time**
```php
// Dans le controller
$validated = $request->validate([
    'date' => 'required|date',
    'start_time' => 'required|date_format:H:i'
]);

// Auto-calculer end_time
$start = Carbon::parse($validated['start_time']);
$end = $start->copy()->addMinutes(45);

$availability = Availability::create([
    'date' => $validated['date'],
    'start_time' => $start->format('H:i'),
    'end_time' => $end->format('H:i')
]);
```

**Option B : Accesseur dans le modèle**
```php
// app/Models/Availability.php

public function getEndTimeAttribute($value)
{
    if (!$value && $this->start_time) {
        return Carbon::parse($this->start_time)->addMinutes(45)->format('H:i');
    }
    return $value;
}
```

**Ma recommandation : Option A** (plus explicite et sûr)

### 6.6 Problème 6 : Race Condition lors du booking

**Détails du problème :**
Scénario :
```
1. Client A voit créneau 14:00 disponible
2. Client B voit créneau 14:00 disponible
3. Client A réserve (prend 2 secondes)
4. Client B réserve EN MÊME TEMPS
5. → DOUBLE BOOKING !
```

**Solution : Transaction avec Lock**

```php
// Dans ReservationController::store

return DB::transaction(function () use ($validated) {
    // LOCK FOR UPDATE = Verrouille la ligne pendant la transaction
    $availability = Availability::where('id', $validated['availability_id'])
        ->where('is_booked', false)
        ->lockForUpdate()  // ← CRUCIAL
        ->first();

    if (!$availability) {
        throw new Exception('Créneau déjà réservé');
    }

    // ... suite du code de réservation
});
```

**Explication du lock :**
- `lockForUpdate()` verrouille la ligne en base
- Si Client A est en train de réserver, Client B attend
- Quand Client A finit, is_booked = true
- Client B reçoit une erreur "Créneau déjà réservé"

### 6.7 Problème 7 : Pas de nettoyage des anciennes disponibilités

**Détails du problème :**
Les disponibilités passées s'accumulent dans la base de données indéfiniment.

**Solution : Commande artisan de nettoyage**

```php
// app/Console/Commands/CleanOldAvailabilities.php

namespace App\Console\Commands;

use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanOldAvailabilities extends Command
{
    protected $signature = 'availabilities:clean {--days=30}';
    protected $description = 'Supprime les disponibilités passées de plus de X jours';

    public function handle()
    {
        $days = $this->option('days');
        $date = Carbon::now()->subDays($days);

        $count = Availability::where('date', '<', $date)->delete();

        $this->info("✓ {$count} disponibilités supprimées");
    }
}
```

**Planifier dans `app/Console/Kernel.php` :**
```php
protected function schedule(Schedule $schedule)
{
    // Chaque nuit à 2h, nettoyer les dispos de plus de 30 jours
    $schedule->command('availabilities:clean --days=30')
             ->dailyAt('02:00');
}
```

---

## 7. APIs ET SERVICES EXTERNES NÉCESSAIRES

### 7.1 Service d'envoi d'emails

**Pourquoi ?**
- Confirmation de réservation au client
- Notification à l'admin pour nouvelles réservations
- Rappels de rendez-vous

**Options recommandées :**

#### Option 1 : Mailtrap (Développement) + Mailgun (Production)
```
Développement (gratuit) :
- Mailtrap.io : Intercepte tous les emails
- Parfait pour tester sans envoyer de vrais emails

Production (payant) :
- Mailgun : $35/mois pour 50 000 emails
- API simple, fiable
- Support Laravel natif
```

**Configuration dans `.env` :**
```env
# Développement
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap

# Production
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.votredomaine.com
MAILGUN_SECRET=votre_api_key
MAIL_FROM_ADDRESS=noreply@votresalon.com
MAIL_FROM_NAME="Salon de Coiffure"
```

#### Option 2 : Gmail SMTP (Gratuit mais limité)
```
Avantages :
- Gratuit
- Facile à configurer

Inconvénients :
- Limite : 500 emails/jour
- Peut être bloqué comme spam
- Moins pro
```

**Configuration :**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre.email@gmail.com
MAIL_PASSWORD=votre_app_password
MAIL_ENCRYPTION=tls
```

**⚠️ Important Gmail :**
Il faut activer "Mots de passe d'application" dans les paramètres Google.

#### Option 3 : SendGrid (Freemium)
```
Plan gratuit : 100 emails/jour
Plan payant : À partir de $15/mois

Avantages :
- API moderne
- Bonne délivrabilité
- Dashboard analytics
```

**Ma recommandation :**
- **Développement** : Mailtrap (gratuit, parfait pour tests)
- **Production** : Mailgun ou SendGrid selon budget

### 7.2 Service SMS (Optionnel mais recommandé)

**Pourquoi ?**
- Les clients lisent plus les SMS que les emails (98% vs 20%)
- Rappels de RDV plus efficaces
- Notifications urgentes (annulations, retards)

**Options recommandées :**

#### Option 1 : Twilio
```
Tarification :
- $0.0079 par SMS en France
- Pas d'abonnement mensuel
- Paiement à l'usage

Exemple de coût :
100 SMS/mois = $0.79/mois
```

**Installation :**
```bash
composer require twilio/sdk
```

**Configuration `.env` :**
```env
TWILIO_SID=votre_account_sid
TWILIO_TOKEN=votre_auth_token
TWILIO_FROM=+33123456789
```

**Code exemple :**
```php
use Twilio\Rest\Client;

$twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));

$twilio->messages->create(
    $user->phone, // À
    [
        'from' => config('services.twilio.from'),
        'body' => "Bonjour {$user->full_name}, votre RDV est confirmé pour le {$date} à {$time}."
    ]
);
```

#### Option 2 : Vonage (ex-Nexmo)
```
Similar à Twilio
Tarif : ~$0.008 par SMS
```

#### Option 3 : OVH SMS (Européen)
```
Tarif : À partir de €0.035/SMS
Avantage : Entreprise française
```

**Ma recommandation :**
- **Pour démarrer** : Pas de SMS (optionnel)
- **Quand le site marche bien** : Twilio (facile + pas cher)

### 7.3 Service de calendrier (Optionnel)

**Pourquoi ?**
Permettre aux clients d'ajouter le RDV à leur calendrier (Google Calendar, iCal, Outlook)

**Solution : Générer des fichiers .ics**

**Package Laravel :**
```bash
composer require spatie/laravel-icalendar
```

**Code exemple :**
```php
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

$event = Event::create()
    ->name('Rendez-vous Coiffeur')
    ->description('Coupe + barbe')
    ->startsAt(Carbon::parse($reservation->datetime))
    ->endsAt(Carbon::parse($reservation->datetime)->addMinutes(45))
    ->address('123 Rue du Salon, Paris');

$calendar = Calendar::create()
    ->event($event);

return response($calendar->get())
    ->header('Content-Type', 'text/calendar')
    ->header('Content-Disposition', 'attachment; filename="rdv.ics"');
```

**Résultat :**
Le client reçoit un fichier .ics qu'il peut ouvrir avec n'importe quel calendrier.

### 7.4 Service de paiement (Pour l'avenir)

**Contexte :**
Actuellement, pas de paiement en ligne. Mais pour éviter les no-shows, on peut ajouter :
- Acompte de 5€ à la réservation
- Remboursé si annulation > 24h avant

**Options :**

#### Option 1 : Stripe
```
Le plus simple pour débuter
- Frais : 1.5% + 0.25€ par transaction
- Facile à intégrer avec Laravel
```

**Package :**
```bash
composer require stripe/stripe-php
```

#### Option 2 : PayPal
```
Plus connu des clients
Frais similaires
```

**Ma recommandation :**
- **Démarrage** : Pas de paiement
- **Plus tard** : Stripe (plus moderne)

### 7.5 Récapitulatif des APIs nécessaires

| Service | Quand ? | Coût | Priorité |
|---------|---------|------|----------|
| **Emails** | Dès le début | Gratuit (Mailtrap) puis ~$15/mois | ⭐⭐⭐ ESSENTIEL |
| **SMS** | Après 1-2 mois | ~$10/mois | ⭐⭐ RECOMMANDÉ |
| **Calendrier .ics** | Optionnel | Gratuit | ⭐ BONUS |
| **Paiement** | Dans 6+ mois | ~2% par transaction | ⭐ FUTUR |

---

## 8. PLAN DE DÉVELOPPEMENT PAR PHASES

### PHASE 0 : Préparation et correction (1-2 jours)

**Objectif :** Corriger les problèmes détectés avant de coder

**Tâches :**
1. ✅ Lire cette analyse complète
2. ✅ Comprendre chaque flux de travail
3. ⬜ Supprimer la migration dupliquée `2025_12_20_061103_create_users_table.php`
4. ⬜ Modifier `0001_01_01_000000_create_users_table.php` avec les bonnes colonnes
5. ⬜ Corriger le modèle `User.php`
6. ⬜ Renommer `Avaibilities.php` → `Availability.php`
7. ⬜ Créer un fichier `database/seeders/AdminSeeder.php` pour créer le compte admin initial

**Vérification :**
```bash
php artisan migrate:fresh
# Doit fonctionner sans erreur
```

---

### PHASE 1 : Authentification Admin (2-3 jours)

**Objectif :** Permettre à l'admin de se connecter

**Ce que vous allez apprendre :**
- Systèmes d'authentification Laravel
- Guards et Providers
- Middleware de protection
- Sessions et cookies

**Tâches :**
1. Configurer le guard `admin` dans `config/auth.php`
2. Créer `AdminAuthController.php`
3. Créer `AdminAuth` middleware
4. Créer la vue `resources/views/admin/login.blade.php`
5. Créer les routes de login/logout
6. Tester connexion/déconnexion

**Fichiers à créer :**
```
app/Http/Controllers/Admin/AuthController.php
app/Http/Middleware/AdminAuth.php
resources/views/admin/login.blade.php
```

**Test de fin de phase :**
- [ ] Je peux me connecter avec username/password
- [ ] Redirection vers /admin/dashboard après connexion
- [ ] Si pas connecté, redirection vers /admin/login
- [ ] Bouton déconnexion fonctionne

---

### PHASE 2 : Gestion des disponibilités (3-4 jours)

**Objectif :** Admin peut créer/modifier/supprimer ses dispos

**Ce que vous allez apprendre :**
- CRUD (Create, Read, Update, Delete)
- Validation de formulaires
- Manipulation de dates avec Carbon
- AJAX avec JavaScript

**Tâches :**

**2.1 Backend (2 jours) :**
1. Créer `AdminAvailabilityController.php`
2. Implémenter les méthodes :
   - `index()` : Liste des dispos
   - `create()` : Formulaire de création
   - `store()` : Enregistrer nouvelle dispo
   - `edit($id)` : Formulaire d'édition
   - `update($id)` : Mettre à jour
   - `destroy($id)` : Supprimer
3. Ajouter validations (date future, durée 45min, pas de chevauchement)
4. Créer une méthode `storeBatch()` pour créer plusieurs dispos d'un coup

**2.2 Frontend (1-2 jours) :**
1. Créer `resources/views/admin/availabilities/index.blade.php` (liste)
2. Créer `resources/views/admin/availabilities/create.blade.php` (formulaire)
3. Ajouter un calendrier avec FullCalendar.js
4. AJAX pour ajouter/supprimer sans rechargement
5. CSS pour un rendu agréable

**Fichiers à créer :**
```
app/Http/Controllers/Admin/AvailabilityController.php
resources/views/admin/availabilities/index.blade.php
resources/views/admin/availabilities/create.blade.php
resources/js/admin/calendar.js
```

**Test de fin de phase :**
- [ ] Je peux créer une dispo pour demain 10h
- [ ] Je vois la dispo dans le calendrier
- [ ] Je peux créer 20 dispos d'un coup (mode batch)
- [ ] Je ne peux pas créer de dispo dans le passé
- [ ] Je ne peux pas créer 2 dispos qui se chevauchent
- [ ] Je peux supprimer une dispo (si non réservée)

---

### PHASE 3 : Interface publique de réservation (3-4 jours)

**Objectif :** Les clients peuvent voir les dispos et réserver

**Ce que vous allez apprendre :**
- API REST
- Validation côté client (JavaScript)
- Requêtes AJAX
- Transactions SQL
- Gestion des race conditions

**Tâches :**

**3.1 Backend API (1-2 jours) :**
1. Créer `PublicApiController.php`
2. Méthode `getAvailabilities($date)` : Retourne dispos libres
3. Créer `ReservationController.php`
4. Méthode `store()` avec transaction et lock

**3.2 Frontend Public (2 jours) :**
1. Créer `resources/views/booking/index.blade.php`
2. Calendrier interactif (cliquer sur date → affiche créneaux)
3. Formulaire de réservation (nom, téléphone, email, note)
4. Validation JavaScript
5. AJAX pour envoyer réservation
6. Page de confirmation

**Fichiers à créer :**
```
app/Http/Controllers/Api/PublicApiController.php
app/Http/Controllers/ReservationController.php
resources/views/booking/index.blade.php
resources/views/booking/confirmation.blade.php
resources/js/booking.js
```

**Test de fin de phase :**
- [ ] Je vois le calendrier des 30 prochains jours
- [ ] Jours avec dispos sont en vert
- [ ] Clic sur 23/12 → liste des créneaux dispo s'affiche
- [ ] Je peux réserver pour 14h
- [ ] Formulaire valide téléphone et nom
- [ ] Après réservation, page de confirmation s'affiche
- [ ] Le créneau disparaît de la liste (plus dispo)

---

### PHASE 4 : Gestion des réservations Admin (2-3 jours)

**Objectif :** Admin voit et gère les réservations

**Ce que vous allez apprendre :**
- Relations Eloquent
- Requêtes complexes
- Filtres et recherche
- Mise à jour en temps réel

**Tâches :**

**4.1 Dashboard Admin (1 jour) :**
1. Créer `AdminDashboardController.php`
2. Vue `resources/views/admin/dashboard.blade.php`
3. Afficher :
   - Statistiques (RDV aujourd'hui, cette semaine)
   - Liste des RDV du jour
   - Calendrier hebdomadaire

**4.2 Gestion des réservations (1-2 jours) :**
1. Créer `AdminReservationController.php`
2. Méthodes :
   - `index()` : Liste toutes les réservations (filtrables)
   - `show($id)` : Détail d'une réservation
   - `confirm($id)` : Passer en statut "confirmed"
   - `cancel($id)` : Annuler (+ libérer dispo)
   - `reschedule($id)` : Reprogrammer
3. AJAX pour actions sans rechargement

**Fichiers à créer :**
```
app/Http/Controllers/Admin/DashboardController.php
app/Http/Controllers/Admin/ReservationController.php
resources/views/admin/dashboard.blade.php
resources/views/admin/reservations/index.blade.php
resources/js/admin/reservations.js
```

**Test de fin de phase :**
- [ ] Dashboard affiche mes RDV du jour
- [ ] Je vois combien de RDV j'ai cette semaine
- [ ] Je peux confirmer une réservation "pending"
- [ ] Je peux annuler un RDV (créneau redevient libre)
- [ ] Je peux reprogrammer un RDV
- [ ] Recherche par nom de client fonctionne

---

### PHASE 5 : Notifications Email (1-2 jours)

**Objectif :** Envoyer emails automatiques

**Ce que vous allez apprendre :**
- Mailable Laravel
- Queues (files d'attente)
- Templates d'emails
- Configuration SMTP

**Tâches :**

**5.1 Configuration (0.5 jour) :**
1. Créer compte Mailtrap.io
2. Configurer `.env` avec credentials
3. Tester envoi simple

**5.2 Création des emails (1 jour) :**
1. `php artisan make:mail NewReservationMail`
2. `php artisan make:mail ReservationConfirmationMail`
3. `php artisan make:mail ReservationCancelledMail`
4. `php artisan make:mail ReservationRescheduledMail`
5. Créer templates Blade pour chaque email

**5.3 Intégration (0.5 jour) :**
1. Ajouter envoi dans `ReservationController::store()`
2. Ajouter envoi dans `AdminReservationController::confirm()`
3. Ajouter envoi dans `AdminReservationController::cancel()`
4. Configurer Queue pour envoi asynchrone

**Fichiers à créer :**
```
app/Mail/NewReservationMail.php
app/Mail/ReservationConfirmationMail.php
app/Mail/ReservationCancelledMail.php
resources/views/emails/new-reservation.blade.php
resources/views/emails/reservation-confirmation.blade.php
```

**Test de fin de phase :**
- [ ] Quand client réserve → admin reçoit email
- [ ] Quand client réserve → client reçoit confirmation
- [ ] Quand admin confirme → client reçoit email
- [ ] Quand admin annule → client reçoit email
- [ ] Emails sont dans la queue (pas bloquants)

---

### PHASE 6 : Améliorations UX (2-3 jours)

**Objectif :** Rendre l'application agréable à utiliser

**Tâches :**

**6.1 Interface Admin :**
1. Ajouter un vrai design (Tailwind CSS ou Bootstrap)
2. Rendre le calendrier drag & drop (déplacer dispos)
3. Filtres avancés (par date, statut, client)
4. Export CSV des réservations
5. Statistiques graphiques (Chart.js)

**6.2 Interface Client :**
1. Design moderne et responsive
2. Loading animations
3. Messages de succès/erreur clairs
4. Préremplir formulaire si client connu (par téléphone)
5. Bouton "Ajouter au calendrier" (.ics)

**6.3 Optimisations :**
1. Caching des dispos (Redis ou file)
2. Compression des assets
3. Lazy loading des images
4. SEO (meta tags, sitemap)

---

### PHASE 7 : Tests et déploiement (2-3 jours)

**Objectif :** S'assurer que tout fonctionne et mettre en production

**Tâches :**

**7.1 Tests (1 jour) :**
1. Tests manuels complets
2. Tests avec plusieurs utilisateurs simultanés
3. Tests sur mobile
4. Corriger bugs détectés

**7.2 Sécurité (0.5 jour) :**
1. CSRF protection activé
2. Validation de tous les inputs
3. Protection contre SQL injection (Eloquent le fait)
4. Rate limiting sur API publique
5. HTTPS en production

**7.3 Déploiement (1 jour) :**
1. Choisir hébergeur (Heroku, DigitalOcean, OVH...)
2. Configurer serveur (PHP, MySQL, Nginx)
3. Déployer code
4. Configurer `.env` de production
5. Migrer base de données
6. Configurer emails (Mailgun)
7. Tester en production

**7.4 Documentation (0.5 jour) :**
1. Guide utilisateur pour l'admin
2. README.md du projet
3. Documentation des API

---

## RÉSUMÉ DES COMPÉTENCES ACQUISES

À la fin de ce projet, vous aurez appris :

### Laravel
- ✅ Structure MVC
- ✅ Migrations et Eloquent ORM
- ✅ Relations (hasMany, hasOne, belongsTo)
- ✅ Validation de formulaires
- ✅ Authentification multi-guards
- ✅ Middleware personnalisés
- ✅ Mailable et Queues
- ✅ API REST
- ✅ Transactions SQL
- ✅ Seeders et Factories

### Frontend
- ✅ Blade templating
- ✅ AJAX avec JavaScript
- ✅ Manipulation du DOM
- ✅ Validation côté client
- ✅ Intégration de libraries (FullCalendar, Chart.js)
- ✅ CSS moderne (Tailwind/Bootstrap)

### Base de données
- ✅ Conception de schéma relationnel
- ✅ Clés étrangères et contraintes
- ✅ Index pour performance
- ✅ Transactions et locks
- ✅ Requêtes complexes

### Concepts généraux
- ✅ Architecture REST
- ✅ Gestion de race conditions
- ✅ Système de notifications
- ✅ UX/UI design
- ✅ Sécurité web
- ✅ Déploiement d'application

---

## CONCLUSION

Ce document constitue votre **feuille de route complète** pour développer le système de réservation.

**Prochaines étapes :**
1. Lisez ce document plusieurs fois pour bien comprendre
2. Posez-moi des questions sur les parties peu claires
3. On commence par la **Phase 0** (corrections)
4. Puis on avance phase par phase

**Important :**
- Ne pas se précipiter
- Comprendre avant de coder
- Tester après chaque fonctionnalité
- Documenter ce que vous apprenez

Bonne chance dans votre apprentissage ! 🚀
