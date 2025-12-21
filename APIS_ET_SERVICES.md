# GUIDE COMPLET DES APIs ET SERVICES EXTERNES

## 📋 INTRODUCTION

Ce document liste **tous les services externes** dont vous aurez besoin pour ce projet, avec :
- Configuration détaillée
- Codes d'exemple
- Tarification
- Quand les utiliser

---

## 📧 1. SERVICE D'ENVOI D'EMAILS

### Pourquoi ?

Vous devez envoyer des emails pour :
1. **Client réserve** → Email de confirmation au client + notification à l'admin
2. **Admin confirme** → Email de confirmation au client
3. **Admin annule** → Email d'annulation au client
4. **Admin reprogramme** → Email de nouveau RDV au client

### Option 1 : Mailtrap (DÉVELOPPEMENT) 🟢 RECOMMANDÉ

**Avantages :**
- ✅ Gratuit
- ✅ Capture tous les emails (ne les envoie PAS vraiment)
- ✅ Parfait pour tester sans spammer de vrais emails
- ✅ Interface web pour voir les emails

**Configuration :**

**Étape 1 :** Créer un compte sur [mailtrap.io](https://mailtrap.io)

**Étape 2 :** Copier les credentials depuis "My Inbox"

**Étape 3 :** Modifier `.env`
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votresalon.com
MAIL_FROM_NAME="Salon de Coiffure Jean"
```

**Test :**
```php
// Dans php artisan tinker
use Illuminate\Support\Facades\Mail;

Mail::raw('Test email', function ($message) {
    $message->to('test@example.com')
            ->subject('Email de test');
});

// Puis aller sur mailtrap.io pour voir l'email
```

### Option 2 : Mailgun (PRODUCTION) 💰

**Tarification :**
- **Gratuit :** 1000 emails/mois les 3 premiers mois
- **Payant :** $35/mois pour 50 000 emails ensuite

**Quand utiliser :** Quand le site est en production (en ligne)

**Configuration :**

**Étape 1 :** Créer un compte sur [mailgun.com](https://www.mailgun.com)

**Étape 2 :** Ajouter et vérifier votre domaine

**Étape 3 :** Récupérer API Key et Domain

**Étape 4 :** Installer le package
```bash
composer require symfony/mailgun-mailer symfony/http-client
```

**Étape 5 :** Modifier `.env`
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.votredomaine.com
MAILGUN_SECRET=votre_api_key
MAIL_FROM_ADDRESS=noreply@votredomaine.com
MAIL_FROM_NAME="Salon de Coiffure Jean"
```

### Option 3 : Gmail SMTP (SIMPLE mais limité) ⚠️

**Avantages :**
- ✅ Gratuit
- ✅ Facile à configurer

**Inconvénients :**
- ❌ Limite : 500 emails/jour
- ❌ Peut être bloqué comme spam
- ❌ Moins professionnel

**Configuration :**

**Étape 1 :** Activer la validation en 2 étapes sur votre compte Google

**Étape 2 :** Créer un "Mot de passe d'application"
- Aller sur https://myaccount.google.com/security
- "Mots de passe d'application"
- Sélectionner "Autre" et donner un nom (ex: "Laravel Barber")
- Copier le mot de passe généré

**Étape 3 :** Modifier `.env`
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre.email@gmail.com
MAIL_PASSWORD=votre_mot_de_passe_application
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre.email@gmail.com
MAIL_FROM_NAME="Salon de Coiffure Jean"
```

### 📝 Créer les Mailable Classes

**Commandes :**
```bash
php artisan make:mail NewReservationMail
php artisan make:mail ReservationConfirmationMail
php artisan make:mail ReservationCancelledMail
php artisan make:mail ReservationRescheduledMail
```

**Exemple : Email de confirmation de réservation**

**Fichier :** `app/Mail/ReservationConfirmationMail.php`

```php
<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this->subject('Confirmation de votre rendez-vous')
                    ->view('emails.reservation-confirmation');
    }
}
```

**Fichier :** `resources/views/emails/reservation-confirmation.blade.php`

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 5px 5px;
        }
        .info-box {
            background: white;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Réservation confirmée !</h1>
        </div>

        <div class="content">
            <p>Bonjour {{ $reservation->user->full_name }},</p>

            <p>Votre rendez-vous a été confirmé avec succès.</p>

            <div class="info-box">
                <h3>📅 Détails de votre rendez-vous</h3>
                <p><strong>Date :</strong> {{ $reservation->availability->date->format('d/m/Y') }}</p>
                <p><strong>Heure :</strong> {{ $reservation->availability->start_time }} - {{ $reservation->availability->end_time }}</p>
                @if($reservation->note)
                    <p><strong>Note :</strong> {{ $reservation->note }}</p>
                @endif
            </div>

            <p>Merci de votre confiance !</p>

            <p style="margin-top: 30px; font-size: 12px; color: #666;">
                En cas de besoin, vous pouvez nous contacter au : <strong>06 12 34 56 78</strong>
            </p>
        </div>

        <div class="footer">
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>
```

**Utilisation dans un controller :**

```php
use App\Mail\ReservationConfirmationMail;
use Illuminate\Support\Facades\Mail;

// Après création de la réservation
Mail::to($reservation->user->email)->send(new ReservationConfirmationMail($reservation));
```

### 🚀 Utiliser les Queues (Files d'attente)

**Pourquoi ?**
- Envoyer un email prend 2-3 secondes
- Ça ralentit la réponse au client
- Solution : Mettre l'envoi dans une queue (en arrière-plan)

**Configuration :**

**Étape 1 :** Modifier `.env`
```env
QUEUE_CONNECTION=database
```

**Étape 2 :** Créer la table des jobs
```bash
php artisan queue:table
php artisan migrate
```

**Étape 3 :** Modifier le Mailable pour utiliser la queue

```php
class ReservationConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    // ...
}
```

**Étape 4 :** Lancer le worker (en développement)
```bash
php artisan queue:work
```

En production, utiliser Supervisor pour que le worker tourne en permanence.

---

## 📱 2. SERVICE SMS (Optionnel mais recommandé)

### Pourquoi ?

- Les clients lisent 98% des SMS vs 20% des emails
- Rappels de RDV plus efficaces
- Notifications urgentes (annulations)

### Option 1 : Twilio 🟢 RECOMMANDÉ

**Tarification :**
- **Sans abonnement** : Paiement à l'usage
- **Prix SMS France :** $0.0079 par SMS
- **Exemple :** 100 SMS/mois = ~$0.80/mois

**Configuration :**

**Étape 1 :** Créer un compte sur [twilio.com](https://www.twilio.com)

**Étape 2 :** Obtenir un numéro de téléphone Twilio

**Étape 3 :** Récupérer Account SID et Auth Token

**Étape 4 :** Installer le package
```bash
composer require twilio/sdk
```

**Étape 5 :** Ajouter dans `.env`
```env
TWILIO_SID=votre_account_sid
TWILIO_TOKEN=votre_auth_token
TWILIO_FROM=+33123456789
```

**Étape 6 :** Créer un service SMS

**Fichier :** `app/Services/SmsService.php`

```php
<?php

namespace App\Services;

use Twilio\Rest\Client;

class SmsService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
        $this->from = config('services.twilio.from');
    }

    /**
     * Envoyer un SMS
     */
    public function send($to, $message)
    {
        try {
            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            \Log::error('Erreur SMS: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * SMS de confirmation de réservation
     */
    public function sendReservationConfirmation($reservation)
    {
        $message = sprintf(
            "Bonjour %s, votre RDV est confirmé pour le %s à %s. À bientôt !",
            $reservation->user->full_name,
            $reservation->availability->date->format('d/m/Y'),
            $reservation->availability->start_time
        );

        return $this->send($reservation->user->phone, $message);
    }

    /**
     * SMS d'annulation
     */
    public function sendCancellation($reservation)
    {
        $message = sprintf(
            "Bonjour %s, votre RDV du %s à %s a été annulé. Contactez-nous pour plus d'infos.",
            $reservation->user->full_name,
            $reservation->availability->date->format('d/m/Y'),
            $reservation->availability->start_time
        );

        return $this->send($reservation->user->phone, $message);
    }
}
```

**Fichier :** `config/services.php` (ajouter)

```php
'twilio' => [
    'sid' => env('TWILIO_SID'),
    'token' => env('TWILIO_TOKEN'),
    'from' => env('TWILIO_FROM'),
],
```

**Utilisation :**

```php
use App\Services\SmsService;

$smsService = new SmsService();
$smsService->sendReservationConfirmation($reservation);
```

### Option 2 : Vonage (ex-Nexmo)

Similar à Twilio, légèrement plus cher en France.

### Option 3 : OVH SMS

**Avantages :**
- Entreprise française
- RGPD compliant

**Inconvénients :**
- API plus complexe
- Documentation moins bonne

**Tarif :** À partir de €0.035/SMS

---

## 📅 3. GÉNÉRATION DE FICHIERS .ICS (Calendrier)

### Pourquoi ?

Permettre aux clients d'ajouter le RDV à leur calendrier (Google Calendar, Outlook, Apple Calendar)

### Package recommandé : Spatie iCalendar

**Installation :**
```bash
composer require spatie/laravel-icalendar
```

**Exemple d'utilisation :**

```php
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

public function downloadCalendar($reservationId)
{
    $reservation = Reservation::with(['user', 'availability'])->findOrFail($reservationId);

    $event = Event::create()
        ->name('Rendez-vous Coiffeur')
        ->description($reservation->note ?? 'Coupe de cheveux')
        ->startsAt($reservation->availability->date->setTimeFromTimeString($reservation->availability->start_time))
        ->endsAt($reservation->availability->date->setTimeFromTimeString($reservation->availability->end_time))
        ->address('123 Rue du Salon, 75001 Paris'); // Mettre votre vraie adresse

    $calendar = Calendar::create()
        ->event($event)
        ->productIdentifier('Salon de Coiffure');

    return response($calendar->get())
        ->header('Content-Type', 'text/calendar; charset=utf-8')
        ->header('Content-Disposition', 'attachment; filename="rendez-vous.ics"');
}
```

**Dans la vue de confirmation :**

```blade
<a href="{{ route('booking.calendar', $reservation->id) }}" class="btn">
    📅 Ajouter à mon calendrier
</a>
```

---

## 💳 4. SERVICE DE PAIEMENT (Pour plus tard)

### Pourquoi ?

**Pour l'avenir :** Demander un acompte (5-10€) pour éviter les no-shows (clients qui ne viennent pas).

### Option 1 : Stripe 🟢 RECOMMANDÉ

**Avantages :**
- ✅ Le plus simple à intégrer
- ✅ Documentation excellente
- ✅ Support Laravel natif
- ✅ Interface moderne

**Tarification :**
- **Frais :** 1.5% + 0.25€ par transaction
- **Exemple :** Acompte de 5€ → Vous recevez 4.66€

**Installation :**
```bash
composer require stripe/stripe-php
```

**Configuration :**

**Étape 1 :** Créer un compte sur [stripe.com](https://stripe.com)

**Étape 2 :** Récupérer les clés API (Publishable key et Secret key)

**Étape 3 :** Ajouter dans `.env`
```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

**Exemple de code :**

```php
use Stripe\Stripe;
use Stripe\Charge;

Stripe::setApiKey(config('services.stripe.secret'));

$charge = Charge::create([
    'amount' => 500, // 5.00€ en centimes
    'currency' => 'eur',
    'source' => $request->stripeToken,
    'description' => 'Acompte réservation coiffure',
    'metadata' => [
        'reservation_id' => $reservation->id
    ]
]);
```

**Frontend (Stripe Checkout) :**

```html
<script src="https://js.stripe.com/v3/"></script>
<button id="checkout-button">Payer l'acompte (5€)</button>

<script>
var stripe = Stripe('{{ config("services.stripe.key") }}');

document.getElementById('checkout-button').addEventListener('click', function() {
    stripe.redirectToCheckout({
        lineItems: [{
            price: 'price_xxx', // ID du prix créé dans Stripe Dashboard
            quantity: 1
        }],
        mode: 'payment',
        successUrl: '{{ url("/booking/success") }}',
        cancelUrl: '{{ url("/booking/cancel") }}'
    });
});
</script>
```

### Option 2 : PayPal

**Avantages :**
- Plus connu des clients français
- Même principe que Stripe

**Inconvénients :**
- Interface moins moderne
- Intégration un peu plus complexe

---

## 🗺️ 5. GOOGLE MAPS (Optionnel)

### Pourquoi ?

Afficher une carte pour que les clients trouvent le salon.

### API Google Maps

**Gratuit jusqu'à :**
- 28 000 chargements de carte/mois
- Largement suffisant pour un salon de coiffure

**Configuration :**

**Étape 1 :** Activer l'API sur [console.cloud.google.com](https://console.cloud.google.com)

**Étape 2 :** Créer une clé API

**Étape 3 :** Ajouter dans `.env`
```env
GOOGLE_MAPS_API_KEY=votre_cle_api
```

**Exemple d'utilisation :**

```blade
<div id="map" style="width: 100%; height: 400px;"></div>

<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}"></script>
<script>
function initMap() {
    const salon = { lat: 48.8566, lng: 2.3522 }; // Coordonnées de votre salon

    const map = new google.maps.Map(document.getElementById('map'), {
        zoom: 15,
        center: salon
    });

    const marker = new google.maps.Marker({
        position: salon,
        map: map,
        title: 'Salon de Coiffure'
    });
}

initMap();
</script>
```

---

## 📊 RÉCAPITULATIF DES COÛTS

### Phase de développement (GRATUIT)
- ✅ Mailtrap : 0€
- ✅ Pas de SMS
- ✅ Pas de paiement

**Total : 0€/mois**

### Phase de lancement (6 premiers mois)
- ✅ Mailgun : 1000 emails gratuits/mois
- ✅ Twilio : ~10€/mois (100 SMS)
- ✅ Stripe : Seulement si paiements activés

**Total : 10€/mois**

### Phase mature (après 6 mois)
- ✅ Mailgun : 35€/mois (50 000 emails)
- ✅ Twilio : ~30€/mois (300 SMS)
- ✅ Stripe : Frais uniquement sur transactions

**Total : 65€/mois**

---

## 🎯 RECOMMANDATION FINALE

### Pour démarrer (MAINTENANT)
```
✅ Mailtrap (emails en test)
❌ Pas de SMS (optionnel)
❌ Pas de paiement (pas nécessaire)
❌ Pas de Google Maps (optionnel)
```

### Quand le site fonctionne bien (après 1-2 mois)
```
✅ Mailgun (emails en production)
✅ Twilio (SMS pour rappels)
❌ Stripe (seulement si problème de no-shows)
✅ Google Maps (pour faciliter l'accès)
```

### Configuration recommandée finale
```
✅ Mailgun (emails transactionnels)
✅ Twilio (SMS de rappel 24h avant)
✅ Stripe (acompte de 5€ remboursable)
✅ Google Maps (carte du salon)
```

---

## 📝 CHECKLIST D'INTÉGRATION

### Emails (Essentiel)
- [ ] Compte Mailtrap créé
- [ ] .env configuré avec credentials
- [ ] Test d'envoi réussi
- [ ] Mailable classes créées
- [ ] Templates d'emails créés
- [ ] Queue configurée

### SMS (Recommandé)
- [ ] Compte Twilio créé
- [ ] Numéro Twilio obtenu
- [ ] Package installé
- [ ] Service SMS créé
- [ ] Test d'envoi réussi

### Calendrier (Bonus)
- [ ] Package Spatie installé
- [ ] Route de téléchargement créée
- [ ] Bouton dans email de confirmation

### Paiement (Futur)
- [ ] Compte Stripe créé
- [ ] Clés API récupérées
- [ ] Checkout intégré
- [ ] Webhooks configurés

---

**Bon courage pour l'intégration ! 🚀**
