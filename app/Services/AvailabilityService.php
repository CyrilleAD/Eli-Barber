<?php

namespace App\Services;

use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Service pour gérer les créneaux horaires et disponibilités
 */
class AvailabilityService
{
    /**
     * Durée d'un créneau en minutes
     */
    const SLOT_DURATION = 45;

    /**
     * Générer les créneaux de 45 minutes (format simple)
     *
     * @param string $startTime
     * @param string $endTime
     * @return Collection
     */
    public function generateSlots(string $startTime, string $endTime): Collection
    {
        $slots = collect();
        $start = Carbon::createFromFormat('H:i:s', $startTime);
        $end = Carbon::createFromFormat('H:i:s', $endTime);

        $current = $start->copy();

        while ($current->copy()->addMinutes(self::SLOT_DURATION)->lte($end)) {
            $slotEnd = $current->copy()->addMinutes(self::SLOT_DURATION);

            $slots->push([
                'start' => $current->format('H:i:s'),
                'end' => $slotEnd->format('H:i:s'),
                'formatted' => $current->format('H:i') . ' - ' . $slotEnd->format('H:i'),
            ]);

            $current->addMinutes(self::SLOT_DURATION);
        }

        return $slots;
    }

    /**
     * Générer les créneaux de 45 minutes pour une disponibilité
     *
     * @param Availability $availability
     * @return Collection
     */
    public function generateTimeSlots(Availability $availability): Collection
    {
        $slots = collect();
        $startTime = Carbon::createFromFormat('H:i:s', $availability->start_time);
        $endTime = Carbon::createFromFormat('H:i:s', $availability->end_time);

        $current = $startTime->copy();

        while ($current->copy()->addMinutes(self::SLOT_DURATION)->lte($endTime)) {
            $slotEnd = $current->copy()->addMinutes(self::SLOT_DURATION);

            $isAvailable = $availability->isTimeSlotAvailable(
                $current->format('H:i:s'),
                $slotEnd->format('H:i:s')
            );

            $slots->push([
                'start_time' => $current->format('H:i'),
                'end_time' => $slotEnd->format('H:i'),
                'start_time_full' => $current->format('H:i:s'),
                'end_time_full' => $slotEnd->format('H:i:s'),
                'available' => $isAvailable,
                'formatted' => $current->format('H:i') . ' - ' . $slotEnd->format('H:i'),
            ]);

            $current->addMinutes(self::SLOT_DURATION);
        }

        return $slots;
    }

    /**
     * Obtenir tous les créneaux disponibles pour une date donnée
     *
     * @param string $date Format Y-m-d
     * @return Collection
     */
    public function getAvailableSlotsForDate(string $date): Collection
    {
        $availabilities = Availability::where('date', $date)
            ->with('confirmedAppointments')
            ->get();

        $allSlots = collect();

        foreach ($availabilities as $availability) {
            $slots = $this->generateTimeSlots($availability);

            foreach ($slots as $slot) {
                if ($slot['available']) {
                    $allSlots->push([
                        'availability_id' => $availability->id,
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'],
                        'start_time_full' => $slot['start_time_full'],
                        'end_time_full' => $slot['end_time_full'],
                        'formatted' => $slot['formatted'],
                    ]);
                }
            }
        }

        return $allSlots->sortBy('start_time')->values();
    }

    /**
     * Obtenir les dates disponibles pour les N prochains jours
     *
     * @param int $days Nombre de jours à vérifier
     * @return Collection
     */
    public function getAvailableDates(int $days = 30): Collection
    {
        $dates = collect();
        $today = Carbon::today();

        for ($i = 0; $i < $days; $i++) {
            $date = $today->copy()->addDays($i);

            $hasAvailability = Availability::where('date', $date->format('Y-m-d'))
                ->exists();

            if ($hasAvailability) {
                $slots = $this->getAvailableSlotsForDate($date->format('Y-m-d'));

                if ($slots->isNotEmpty()) {
                    $dates->push([
                        'date' => $date->format('Y-m-d'),
                        'formatted' => $date->translatedFormat('l j F Y'),
                        'short' => $date->format('d/m/Y'),
                        'available_slots_count' => $slots->count(),
                    ]);
                }
            }
        }

        return $dates;
    }

    /**
     * Vérifier si un créneau est toujours disponible
     *
     * @param int $availabilityId
     * @param string $startTime
     * @param string $endTime
     * @return bool
     */
    public function isSlotStillAvailable(
        int $availabilityId,
        string $startTime,
        string $endTime
    ): bool {
        $availability = Availability::find($availabilityId);

        if (!$availability) {
            return false;
        }

        return $availability->isTimeSlotAvailable($startTime, $endTime);
    }

    /**
     * Valider un créneau horaire
     *
     * @param string $startTime
     * @param string $endTime
     * @return bool
     */
    public function validateTimeSlot(string $startTime, string $endTime): bool
    {
        $start = Carbon::createFromFormat('H:i:s', $startTime);
        $end = Carbon::createFromFormat('H:i:s', $endTime);

        $durationInMinutes = $start->diffInMinutes($end);

        return $durationInMinutes === self::SLOT_DURATION;
    }

    /**
     * Obtenir le nombre total de créneaux pour une disponibilité
     *
     * @param Availability $availability
     * @return int
     */
    public function getAvailableSlotsCount(Availability $availability): int
    {
        return $this->generateTimeSlots($availability)->count();
    }

    /**
     * Obtenir le nombre de créneaux disponibles (non réservés)
     *
     * @param Availability $availability
     * @return int
     */
    public function getFreeSlotsCount(Availability $availability): int
    {
        return $this->generateTimeSlots($availability)
            ->where('available', true)
            ->count();
    }
}
