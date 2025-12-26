<?php

namespace App\Formatters;

use Carbon\Carbon;

/**
 * Formatter pour les dates
 * Centralise tous les formats de dates utilisés dans l'application
 */
class DateFormatter
{
    /**
     * Formate une date en français long (ex: "Lundi 25 décembre 2024")
     */
    public static function toLongFrench(Carbon|string $date): string
    {
        $carbon = is_string($date) ? Carbon::parse($date) : $date;
        return $carbon->locale('fr')->isoFormat('dddd D MMMM YYYY');
    }

    /**
     * Formate une date en français court (ex: "25 décembre 2024")
     */
    public static function toShortFrench(Carbon|string $date): string
    {
        $carbon = is_string($date) ? Carbon::parse($date) : $date;
        return $carbon->locale('fr')->isoFormat('D MMMM YYYY');
    }

    /**
     * Récupère le nom du jour en français
     */
    public static function getDayName(Carbon|string $date): string
    {
        $carbon = is_string($date) ? Carbon::parse($date) : $date;
        return $carbon->locale('fr')->isoFormat('dddd');
    }

    /**
     * Formate une heure (enlève les secondes)
     */
    public static function formatTime(string $time): string
    {
        return substr($time, 0, 5);
    }

    /**
     * Formate une plage horaire
     */
    public static function formatTimeRange(string $startTime, string $endTime): string
    {
        return self::formatTime($startTime) . ' - ' . self::formatTime($endTime);
    }
}
