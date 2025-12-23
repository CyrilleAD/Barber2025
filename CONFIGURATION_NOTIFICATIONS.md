# Configuration des notifications (Email & SMS)

## État actuel

### ✅ Ce qui fonctionne
- SMS au barbier (+18199790498) ✓
- Formatage automatique des numéros québécois (ajout de +1) ✓
- Système de notifications intégré ✓

### ⚠️ Actions requises pour activer complètement

## 1. SendGrid - Configuration des emails

### Problème actuel
```
Erreur: The from address does not match a verified Sender Identity
```

### Solution: Vérifier votre adresse email d'envoi

**Étape 1: Aller sur SendGrid**
- Connectez-vous à https://app.sendgrid.com/
- Allez dans **Settings** → **Sender Authentication**

**Étape 2: Choisir une option**

#### Option A: Single Sender Verification (Recommandé pour débuter)
1. Cliquez sur "Verify a Single Sender"
2. Remplissez le formulaire:
   - **From Name**: Barber2025
   - **From Email Address**: jeanjj030@gmail.com
   - **Reply To**: jeanjj030@gmail.com
   - **Company Address**: Votre adresse
   - **City, State, Zip Code**: Votre ville, province, code postal
   - **Country**: Canada
3. Cliquez sur "Create"
4. Vérifiez votre email (jeanjj030@gmail.com) et cliquez sur le lien de confirmation

#### Option B: Domain Authentication (Pour production)
1. Cliquez sur "Authenticate Your Domain"
2. Suivez les instructions pour configurer les DNS de votre domaine
3. Plus complexe mais meilleure délivrabilité

**Une fois vérifié**: Les emails fonctionneront immédiatement!

## 2. Twilio - Configuration des SMS

### Problème actuel
```
Erreur: Trial accounts cannot send messages to unverified numbers
```

Votre compte Twilio est en mode **Trial** (essai gratuit).

### Solution: Choisir une option

#### Option A: Vérifier les numéros de téléphone de vos clients (Pour tests)
1. Allez sur https://console.twilio.com/
2. Allez dans **Phone Numbers** → **Verified Caller IDs**
3. Cliquez sur "+" pour ajouter un numéro
4. Entrez le numéro de téléphone d'un client test
5. Twilio enverra un code de vérification
6. Une fois vérifié, ce numéro pourra recevoir des SMS

**Limitations**:
- Vous devez vérifier chaque numéro manuellement
- Les SMS incluront un préfixe "Sent from your Twilio trial account"
- Maximum de numéros vérifiés limité

#### Option B: Upgrader votre compte Twilio (Recommandé pour production)
1. Allez sur https://console.twilio.com/
2. Cliquez sur "Upgrade" dans le menu
3. Ajoutez des fonds (minimum 20$)

**Avantages**:
- Peut envoyer à n'importe quel numéro
- Pas de préfixe "trial account"
- Meilleure délivrabilité
- Coût: ~0.0079$ USD par SMS au Canada

### Prix approximatifs
- SMS au Canada: ~0.0079$ USD / SMS
- 100 SMS ≈ 0.79$ USD
- 1000 SMS ≈ 7.90$ USD

## 3. Format des numéros de téléphone

Le système gère automatiquement les formats québécois:

### Formats acceptés (tous convertis en +1XXXXXXXXXX)
- `5141234567` → `+15141234567`
- `514-123-4567` → `+15141234567`
- `(514) 123-4567` → `+15141234567`
- `1-514-123-4567` → `+15141234567`
- `+1 514 123 4567` → `+15141234567`

## 4. Test des notifications

Un script de test est disponible:

```bash
php test_notifications.php
```

Ce script teste:
- ✅ Récupération des réservations
- ✅ Envoi SMS au client
- ✅ Envoi SMS au barbier
- ✅ Envoi email au barbier
- ✅ Envoi email au client
- ✅ Service de notifications complet

## 5. Checklist de mise en production

### Avant de lancer en production:

- [ ] Vérifier l'adresse email sur SendGrid (jeanjj030@gmail.com)
- [ ] Tester l'envoi d'email après vérification
- [ ] Décider: Vérifier des numéros manuellement OU upgrader Twilio
- [ ] Tester avec un vrai client (numéro vérifié ou compte upgradé)
- [ ] Vérifier les logs dans `storage/logs/laravel.log`
- [ ] (Optionnel) Configurer un domaine personnalisé pour les emails

## 6. Vérification des logs

Pour voir si les notifications sont envoyées:

```bash
# Voir les logs en temps réel
php artisan pail

# Ou consulter le fichier de log
type storage\logs\laravel.log
```

Cherchez:
- `Email de nouvelle réservation envoyé au barbier`
- `SMS de nouvelle réservation envoyé au barbier`
- `Email de confirmation envoyé au client`
- `SMS de confirmation envoyé au client`

## 7. Contacts et support

### SendGrid
- Documentation: https://docs.sendgrid.com/
- Support: https://support.sendgrid.com/

### Twilio
- Documentation: https://www.twilio.com/docs
- Console: https://console.twilio.com/
- Support: https://support.twilio.com/

## 8. Résumé des coûts

### SendGrid (Emails)
- Plan gratuit: 100 emails/jour
- Si besoin de plus: Plans à partir de 15$ USD/mois

### Twilio (SMS)
- Trial: Gratuit mais limitations
- Production: ~20$ USD de crédit initial
- Consommation: ~0.0079$ USD par SMS au Canada

---

**Dernière mise à jour**: 2025-12-22
