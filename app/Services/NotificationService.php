<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Notification;
use App\Jobs\SendAppointmentEmail;
use App\Jobs\SendAppointmentSMS;
use Illuminate\Support\Facades\Log;

/**
 * Service pour gérer les notifications
 */
class NotificationService
{
    protected TwilioService $twilioService;

    public function __construct(TwilioService $twilioService)
    {
        $this->twilioService = $twilioService;
    }

    /**
     * Envoyer une notification de confirmation de rendez-vous
     *
     * @param Appointment $appointment
     * @param string $type Type de notification: 'email', 'sms', 'both'
     * @return void
     */
    public function sendAppointmentConfirmation(
        Appointment $appointment,
        string $type = 'both'
    ): void {
        $notification = Notification::create([
            'user_id' => $appointment->user_id,
            'appointment_id' => $appointment->id,
            'type' => $type,
            'status' => 'pending',
        ]);

        if (in_array($type, ['email', 'both'])) {
            SendAppointmentEmail::dispatch($appointment, 'confirmation')
                ->onQueue('notifications');
        }

        if (in_array($type, ['sms', 'both'])) {
            SendAppointmentSMS::dispatch($appointment, 'confirmation')
                ->onQueue('notifications');
        }

        Log::info('Notifications de confirmation envoyées', [
            'appointment_id' => $appointment->id,
            'type' => $type,
        ]);
    }

    /**
     * Envoyer un rappel de rendez-vous
     *
     * @param Appointment $appointment
     * @param string $type
     * @return void
     */
    public function sendAppointmentReminder(
        Appointment $appointment,
        string $type = 'both'
    ): void {
        $notification = Notification::create([
            'user_id' => $appointment->user_id,
            'appointment_id' => $appointment->id,
            'type' => $type,
            'status' => 'pending',
        ]);

        if (in_array($type, ['email', 'both'])) {
            SendAppointmentEmail::dispatch($appointment, 'reminder')
                ->onQueue('notifications');
        }

        if (in_array($type, ['sms', 'both'])) {
            SendAppointmentSMS::dispatch($appointment, 'reminder')
                ->onQueue('notifications');
        }

        Log::info('Rappels de rendez-vous envoyés', [
            'appointment_id' => $appointment->id,
            'type' => $type,
        ]);
    }

    /**
     * Envoyer une notification d'annulation
     *
     * @param Appointment $appointment
     * @param string $type
     * @return void
     */
    public function sendAppointmentCancellation(
        Appointment $appointment,
        string $type = 'both'
    ): void {
        $notification = Notification::create([
            'user_id' => $appointment->user_id,
            'appointment_id' => $appointment->id,
            'type' => $type,
            'status' => 'pending',
        ]);

        if (in_array($type, ['email', 'both'])) {
            SendAppointmentEmail::dispatch($appointment, 'cancellation')
                ->onQueue('notifications');
        }

        if (in_array($type, ['sms', 'both'])) {
            SendAppointmentSMS::dispatch($appointment, 'cancellation')
                ->onQueue('notifications');
        }

        Log::info('Notifications d\'annulation envoyées', [
            'appointment_id' => $appointment->id,
            'type' => $type,
        ]);
    }

    /**
     * Marquer une notification comme envoyée
     *
     * @param int $notificationId
     * @return void
     */
    public function markAsSent(int $notificationId): void
    {
        $notification = Notification::find($notificationId);

        if ($notification) {
            $notification->markAsSent();
        }
    }

    /**
     * Marquer une notification comme échouée
     *
     * @param int $notificationId
     * @param string $errorMessage
     * @return void
     */
    public function markAsFailed(int $notificationId, string $errorMessage = null): void
    {
        $notification = Notification::find($notificationId);

        if ($notification) {
            $notification->markAsFailed($errorMessage);
        }
    }
}
