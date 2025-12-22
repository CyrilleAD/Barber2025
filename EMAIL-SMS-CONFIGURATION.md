# 📧 Configuration Emails & SMS - Barber Shop

> Guide complet pour configurer l'envoi d'emails et de SMS pour les notifications de réservation

---

## 📋 Table des matières

1. [Vue d'ensemble](#vue-densemble)
2. [Configuration Email](#configuration-email)
3. [Configuration SMS (Optionnel)](#configuration-sms)
4. [Informations à fournir](#informations-à-fournir)
5. [Providers recommandés](#providers-recommandés)
6. [Test de configuration](#test-de-configuration)

---

## 🎯 Vue d'ensemble

L'application envoie 3 types de notifications par email:

1. **✅ Confirmation de réservation** - Envoyé immédiatement après la réservation
2. **⏰ Rappel de rendez-vous** - Envoyé 24h avant le rendez-vous
3. **❌ Annulation** - Envoyé lors de l'annulation d'un rendez-vous

---

## 📧 Configuration Email

### Option 1: Gmail (Le plus simple pour commencer)

#### Étapes de configuration:

1. **Activer l'accès moins sécurisé** OU **Créer un mot de passe d'application**

   **Méthode recommandée: Mot de passe d'application**
   - Allez sur https://myaccount.google.com/security
   - Activez la validation en 2 étapes
   - Allez dans "Mots de passe d'application"
   - Générez un nouveau mot de passe pour "Mail"
   - Copiez le mot de passe généré (16 caractères)

2. **Configurer le fichier `.env`**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-application
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=votre-email@gmail.com
MAIL_FROM_NAME="Barber Shop"
```

#### ⚠️ Limitations Gmail:
- Maximum 500 emails par jour (version gratuite)
- Peut être marqué comme spam si volume trop élevé
- **Recommandé uniquement pour le développement/test**

---

### Option 2: Mailtrap (Pour le développement/test)

**Parfait pour tester sans envoyer de vrais emails**

1. **Créer un compte gratuit**
   - Allez sur https://mailtrap.io
   - Créez un compte gratuit
   - Créez une inbox

2. **Récupérer les credentials**
   - Dans votre inbox, cliquez sur "Show Credentials"
   - Copiez les informations SMTP

3. **Configurer `.env`**

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre-username-mailtrap
MAIL_PASSWORD=votre-password-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@barbershop.com
MAIL_FROM_NAME="Barber Shop"
```

#### ✅ Avantages Mailtrap:
- Parfait pour le développement
- Tous les emails sont capturés (aucun envoi réel)
- Interface web pour visualiser les emails
- Gratuit jusqu'à 500 emails/mois

---

### Option 3: SendGrid (Production - Recommandé)

**Service professionnel avec haute délivrabilité**

1. **Créer un compte SendGrid**
   - https://signup.sendgrid.com
   - Plan gratuit: 100 emails/jour
   - Plans payants à partir de 14.95$/mois

2. **Créer une API Key**
   - Dashboard → Settings → API Keys
   - Créer une nouvelle clé avec accès "Mail Send"
   - Copiez la clé (elle ne sera affichée qu'une fois)

3. **Vérifier votre domaine** (optionnel mais recommandé)
   - Settings → Sender Authentication
   - Authentifier votre domaine
   - Ajouter les enregistrements DNS fournis

4. **Configurer `.env`**

```env
MAIL_MAILER=sendgrid
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=votre-api-key-sendgrid
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votredomaine.com
MAIL_FROM_NAME="Barber Shop"
```

5. **Installer le package SendGrid** (si besoin)

```bash
composer require sendgrid/sendgrid
```

#### ✅ Avantages SendGrid:
- Haute délivrabilité
- 100 emails/jour gratuits
- Statistiques détaillées
- Gestion des bounces et spam
- Support professionnel

---

### Option 4: Amazon SES (Production - Économique)

**Le moins cher pour gros volumes**

1. **Créer un compte AWS**
   - https://aws.amazon.com
   - Activer Amazon SES

2. **Vérifier l'email expéditeur**
   - SES → Email Addresses
   - Ajouter et vérifier votre email

3. **Sortir du sandbox** (pour prod)
   - Par défaut, SES est en "sandbox mode"
   - Request production access via le support AWS

4. **Créer des credentials SMTP**
   - SES → SMTP Settings
   - Créer des credentials SMTP
   - Copiez les informations

5. **Configurer `.env`**

```env
MAIL_MAILER=ses
MAIL_HOST=email-smtp.us-east-1.amazonaws.com
MAIL_PORT=587
MAIL_USERNAME=votre-smtp-username
MAIL_PASSWORD=votre-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votredomaine.com
MAIL_FROM_NAME="Barber Shop"

# Si vous utilisez l'API SES directement
AWS_ACCESS_KEY_ID=votre-access-key
AWS_SECRET_ACCESS_KEY=votre-secret-key
AWS_DEFAULT_REGION=us-east-1
```

#### ✅ Avantages Amazon SES:
- Très économique (0.10$ pour 1000 emails)
- Très scalable
- Intégration AWS
- **Recommandé si vous avez déjà des services AWS**

---

### Option 5: Mailgun

**Alternative populaire à SendGrid**

1. **Créer un compte**
   - https://www.mailgun.com
   - Plan gratuit: 5000 emails/mois (3 premiers mois)

2. **Configurer `.env`**

```env
MAIL_MAILER=mailgun
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=postmaster@votredomaine.mailgun.org
MAIL_PASSWORD=votre-password-mailgun
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votredomaine.com
MAIL_FROM_NAME="Barber Shop"

MAILGUN_DOMAIN=votredomaine.mailgun.org
MAILGUN_SECRET=votre-api-key
```

---

## 📱 Configuration SMS (Optionnel)

Les SMS peuvent être utilisés en complément des emails pour les rappels.

### Option 1: Twilio (Recommandé)

**Leader mondial des SMS**

1. **Créer un compte Twilio**
   - https://www.twilio.com/try-twilio
   - Crédit gratuit de 15$ pour tester

2. **Obtenir un numéro de téléphone**
   - Console → Phone Numbers
   - Acheter un numéro (environ 1$/mois)

3. **Récupérer les credentials**
   - Account SID
   - Auth Token

4. **Installer le package**

```bash
composer require twilio/sdk
```

5. **Configurer `.env`**

```env
TWILIO_SID=votre-account-sid
TWILIO_TOKEN=votre-auth-token
TWILIO_FROM=+33123456789
```

#### 💰 Tarifs Twilio (approximatifs):
- SMS France: ~0.08€ par SMS
- Numéro de téléphone: ~1€/mois

---

### Option 2: OVH SMS

**Solution française, parfaite pour la France**

1. **Créer un compte OVH**
   - https://www.ovhtelecom.fr/sms

2. **Commander des crédits SMS**
   - À partir de 50€ de crédits

3. **Configurer `.env`**

```env
OVH_SMS_ACCOUNT=sms-xx12345-1
OVH_SMS_USER=votre-user
OVH_SMS_PASSWORD=votre-password
OVH_SMS_FROM=BarbShop
```

#### 💰 Tarifs OVH:
- SMS France: ~0.035€ par SMS
- Pas de frais d'abonnement
- **Recommandé pour la France**

---

### Option 3: Orange API SMS

**Opérateur français**

1. **Créer un compte développeur**
   - https://developer.orange.com

2. **Souscrire à l'API SMS**

3. **Configuration similaire à OVH**

---

## 🔑 Informations à fournir

Pour configurer les emails et SMS, j'ai besoin des informations suivantes:

### Pour les Emails:

Choisissez UN provider et fournissez:

#### Si Gmail:
```
✅ Email Gmail: _________________
✅ Mot de passe d'application: _________________
```

#### Si Mailtrap (dev/test):
```
✅ Username Mailtrap: _________________
✅ Password Mailtrap: _________________
```

#### Si SendGrid:
```
✅ API Key SendGrid: _________________
✅ Email expéditeur vérifié: _________________
```

#### Si Amazon SES:
```
✅ SMTP Username: _________________
✅ SMTP Password: _________________
✅ Région AWS: _________________
✅ Email expéditeur vérifié: _________________
```

#### Si Mailgun:
```
✅ Domain Mailgun: _________________
✅ API Key: _________________
✅ SMTP Password: _________________
```

### Pour les SMS (Optionnel):

#### Si Twilio:
```
✅ Account SID: _________________
✅ Auth Token: _________________
✅ Numéro Twilio (format +33...): _________________
```

#### Si OVH SMS:
```
✅ Account SMS: _________________
✅ User: _________________
✅ Password: _________________
✅ Nom expéditeur (11 car. max): _________________
```

### Informations de l'entreprise:

```
✅ Nom du salon: _________________
✅ Adresse complète: _________________
✅ Téléphone: _________________
✅ Email de contact: _________________
✅ Site web (si existant): _________________
```

---

## 🏆 Providers Recommandés

### Pour le Développement/Test:
1. **Mailtrap** (1er choix)
2. **Gmail** (2ème choix)

### Pour la Production:

#### Petite structure (< 1000 emails/mois):
1. **SendGrid** - Plan gratuit 100/jour
2. **Mailgun** - Plan gratuit 5000/mois

#### Moyenne structure (1000-10000 emails/mois):
1. **SendGrid** - 14.95$/mois
2. **Mailgun** - Plans flexibles

#### Grande structure (> 10000 emails/mois):
1. **Amazon SES** - 0.10$/1000 emails
2. **SendGrid** - Plans entreprise

### Pour les SMS:
1. **OVH SMS** - Meilleur prix en France
2. **Twilio** - Plus fiable, international

---

## ✅ Test de configuration

Une fois configuré, testez avec ces commandes:

### Test Email:

```bash
# Via Tinker
php artisan tinker

# Dans Tinker:
Mail::raw('Test email', function($message) {
    $message->to('votre-email@example.com')
            ->subject('Test Barber Shop');
});

# Sortir de Tinker
exit
```

### Test avec une vraie réservation:

```bash
# Créer une réservation de test via l'interface web
# Vérifier la réception de l'email de confirmation
```

### Vérifier les logs:

```bash
# Voir les logs Laravel
tail -f storage/logs/laravel.log

# Si mail.log activé
tail -f storage/logs/mail.log
```

---

## 🐛 Dépannage

### Email ne s'envoie pas:

1. **Vérifier les logs**
```bash
tail -f storage/logs/laravel.log
```

2. **Vérifier la queue** (si activée)
```bash
php artisan queue:work
```

3. **Tester la connexion SMTP**
```bash
telnet smtp.gmail.com 587
```

4. **Vérifier le .env**
- Pas d'espaces autour du `=`
- Guillemets si espaces dans les valeurs
- Pas de caractères spéciaux non échappés

### Email arrive en spam:

1. **Configurer SPF, DKIM, DMARC**
   - Ajouter des enregistrements DNS
   - Votre provider (SendGrid, SES, etc.) fournit les valeurs

2. **Vérifier l'email expéditeur**
   - Utiliser un domaine vérifié
   - Éviter les emails @gmail.com en production

3. **Surveiller la réputation**
   - https://www.mail-tester.com
   - Score minimum: 7/10

---

## 📞 Support

Si vous rencontrez des problèmes:

1. Vérifiez les logs: `storage/logs/laravel.log`
2. Testez avec Mailtrap d'abord (plus simple)
3. Consultez la documentation de votre provider
4. Contactez le support technique

---

## 🚀 Prochaines étapes

Une fois les informations fournies, je vais:

1. ✅ Configurer le fichier `.env`
2. ✅ Tester l'envoi d'emails
3. ✅ Intégrer l'envoi dans le BookingController
4. ✅ Créer une commande pour les rappels automatiques (cron)
5. ✅ (Optionnel) Configurer les SMS

---

**Quel provider souhaitez-vous utiliser ?** 🤔

- [ ] **Mailtrap** (test/dev - le plus simple)
- [ ] **Gmail** (test/dev)
- [ ] **SendGrid** (production - recommandé)
- [ ] **Amazon SES** (production - économique)
- [ ] **Mailgun** (production)
- [ ] **Autre** (précisez)

**SMS souhaité ?**
- [ ] Oui (**OVH SMS** ou **Twilio**)
- [ ] Non (emails uniquement)

---

<p align="center">
  <strong>Une fois le choix fait, fournissez-moi les credentials et je configure tout ! 🚀</strong>
</p>
