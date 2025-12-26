<?php

namespace App\DTOs;

use App\Formatters\DateFormatter;

/**
 * DTO pour représenter une date avec disponibilités
 * Objet de transfert pour passer des données entre les couches
 */
class AvailableDateDTO
{
    public function __construct(
        public readonly string $date,
        public readonly string $formattedDate,
        public readonly string $dayName,
        public readonly int $availableSlots
    ) {
    }

    /**
     * Crée un DTO depuis une date et des créneaux
     */
    public static function fromDateAndSlots(string $date, $slots): self
    {
        return new self(
            date: $date,
            formattedDate: DateFormatter::toShortFrench($date),
            dayName: DateFormatter::getDayName($date),
            availableSlots: $slots->count()
        );
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        return [
            'date' => $this->date,
            'formatted_date' => $this->formattedDate,
            'day_name' => $this->dayName,
            'available_slots' => $this->availableSlots,
        ];
    }
}
