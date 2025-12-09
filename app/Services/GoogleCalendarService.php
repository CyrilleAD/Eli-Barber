<?php

namespace App\Services;

use App\Models\Appointment;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Service pour synchroniser les rendez-vous avec Google Calendar
 */
class GoogleCalendarService
{
    protected ?Client $client = null;
    protected ?Calendar $service = null;

    public function __construct()
    {
        $credentialsPath = config('services.google.credentials_path');

        if ($credentialsPath && file_exists($credentialsPath)) {
            try {
                $this->client = new Client();
                $this->client->setAuthConfig($credentialsPath);
                $this->client->addScope(Calendar::CALENDAR);
                $this->client->setAccessType('offline');

                $this->service = new Calendar($this->client);
            } catch (Exception $e) {
                Log::error('Erreur initialisation Google Calendar', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Créer un événement dans Google Calendar
     *
     * @param Appointment $appointment
     * @return string|null ID de l'événement créé
     */
    public function createEvent(Appointment $appointment): ?string
    {
        if (!$this->service) {
            Log::warning('Google Calendar non configuré. Événement non créé.');
            return null;
        }

        try {
            $availability = $appointment->availability;
            $client = $appointment->user;

            $startDateTime = $availability->date->format('Y-m-d') . 'T' . $appointment->start_time;
            $endDateTime = $availability->date->format('Y-m-d') . 'T' . $appointment->end_time;

            $event = new Event([
                'summary' => 'Rendez-vous - ' . $client->name,
                'description' => $appointment->notes ?? 'Coupe de cheveux',
                'start' => [
                    'dateTime' => $startDateTime,
                    'timeZone' => config('app.timezone', 'Europe/Paris'),
                ],
                'end' => [
                    'dateTime' => $endDateTime,
                    'timeZone' => config('app.timezone', 'Europe/Paris'),
                ],
                'attendees' => [
                    ['email' => $client->email],
                ],
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60],
                        ['method' => 'popup', 'minutes' => 60],
                    ],
                ],
            ]);

            $calendarId = config('services.google.calendar_id', 'primary');
            $createdEvent = $this->service->events->insert($calendarId, $event);

            Log::info('Événement Google Calendar créé', [
                'event_id' => $createdEvent->getId(),
                'appointment_id' => $appointment->id,
            ]);

            return $createdEvent->getId();
        } catch (Exception $e) {
            Log::error('Erreur création événement Google Calendar', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Supprimer un événement de Google Calendar
     *
     * @param string $eventId
     * @return bool
     */
    public function deleteEvent(string $eventId): bool
    {
        if (!$this->service) {
            return false;
        }

        try {
            $calendarId = config('services.google.calendar_id', 'primary');
            $this->service->events->delete($calendarId, $eventId);

            Log::info('Événement Google Calendar supprimé', [
                'event_id' => $eventId,
            ]);

            return true;
        } catch (Exception $e) {
            Log::error('Erreur suppression événement Google Calendar', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Mettre à jour un événement dans Google Calendar
     *
     * @param string $eventId
     * @param Appointment $appointment
     * @return bool
     */
    public function updateEvent(string $eventId, Appointment $appointment): bool
    {
        if (!$this->service) {
            return false;
        }

        try {
            $calendarId = config('services.google.calendar_id', 'primary');
            $event = $this->service->events->get($calendarId, $eventId);

            $availability = $appointment->availability;
            $startDateTime = $availability->date->format('Y-m-d') . 'T' . $appointment->start_time;
            $endDateTime = $availability->date->format('Y-m-d') . 'T' . $appointment->end_time;

            $event->setStart(new \Google\Service\Calendar\EventDateTime([
                'dateTime' => $startDateTime,
                'timeZone' => config('app.timezone', 'Europe/Paris'),
            ]));

            $event->setEnd(new \Google\Service\Calendar\EventDateTime([
                'dateTime' => $endDateTime,
                'timeZone' => config('app.timezone', 'Europe/Paris'),
            ]));

            $this->service->events->update($calendarId, $eventId, $event);

            Log::info('Événement Google Calendar mis à jour', [
                'event_id' => $eventId,
            ]);

            return true;
        } catch (Exception $e) {
            Log::error('Erreur mise à jour événement Google Calendar', [
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
