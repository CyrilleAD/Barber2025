<?php

namespace App\DTOs;

use App\Enums\TimeSlotPeriod;
use App\Formatters\DateFormatter;
use App\Models\Availability;

/**
 * DTO pour représenter un créneau horaire
 */
class TimeSlotDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly TimeSlotPeriod $period
    ) {
    }

    /**
     * Crée un DTO depuis un modèle Availability
     */
    public static function fromAvailability(Availability $availability): self
    {
        return new self(
            id: $availability->id,
            startTime: DateFormatter::formatTime($availability->start_time),
            endTime: DateFormatter::formatTime($availability->end_time),
            period: TimeSlotPeriod::fromTime($availability->start_time)
        );
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'period' => $this->period->value,
        ];
    }
}
