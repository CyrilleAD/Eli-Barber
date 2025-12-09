<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\GoogleCalendarService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job pour synchroniser un rendez-vous avec Google Calendar
 */
class SyncGoogleCalendar implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Nombre de tentatives
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Créer une nouvelle instance du job
     */
    public function __construct(
        public Appointment $appointment,
        public string $action = 'create'
    ) {}

    /**
     * Exécuter le job
     */
    public function handle(GoogleCalendarService $calendarService): void
    {
        try {
            $result = match($this->action) {
                'create' => $calendarService->createEvent($this->appointment),
                'delete' => $calendarService->deleteEvent($this->appointment->google_event_id ?? ''),
                'update' => $calendarService->updateEvent(
                    $this->appointment->google_event_id ?? '',
                    $this->appointment
                ),
                default => null,
            };

            if ($result !== null && $this->action === 'create') {
                // Sauvegarder l'ID de l'événement Google Calendar
                // Note: nécessite une colonne google_event_id dans la table appointments
                Log::info('Événement Google Calendar synchronisé', [
                    'appointment_id' => $this->appointment->id,
                    'action' => $this->action,
                    'event_id' => $result,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de la synchronisation avec Google Calendar', [
                'appointment_id' => $this->appointment->id,
                'action' => $this->action,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Gérer l'échec du job
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Échec définitif de la synchronisation Google Calendar', [
            'appointment_id' => $this->appointment->id,
            'action' => $this->action,
            'error' => $exception->getMessage(),
        ]);
    }
}
