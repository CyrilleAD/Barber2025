<?php

namespace App\Helpers;

/**
 * Helper pour la gestion des numéros de téléphone
 * Utilitaire réutilisable pour le formatage des téléphones
 */
class PhoneHelper
{
    /**
     * Nettoie un numéro de téléphone et ajoute le code pays pour le Canada (+1)
     *
     * @param string $phone Numéro à nettoyer
     * @return string Numéro formaté avec code pays
     */
    public static function clean(string $phone): string
    {
        // Enlever tous les caractères sauf chiffres et +
        $cleaned = preg_replace('/[^0-9+]/', '', $phone);

        // Si le numéro commence déjà par +, le retourner tel quel
        if (str_starts_with($cleaned, '+')) {
            return $cleaned;
        }

        // Si le numéro commence par 1 et a 11 chiffres, ajouter +
        if (str_starts_with($cleaned, '1') && strlen($cleaned) === 11) {
            return '+' . $cleaned;
        }

        // Si le numéro a 10 chiffres (format Québec/Canada sans code pays), ajouter +1
        if (strlen($cleaned) === 10) {
            return '+1' . $cleaned;
        }

        // Sinon, retourner tel quel
        return $cleaned;
    }

    /**
     * Formate un numéro de téléphone pour l'affichage
     *
     * @param string $phone Numéro à formater
     * @return string Numéro formaté pour affichage (ex: +1 (514) 123-4567)
     */
    public static function format(string $phone): string
    {
        $cleaned = self::clean($phone);

        // Format canadien : +1 (XXX) XXX-XXXX
        if (str_starts_with($cleaned, '+1') && strlen($cleaned) === 12) {
            return sprintf(
                '+1 (%s) %s-%s',
                substr($cleaned, 2, 3),
                substr($cleaned, 5, 3),
                substr($cleaned, 8, 4)
            );
        }

        return $cleaned;
    }
}
