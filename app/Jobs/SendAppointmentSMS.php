<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Services\TwilioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job pour envoyer un SMS de rendez-vous
 */
class SendAppointmentSMS implements ShouldQueue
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
        public string $type = 'confirmation'
    ) {}

    /**
     * Exécuter le job
     */
    public function handle(TwilioService $twilioService): void
    {
        $user = $this->appointment->user;
        $availability = $this->appointment->availability;

        $date = $availability->date->format('d/m/Y');
        $time = substr($this->appointment->start_time, 0, 5) . ' - ' .
                substr($this->appointment->end_time, 0, 5);

        if (!$user->phone) {
            Log::warning('Impossible d\'envoyer le SMS: numéro de téléphone manquant', [
                'appointment_id' => $this->appointment->id,
                'user_id' => $user->id,
            ]);
            return;
        }

        try {
            $success = match($this->type) {
                'confirmation' => $twilioService->sendAppointmentConfirmation(
                    $user->phone,
                    $user->name,
                    $date,
                    $time
                ),
                'reminder' => $twilioService->sendAppointmentReminder(
                    $user->phone,
                    $user->name,
                    $date,
                    $time
                ),
                'cancellation' => $twilioService->sendAppointmentCancellation(
                    $user->phone,
                    $user->name
                ),
                default => false,
            };

            if ($success) {
                Log::info('SMS de rendez-vous envoyé', [
                    'appointment_id' => $this->appointment->id,
                    'type' => $this->type,
                    'to' => $user->phone,
                ]);
            } else {
                throw new \Exception('L\'envoi du SMS a échoué');
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS', [
                'appointment_id' => $this->appointment->id,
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
        Log::error('Échec définitif de l\'envoi de SMS', [
            'appointment_id' => $this->appointment->id,
            'type' => $this->type,
            'error' => $exception->getMessage(),
        ]);
    }
}
