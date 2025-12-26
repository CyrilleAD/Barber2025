<?php

namespace App\Helpers;

/**
 * Helper pour accéder facilement aux informations du barbier
 * Centralise l'accès à la configuration
 */
class BarberHelper
{
    /**
     * Récupère l'email du barbier
     */
    public static function email(): string
    {
        return config('barber.email');
    }

    /**
     * Récupère le téléphone du barbier
     */
    public static function phone(): string
    {
        return config('barber.phone');
    }

    /**
     * Récupère le nom du barbier
     */
    public static function name(): string
    {
        return config('barber.name');
    }

    /**
     * Récupère toutes les informations de contact du barbier
     */
    public static function contactInfo(): array
    {
        return [
            'name' => self::name(),
            'email' => self::email(),
            'phone' => self::phone(),
            'formatted_phone' => PhoneHelper::format(self::phone()),
        ];
    }

    /**
     * Récupère les informations commerciales
     */
    public static function businessInfo(): array
    {
        return config('barber.business');
    }
}
