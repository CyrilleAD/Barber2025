# Icônes PWA - Barber Shop

## Génération automatique des icônes

Pour générer automatiquement toutes les tailles d'icônes nécessaires pour la PWA:

```bash
# 1. Installer sharp (si ce n'est pas déjà fait)
npm install sharp

# 2. Exécuter le générateur d'icônes
node generate-icons.js
```

Cette commande génère automatiquement:
- Toutes les tailles d'icônes PWA (72x72 à 512x512)
- Les icônes de raccourcis (shortcuts)
- Le badge pour les notifications

## Tailles générées

- `icon-72x72.png` - Favicon
- `icon-96x96.png` - Petite icône mobile
- `icon-128x128.png` - iOS small
- `icon-144x144.png` - Windows tile
- `icon-152x152.png` - iOS medium
- `icon-192x192.png` - Standard Android
- `icon-384x384.png` - Large
- `icon-512x512.png` - Splash screen

## Icônes de raccourcis

- `shortcut-booking.png` - Raccourci "Nouvelle réservation"
- `shortcut-my-bookings.png` - Raccourci "Mes réservations"
- `badge-72x72.png` - Badge pour les notifications push

## Personnalisation

Pour personnaliser l'icône de l'application:

1. Modifiez le fichier `app-icon.svg`
2. Relancez `node generate-icons.js`

## Méthode alternative (sans Node.js)

Si vous ne pouvez pas installer Sharp, vous pouvez:

1. Ouvrir `app-icon.svg` dans un éditeur graphique (Figma, Illustrator, Inkscape)
2. Exporter manuellement en PNG aux tailles requises
3. Nommer les fichiers selon la convention `icon-{taille}x{taille}.png`

## Vérification PWA

Pour vérifier que les icônes PWA sont correctement configurées:

1. Ouvrez Chrome DevTools
2. Allez dans l'onglet "Application"
3. Vérifiez la section "Manifest"
4. Toutes les icônes doivent apparaître sans erreur
