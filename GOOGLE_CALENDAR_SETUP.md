# Configuration Google Calendar - Barber2025

## Vue d'ensemble

Cette intégration synchronise automatiquement vos réservations confirmées avec Google Calendar. Quand vous confirmez une réservation, un événement est créé dans votre calendrier Google avec toutes les informations du client.

## Configuration initiale

### 1. Identifiants Google déjà configurés

Vos identifiants Google OAuth sont déjà dans le fichier `.env` :

```env
GOOGLE_CLIENT_ID=845528215340-kgsu268eb6aksjc3hoq2k23f3cqm66du.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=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
GOOGLE_REDIRECT_URI=http://localhost:8000/google/callback
```

### 2. URI de redirection autorisée

Vous avez déjà configuré cette URI dans Google Cloud Console :
- `http://localhost:8000/google/callback`

⚠️ **Important pour la production** : Quand vous déploierez sur un serveur en ligne, vous devrez :
1. Ajouter l'URL de production dans Google Cloud Console (ex: `https://votredomaine.com/google/callback`)
2. Mettre à jour `GOOGLE_REDIRECT_URI` dans le `.env` de production

## Comment utiliser l'intégration

### Première connexion (Une seule fois)

1. **Connectez-vous à l'admin** : http://localhost:8000/admin/login

2. **Allez dans Google Calendar** : Cliquez sur "Google Calendar" dans le menu de navigation

3. **Cliquez sur "Connecter Google Calendar"** :
   - Vous serez redirigé vers Google
   - Connectez-vous avec votre compte Google (celui que vous voulez utiliser pour les réservations)
   - Autorisez l'application à accéder à votre calendrier
   - Vous serez redirigé vers l'admin

4. **C'est tout !** Votre compte est maintenant connecté et les tokens sont stockés dans la base de données

### Fonctionnement automatique

Une fois connecté, le système fonctionne automatiquement :

#### Quand vous CONFIRMEZ une réservation :
1. Le statut passe à "confirmed"
2. Un événement est **automatiquement créé** dans votre Google Calendar
3. L'événement contient :
   - **Titre** : "Rendez-vous - [Nom du client]"
   - **Date et heure** : Automatiquement basées sur la disponibilité
   - **Description** :
     - Nom du client
     - Téléphone du client
     - Email du client (si fourni)
     - Notes de la réservation (si fournies)
     - **Lien direct** vers la page admin de la réservation
4. Le client reçoit un SMS + Email de confirmation

#### Quand vous ANNULEZ une réservation :
1. L'événement Google Calendar est **automatiquement supprimé**
2. Le créneau est libéré
3. Le client reçoit un SMS + Email d'annulation

#### Quand vous SUPPRIMEZ une réservation :
1. L'événement Google Calendar est **automatiquement supprimé**
2. La réservation est supprimée de la base de données

## Structure de la base de données

### Table `google_tokens`
Stocke les tokens OAuth pour l'authentification Google :
- `access_token` : Token d'accès actuel
- `refresh_token` : Token pour renouveler l'accès automatiquement
- `expires_at` : Date d'expiration du token

### Colonne `google_event_id` dans `reservations`
Stocke l'ID de l'événement Google Calendar pour chaque réservation confirmée.

## Fichiers créés/modifiés

### Nouveaux fichiers

1. **Service Google Calendar**
   - `app/Services/GoogleCalendarService.php` : Gère toutes les interactions avec l'API Google Calendar

2. **Contrôleur**
   - `app/Http/Controllers/GoogleCalendarController.php` : Gère le flux OAuth et la page de configuration

3. **Modèle**
   - `app/Models/GoogleToken.php` : Modèle pour les tokens Google

4. **Vue admin**
   - `resources/views/admin/google-calendar/index.blade.php` : Page de configuration Google Calendar

5. **Migrations**
   - `database/migrations/*_create_google_tokens_table.php` : Table pour les tokens
   - `database/migrations/*_add_google_event_id_to_reservations_table.php` : Colonne pour l'event ID

### Fichiers modifiés

1. **Routes** (`routes/web.php`)
   - Ajout des routes Google Calendar
   - Route de callback OAuth

2. **Contrôleur Réservations** (`app/Http/Controllers/Admin/ReservationController.php`)
   - Méthode `confirm()` : Création d'événement Google Calendar
   - Méthode `cancel()` : Suppression d'événement Google Calendar
   - Méthode `destroy()` : Suppression d'événement Google Calendar

3. **Modèle Reservation** (`app/Models/Reservation.php`)
   - Ajout du champ `google_event_id` dans `$fillable`

4. **Configuration** (`config/services.php`)
   - Ajout de la configuration Google

5. **Layout admin** (`resources/views/layouts/admin.blade.php`)
   - Ajout du lien "Google Calendar" dans le menu

## Routes disponibles

### Admin (nécessitent authentification)
- `GET /admin/google-calendar` : Page de configuration
- `GET /admin/google-calendar/connect` : Démarrer le flux OAuth
- `POST /admin/google-calendar/disconnect` : Déconnecter Google Calendar

### Publique (pour le callback OAuth)
- `GET /google/callback` : Callback après autorisation Google

## Fonctionnalités du GoogleCalendarService

### Méthodes principales

```php
// Vérifier si Google Calendar est connecté
$calendarService->isAuthenticated(): bool

// Créer un événement pour une réservation
$eventId = $calendarService->createEvent($reservation): ?string

// Supprimer un événement
$calendarService->deleteEvent($eventId): bool

// Déconnecter Google Calendar
$calendarService->disconnect(): bool

// Obtenir l'URL d'autorisation OAuth
$authUrl = $calendarService->getAuthUrl(): string
```

## Sécurité et gestion des tokens

### Refresh automatique
Le service gère automatiquement le renouvellement des tokens :
- Quand un token expire, il est automatiquement renouvelé avec le `refresh_token`
- Aucune action manuelle requise
- Les erreurs sont loggées mais ne bloquent pas l'application

### Gestion des erreurs
Toutes les opérations Google Calendar sont dans des blocs try/catch :
- Si la création d'événement échoue → La réservation est quand même confirmée
- Si la suppression échoue → La réservation est quand même annulée
- Les erreurs sont loggées dans `storage/logs/laravel.log`

## Logs

Tous les événements Google Calendar sont loggés :

```
[INFO] Google Calendar event created for reservation
[INFO] Google Calendar event deleted for cancelled reservation
[ERROR] Failed to create Google Calendar event
```

Consultez `storage/logs/laravel.log` pour le débogage.

## Test de l'intégration

### Test manuel complet

1. **Connectez Google Calendar** via l'admin

2. **Créez une réservation** :
   - Allez sur http://localhost:8000
   - Sélectionnez une date et heure
   - Remplissez le formulaire
   - Soumettez

3. **Confirmez la réservation** :
   - Allez dans l'admin → Réservations
   - Cliquez sur la réservation
   - Cliquez sur "Confirmer"

4. **Vérifiez Google Calendar** :
   - Ouvrez https://calendar.google.com
   - Vous devriez voir l'événement avec les informations du client

5. **Testez l'annulation** :
   - Annulez la réservation dans l'admin
   - Vérifiez que l'événement a disparu de Google Calendar

## Dépannage

### "Google Calendar not authenticated"
- Vérifiez que vous êtes bien connecté via `/admin/google-calendar`
- Vérifiez que les identifiants dans `.env` sont corrects
- Vérifiez la table `google_tokens` dans la base de données

### L'événement n'est pas créé
- Vérifiez les logs dans `storage/logs/laravel.log`
- Vérifiez que le token n'a pas expiré
- Essayez de déconnecter et reconnecter Google Calendar

### Erreur "redirect_uri_mismatch"
- Vérifiez que l'URI dans `.env` correspond à celle configurée dans Google Cloud Console
- L'URI doit être exactement `http://localhost:8000/google/callback` en local

### Token expiré
Le service renouvelle automatiquement les tokens. Si vous voyez cette erreur :
1. Déconnectez Google Calendar dans l'admin
2. Reconnectez-vous
3. Un nouveau token sera généré

## Production

### Checklist avant déploiement

1. ✅ Ajouter l'URL de production dans Google Cloud Console
   - Exemple : `https://votredomaine.com/google/callback`

2. ✅ Mettre à jour `.env` en production :
   ```env
   GOOGLE_REDIRECT_URI=https://votredomaine.com/google/callback
   ```

3. ✅ S'assurer que `.env` n'est PAS versionné (déjà dans `.gitignore`)

4. ✅ Exécuter les migrations en production :
   ```bash
   php artisan migrate
   ```

5. ✅ Tester le flux OAuth en production

## Support

En cas de problème :
1. Consultez les logs Laravel : `storage/logs/laravel.log`
2. Vérifiez la console Google Cloud : https://console.cloud.google.com
3. Vérifiez que les scopes OAuth sont corrects (Calendar)

## Limite de l'API Google Calendar

- **Quotas Google** : 1,000,000 requêtes/jour (largement suffisant)
- **Rate limiting** : 10 requêtes/seconde par compte
- Pour votre cas d'usage (quelques réservations par jour), vous êtes très loin des limites

## Architecture technique

```
Client réserve
    ↓
Réservation créée (status: pending)
    ↓
Barbier reçoit SMS + Email
    ↓
Barbier confirme dans l'admin
    ↓
┌─────────────────────────────────┐
│ ReservationController::confirm  │
│  1. Update status → confirmed   │
│  2. Create Google Calendar event│
│  3. Save event_id               │
│  4. Send SMS + Email to client  │
└─────────────────────────────────┘
    ↓
Client reçoit confirmation
    ↓
Événement dans Google Calendar ✓
```

## Exemple d'événement Google Calendar

**Titre** : Rendez-vous - Jean Dupont

**Description** :
```
Client: Jean Dupont
Téléphone: +15145551234
Email: jean@example.com

Notes:
Première coupe, préfère les cheveux courts

Voir la réservation: http://localhost:8000/admin/reservations/123
```

**Date/Heure** : Basées sur la disponibilité sélectionnée (45 minutes)

**Fuseau horaire** : America/Toronto
