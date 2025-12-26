<?php

namespace App\Enums;

/**
 * Enum pour les périodes de la journée
 */
enum TimeSlotPeriod: string
{
    case MORNING = 'morning';
    case AFTERNOON = 'afternoon';

    /**
     * Récupère le label français
     */
    public function label(): string
    {
        return match($this) {
            self::MORNING => 'Matin',
            self::AFTERNOON => 'Après-midi',
        };
    }

    /**
     * Détermine la période selon l'heure
     */
    public static function fromTime(string $time): self
    {
        $hour = (int) substr($time, 0, 2);
        return $hour < 12 ? self::MORNING : self::AFTERNOON;
    }
}
