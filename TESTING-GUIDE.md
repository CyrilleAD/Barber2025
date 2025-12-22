# 🧪 Guide de Test - Barber Shop PWA

Ce guide vous permet de tester toutes les fonctionnalités premium implémentées.

---

## 🚀 Démarrage Rapide

### 1. Lancer l'application

```bash
# Démarrer le serveur Laravel
php artisan serve

# Ouvrir dans le navigateur
http://localhost:8000
```

### 2. Naviguer vers la réservation

```
http://localhost:8000/booking/select-service
```

---

## ✅ Tests par Fonctionnalité

### 📱 Test 1: Design System & Composants

**Objectif:** Vérifier que le design system est appliqué correctement

**Steps:**
1. Ouvrir n'importe quelle page de réservation
2. Vérifier les couleurs de marque:
   - Primary: #0F172A (bleu très foncé)
   - Accent: #F59E0B (orange/or)
   - Success: #10B981 (vert)
3. Vérifier les espacements cohérents
4. Vérifier les ombres sur les cards
5. Vérifier les transitions au hover

**Résultat attendu:**
- ✅ Couleurs cohérentes partout
- ✅ Espacement harmonieux
- ✅ Ombres subtiles
- ✅ Transitions fluides (0.3s)

---

### 🔄 Test 2: Navigation Progressive

**Objectif:** Tester le parcours de réservation complet

**Steps:**
1. Commencer sur `/booking/select-service`
2. Vérifier l'indicateur de progression: **Étape 1/4**
3. Sélectionner un service (ex: "Coupe Classique")
4. Cliquer "Suivant" → Étape 2/4
5. Sélectionner un barbier
6. Cliquer "Suivant" → Étape 3/4
7. Sélectionner une date et un créneau
8. Remplir le formulaire
9. Cliquer "Confirmer" → Étape 4/4

**Résultat attendu:**
- ✅ Indicateur de progression se met à jour
- ✅ Étapes marquées comme complétées (✓)
- ✅ Bouton "Retour" fonctionne
- ✅ Données sauvegardées entre étapes
- ✅ Page de confirmation affichée

---

### 🎴 Test 3: Sélection de Service

**Objectif:** Tester les cards de service

**Steps:**
1. Aller sur `/booking/select-service`
2. Survoler une card de service
3. Cliquer sur une card
4. Vérifier l'état sélectionné
5. Changer de sélection

**Résultat attendu:**
- ✅ Animation au hover (scale 1.02)
- ✅ Ripple effect au clic
- ✅ Border accent (#F59E0B) quand sélectionné
- ✅ Prix et durée visibles
- ✅ Icône personnalisée par service

---

### 👤 Test 4: Sélection de Barbier

**Objectif:** Tester les cards de barbier avec avis

**Steps:**
1. Aller sur `/booking/select-barber`
2. Observer les cards de barbier
3. Vérifier le badge "Recommandé"
4. Vérifier les notes (étoiles)
5. Cliquer pour sélectionner

**Résultat attendu:**
- ✅ Photo ou avatar placeholder
- ✅ Nom + spécialités
- ✅ Note avec étoiles dorées
- ✅ Badge "Recommandé" sur certains
- ✅ Animation de sélection

---

### 📅 Test 5: Calendrier Mobile

**Objectif:** Tester le calendrier optimisé mobile

**Steps:**
1. Aller sur `/booking/select-date`
2. Réduire la fenêtre en taille mobile (< 640px)
3. Swiper horizontalement le calendrier
4. Cliquer sur les dots de pagination
5. Sélectionner une date
6. Vérifier les créneaux en 2 colonnes

**Résultat attendu:**
- ✅ Calendrier défile horizontalement
- ✅ Affichage par 5 jours
- ✅ Dots de navigation fonctionnels
- ✅ Date sélectionnée highlighted
- ✅ Créneaux en grille 2 colonnes (mobile)
- ✅ Badges "Disponible" / "Complet"

---

### 📝 Test 6: Formulaire avec Validation

**Objectif:** Tester la validation temps réel

**Steps:**
1. Sur `/booking/select-date`, remplir le formulaire
2. Laisser un champ vide et cliquer "Confirmer"
3. Vérifier le message d'erreur
4. Entrer un email invalide (ex: "test")
5. Vérifier l'erreur email
6. Entrer un téléphone invalide
7. Remplir correctement tous les champs
8. Soumettre

**Résultat attendu:**
- ✅ Message d'erreur "Ce champ est requis"
- ✅ Erreur email "Email invalide"
- ✅ Animation shake sur erreur
- ✅ Scroll vers le premier champ en erreur
- ✅ Validation réussie → page confirmation

---

### 💾 Test 7: Auto-sauvegarde Session

**Objectif:** Tester la persistance des données

**Steps:**
1. Commencer une réservation
2. Sélectionner service + barbier + date
3. Remplir partiellement le formulaire (nom + email)
4. **Rafraîchir la page** (F5)
5. Revenir sur `/booking/select-date`
6. Vérifier que les champs sont pré-remplis

**Résultat attendu:**
- ✅ Service/barbier/date conservés
- ✅ Nom et email pré-remplis
- ✅ Toast "Session restaurée"

---

### 🎊 Test 8: Page de Confirmation

**Objectif:** Tester l'animation de succès

**Steps:**
1. Compléter une réservation
2. Observer l'animation du checkmark
3. Observer les confettis
4. Vérifier le récapitulatif
5. Cliquer "Retour à l'accueil"

**Résultat attendu:**
- ✅ Checkmark animé (scale + check draw)
- ✅ Confettis multi-directionnels (3s)
- ✅ Vibration (si mobile)
- ✅ Récapitulatif complet affiché
- ✅ Boutons "Ajouter au calendrier" + "Accueil"

---

### 🔔 Test 9: Toast Notifications

**Objectif:** Tester le système de notifications

**Steps:**
1. Ouvrir la console navigateur (F12)
2. Taper: `toast.success('Test réussi!', 4000)`
3. Taper: `toast.error('Une erreur!', 6000)`
4. Taper: `toast.warning('Attention!', 5000)`
5. Taper: `toast.info('Information', 4000)`
6. Survoler un toast → doit mettre en pause
7. Cliquer sur le bouton X pour fermer

**Résultat attendu:**
- ✅ Toast apparaît en haut à droite (desktop)
- ✅ Toast en bas (mobile)
- ✅ Icône différente par type
- ✅ Couleur adaptée (vert, rouge, orange, bleu)
- ✅ Progress bar animée
- ✅ Pause au hover
- ✅ Fermeture au clic sur X
- ✅ Auto-dismiss après le délai

---

### 💧 Test 10: Ripple Effect

**Objectif:** Tester l'effet Material Design

**Steps:**
1. Cliquer sur n'importe quel bouton
2. Cliquer sur une card de service
3. Cliquer sur une card de barbier
4. Cliquer sur un créneau horaire
5. Observer l'effet d'ondulation

**Résultat attendu:**
- ✅ Ondulation part du point de clic
- ✅ Couleur adaptée au type de bouton
- ✅ Animation fluide (600ms)
- ✅ Fonctionne sur tous les boutons/cards

---

### 🎬 Test 11: Page Transitions

**Objectif:** Tester les transitions entre pages

**Steps:**
1. Cliquer sur un lien interne (ex: "Suivant")
2. Observer l'animation de sortie
3. Observer l'animation d'entrée de la nouvelle page
4. Observer la barre de chargement en haut
5. Vérifier la vibration (mobile)

**Résultat attendu:**
- ✅ Page actuelle: fade out + translateY(-10px)
- ✅ Nouvelle page: fade in + translateY(0)
- ✅ Barre de chargement dorée en haut
- ✅ Vibration subtile (15ms)
- ✅ Durée totale ~400ms

---

### 📱 Test 12: Installation PWA

**Objectif:** Tester l'installation comme app

#### Sur Desktop (Chrome/Edge):
1. Ouvrir l'app
2. Observer le toast "Installer Barber Shop..."
3. Cliquer sur le bouton "Installer"
4. Accepter l'installation
5. L'app s'ouvre en mode standalone
6. Vérifier dans le menu démarrer

**OU**

1. Icône d'installation dans la barre d'adresse
2. Cliquer dessus
3. Confirmer

#### Sur Android (Chrome):
1. Ouvrir l'app
2. Toast d'installation apparaît
3. Cliquer "Installer"
4. L'icône apparaît sur l'écran d'accueil
5. Ouvrir l'app → mode standalone

#### Sur iOS (Safari):
1. Ouvrir l'app dans Safari
2. Bouton "Partager" (carré avec flèche)
3. "Sur l'écran d'accueil"
4. Confirmer
5. L'icône apparaît

**Résultat attendu:**
- ✅ Toast d'installation affiché
- ✅ Installation réussie
- ✅ Icône visible (écran d'accueil / menu)
- ✅ App ouvre en mode standalone
- ✅ Pas de barre d'adresse en mode app

---

### 🌐 Test 13: Mode Offline

**Objectif:** Tester le fonctionnement hors ligne

**Steps:**
1. Ouvrir Chrome DevTools (F12)
2. Onglet "Network"
3. Sélectionner "Offline" dans le dropdown
4. Rafraîchir la page (F5)
5. Observer la page offline
6. Cliquer sur "Réessayer"
7. Remettre "Online"
8. La page se charge normalement

**Résultat attendu:**
- ✅ Page offline stylée s'affiche
- ✅ Icône de déconnexion animée (pulse)
- ✅ Message clair
- ✅ Conseils de dépannage
- ✅ Bouton "Réessayer"
- ✅ Auto-refresh quand connexion revient

---

### 🌙 Test 14: Dark Mode

**Objectif:** Tester le mode sombre

**Steps:**
1. Observer le bouton flottant (soleil/lune)
2. Cliquer dessus
3. Observer la transition vers dark mode
4. Vérifier tous les composants (cards, inputs, boutons)
5. Vérifier le toast de confirmation
6. Rafraîchir la page → dark mode conservé
7. Re-cliquer pour revenir en light mode

**Résultat attendu:**
- ✅ Toggle flottant visible
- ✅ Icône soleil → lune (rotation 180°)
- ✅ Transition fluide (0.3s)
- ✅ Tous les composants adaptés
- ✅ Toast "Mode sombre activé"
- ✅ Vibration (mobile)
- ✅ Persistance après refresh
- ✅ Meta theme-color change

**Vérifier les couleurs:**
- Background: #FFFFFF → #0F172A
- Text: #0F172A → #F8FAFC
- Cards: blanc → #1E293B
- Borders: #E2E8F0 → #334155

---

### 🎨 Test 15: Préférence Système (Dark Mode)

**Objectif:** Tester la détection automatique

**Steps:**
1. Dans Chrome DevTools → More Tools → Rendering
2. Scroll vers "Emulate CSS media feature prefers-color-scheme"
3. Sélectionner "dark"
4. Observer l'application passer en dark mode
5. Sélectionner "light"
6. Observer l'application passer en light mode

**Résultat attendu:**
- ✅ Dark mode activé automatiquement (si aucune préférence sauvegardée)
- ✅ Synchronisé avec la préférence système
- ✅ Toggle reflète le mode actuel

---

### ⚡ Test 16: Performance Optimizations

**Objectif:** Tester les optimisations

#### Lazy Loading:
1. Ouvrir DevTools → Network
2. Rafraîchir une page avec images
3. Scroller vers le bas
4. Observer les images se charger

**Résultat attendu:**
- ✅ Images chargées uniquement quand visibles
- ✅ Animation shimmer pendant chargement
- ✅ Fade-in après chargement

#### Prefetching:
1. Ouvrir DevTools → Network
2. Survoler un lien (sans cliquer)
3. Observer une requête prefetch
4. Cliquer sur le lien → chargement instantané

**Résultat attendu:**
- ✅ Prefetch au hover
- ✅ Chargement plus rapide

#### Connection Monitoring:
1. DevTools → Network → Slow 3G
2. Observer un toast "Connexion lente détectée"
3. Animations réduites
4. Remettre "Online"

**Résultat attendu:**
- ✅ Détection connexion lente
- ✅ Toast informatif
- ✅ Optimisations activées

---

### 📊 Test 17: Performance Metrics

**Objectif:** Vérifier les métriques de performance

**Steps:**
1. Ouvrir Chrome DevTools
2. Onglet "Lighthouse"
3. Cocher "Performance" et "Progressive Web App"
4. Cliquer "Generate report"
5. Attendre le résultat

**Résultat attendu:**
- ✅ Performance: > 85/100
- ✅ PWA: > 90/100
- ✅ Accessibility: > 85/100
- ✅ Best Practices: > 90/100
- ✅ SEO: > 80/100

**Console logs à vérifier:**
```
✅ Service Worker enregistré
⚡ first-paint: < 1000ms
⚡ first-contentful-paint: < 1500ms
📊 LCP: < 2500ms
⏱️ Page chargée en: < 3000ms
```

---

### 🔄 Test 18: Service Worker Cache

**Objectif:** Vérifier le cache du Service Worker

**Steps:**
1. DevTools → Application → Service Workers
2. Vérifier: "activated and running"
3. Application → Cache Storage
4. Vérifier 3 caches:
   - barber-v1.0.0-static
   - barber-v1.0.0-dynamic
   - barber-v1.0.0-images
5. Ouvrir chaque cache → voir les ressources

**Résultat attendu:**
- ✅ Service Worker actif
- ✅ 3 caches créés
- ✅ Assets dans static cache
- ✅ Pages visitées dans dynamic cache

---

### 🔔 Test 19: Update Notification

**Objectif:** Tester la notification de mise à jour

**Steps:**
1. Modifier `public/sw.js` (changer la version)
2. DevTools → Application → Service Workers
3. Cliquer "Update"
4. Observer le toast "Nouvelle version disponible"
5. Cliquer sur "Rafraîchir"
6. Page se recharge avec nouveau SW

**Résultat attendu:**
- ✅ Nouveau SW détecté
- ✅ Toast avec bouton "Rafraîchir"
- ✅ Update après clic
- ✅ Ancien cache supprimé

---

### 🎯 Test 20: Shortcuts PWA

**Objectif:** Tester les raccourcis d'app

**Steps:**
1. Installer l'app (voir Test 12)
2. Faire un clic droit sur l'icône (desktop)
3. Observer les shortcuts:
   - "Nouvelle réservation"
   - "Mes réservations"
4. Cliquer sur un shortcut

**Résultat attendu:**
- ✅ Shortcuts visibles au clic droit
- ✅ Icônes personnalisées
- ✅ Navigation directe vers la page

---

## 🐛 Tests de Régression

### Test de Navigation Complète

**Parcours complet sans erreur:**

1. ✅ Accueil → Réserver
2. ✅ Sélection service → Suivant
3. ✅ Sélection barbier → Suivant
4. ✅ Sélection date/créneau → Formulaire
5. ✅ Validation formulaire → Confirmation
6. ✅ Retour accueil

### Test Multi-Navigateurs

- ✅ Chrome (Desktop + Mobile)
- ✅ Firefox (Desktop + Mobile)
- ✅ Safari (Desktop + iOS)
- ✅ Edge (Desktop)

### Test Responsive

- ✅ Mobile (< 640px)
- ✅ Tablet (640px - 1024px)
- ✅ Desktop (> 1024px)

### Test Accessibility

- ✅ Navigation au clavier (Tab, Enter, Esc)
- ✅ Focus states visibles
- ✅ ARIA labels présents
- ✅ Contraste suffisant (4.5:1)
- ✅ Screen reader compatible

---

## 📋 Checklist de Test Complet

### Design & UX
- [ ] Couleurs cohérentes
- [ ] Espacements harmonieux
- [ ] Typographie lisible
- [ ] Ombres subtiles
- [ ] Transitions fluides

### Navigation
- [ ] Progression visible
- [ ] Retour fonctionne
- [ ] Liens actifs
- [ ] Breadcrumbs corrects

### Formulaires
- [ ] Validation temps réel
- [ ] Messages d'erreur clairs
- [ ] Auto-complétion
- [ ] Auto-sauvegarde

### Interactions
- [ ] Toast notifications
- [ ] Ripple effect
- [ ] Confetti
- [ ] Page transitions
- [ ] Haptic feedback

### PWA
- [ ] Installation réussie
- [ ] Offline mode
- [ ] Service Worker actif
- [ ] Cache fonctionnel
- [ ] Update notification

### Dark Mode
- [ ] Toggle fonctionne
- [ ] Persistance OK
- [ ] Tous composants adaptés
- [ ] Transitions fluides

### Performance
- [ ] Lazy loading
- [ ] Prefetching
- [ ] Lighthouse > 85
- [ ] Chargement < 3s

---

## 🚨 Problèmes Fréquents & Solutions

### Service Worker ne s'enregistre pas
**Problème:** Console error "Service Worker registration failed"
**Solution:**
```javascript
// Vérifier HTTPS (ou localhost)
// Vider le cache: DevTools → Application → Clear storage
```

### Dark mode ne persiste pas
**Problème:** Revient en light mode après refresh
**Solution:**
```javascript
// Vérifier localStorage
localStorage.getItem('barber-theme')
// Doit retourner 'dark' ou 'light'
```

### Toasts n'apparaissent pas
**Problème:** `toast.success()` ne fait rien
**Solution:**
```javascript
// Vérifier que toast-notifications.js est chargé
window.toast // doit exister
```

### PWA pas installable
**Problème:** Pas de prompt d'installation
**Solution:**
- Vérifier HTTPS
- Vérifier manifest.json
- Vérifier Service Worker actif
- Attendre 30 secondes après chargement

---

## ✅ Validation Finale

### Avant de déclarer "Production Ready"

1. [ ] Tous les tests passent
2. [ ] Lighthouse score > 85 (tous)
3. [ ] PWA installable sur mobile
4. [ ] Offline mode fonctionne
5. [ ] Dark mode complet
6. [ ] Performance optimale
7. [ ] Zero erreur console
8. [ ] Testé sur 3+ navigateurs
9. [ ] Testé sur mobile réel
10. [ ] Documentation à jour

---

**🎉 Tests terminés? Félicitations! L'app est Production Ready!**
