<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * Job pour envoyer un email de rendez-vous
 */
class SendAppointmentEmail implements ShouldQueue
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
    public function handle(): void
    {
        $user = $this->appointment->user;
        $availability = $this->appointment->availability;

        $date = $availability->date->format('d/m/Y');
        $time = substr($this->appointment->start_time, 0, 5) . ' - ' .
                substr($this->appointment->end_time, 0, 5);

        try {
            $subject = match($this->type) {
                'confirmation' => 'Confirmation de votre rendez-vous',
                'reminder' => 'Rappel de votre rendez-vous',
                'cancellation' => 'Annulation de votre rendez-vous',
                default => 'Notification de rendez-vous',
            };

            $data = [
                'clientName' => $user->name,
                'date' => $date,
                'time' => $time,
                'notes' => $this->appointment->notes,
                'type' => $this->type,
            ];

            Mail::send('emails.appointment', $data, function ($message) use ($user, $subject) {
                $message->to($user->email, $user->name)
                    ->subject($subject);
            });

            Log::info('Email de rendez-vous envoyé', [
                'appointment_id' => $this->appointment->id,
                'type' => $this->type,
                'to' => $user->email,
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de l\'email', [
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
        Log::error('Échec définitif de l\'envoi d\'email', [
            'appointment_id' => $this->appointment->id,
            'type' => $this->type,
            'error' => $exception->getMessage(),
        ]);
    }
}
