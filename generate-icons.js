/**
 * Générateur d'icônes PWA
 *
 * Ce script génère toutes les tailles d'icônes nécessaires pour la PWA
 *
 * Installation des dépendances:
 * npm install sharp
 *
 * Utilisation:
 * node generate-icons.js
 */

const fs = require('fs');
const path = require('path');

// Vérifier si sharp est installé
let sharp;
try {
    sharp = require('sharp');
} catch (error) {
    console.error('❌ Sharp n\'est pas installé.');
    console.log('📦 Installez-le avec: npm install sharp');
    console.log('\n⚠️  En attendant, utilisez l\'icône SVG ou créez les PNG manuellement.');
    process.exit(1);
}

const inputSvg = path.join(__dirname, 'public', 'images', 'icons', 'app-icon.svg');
const outputDir = path.join(__dirname, 'public', 'images', 'icons');

// Tailles d'icônes PWA nécessaires
const sizes = [72, 96, 128, 144, 152, 192, 384, 512];

// Créer le dossier de sortie s'il n'existe pas
if (!fs.existsSync(outputDir)) {
    fs.mkdirSync(outputDir, { recursive: true });
}

console.log('🎨 Génération des icônes PWA...\n');

// Générer chaque taille
const promises = sizes.map(async (size) => {
    const outputFile = path.join(outputDir, `icon-${size}x${size}.png`);

    try {
        await sharp(inputSvg)
            .resize(size, size, {
                fit: 'contain',
                background: { r: 15, g: 23, b: 42, alpha: 1 } // #0F172A
            })
            .png({ quality: 100 })
            .toFile(outputFile);

        console.log(`✅ Généré: icon-${size}x${size}.png`);
    } catch (error) {
        console.error(`❌ Erreur pour ${size}x${size}:`, error.message);
    }
});

// Attendre que toutes les icônes soient générées
Promise.all(promises)
    .then(() => {
        console.log('\n🎉 Toutes les icônes ont été générées avec succès!');
        console.log(`📁 Emplacement: ${outputDir}`);

        // Générer aussi les icônes pour les shortcuts
        return generateShortcutIcons();
    })
    .then(() => {
        console.log('\n✨ Génération terminée!');
    })
    .catch(error => {
        console.error('\n❌ Erreur lors de la génération:', error);
    });

/**
 * Générer les icônes pour les shortcuts
 */
async function generateShortcutIcons() {
    console.log('\n🔖 Génération des icônes de raccourcis...\n');

    // Icône pour "Nouvelle réservation" (avec un "+")
    const bookingSvg = `
        <svg width="96" height="96" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="96" height="96" rx="24" fill="#0F172A"/>
            <circle cx="48" cy="48" r="32" fill="#F59E0B"/>
            <path d="M 48 32 L 48 64 M 32 48 L 64 48" stroke="white" stroke-width="6" stroke-linecap="round"/>
        </svg>
    `;

    const bookingIconPath = path.join(outputDir, 'shortcut-booking.png');
    await sharp(Buffer.from(bookingSvg))
        .resize(96, 96)
        .png()
        .toFile(bookingIconPath);

    console.log('✅ Généré: shortcut-booking.png');

    // Icône pour "Mes réservations" (avec une liste)
    const myBookingsSvg = `
        <svg width="96" height="96" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="96" height="96" rx="24" fill="#0F172A"/>
            <circle cx="48" cy="48" r="32" fill="#10B981"/>
            <path d="M 32 36 L 64 36 M 32 48 L 64 48 M 32 60 L 64 60" stroke="white" stroke-width="4" stroke-linecap="round"/>
            <circle cx="36" cy="36" r="2" fill="white"/>
            <circle cx="36" cy="48" r="2" fill="white"/>
            <circle cx="36" cy="60" r="2" fill="white"/>
        </svg>
    `;

    const myBookingsIconPath = path.join(outputDir, 'shortcut-my-bookings.png');
    await sharp(Buffer.from(myBookingsSvg))
        .resize(96, 96)
        .png()
        .toFile(myBookingsIconPath);

    console.log('✅ Généré: shortcut-my-bookings.png');

    // Badge icon (72x72) pour les notifications
    const badgeSvg = `
        <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="72" height="72" rx="18" fill="#F59E0B"/>
            <path d="M 36 20 L 36 52 M 20 36 L 52 36" stroke="white" stroke-width="4" stroke-linecap="round"/>
        </svg>
    `;

    const badgeIconPath = path.join(outputDir, 'badge-72x72.png');
    await sharp(Buffer.from(badgeSvg))
        .resize(72, 72)
        .png()
        .toFile(badgeIconPath);

    console.log('✅ Généré: badge-72x72.png');
}
