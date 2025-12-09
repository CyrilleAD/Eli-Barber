<?php

namespace App\Services;

use Twilio\Rest\Client;
use Exception;
use Illuminate\Support\Facades\Log;

/**
 * Service pour gérer l'envoi de SMS via Twilio
 */
class TwilioService
{
    protected Client $client;
    protected string $from;

    public function __construct()
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $this->from = config('services.twilio.from');

        if ($sid && $token) {
            $this->client = new Client($sid, $token);
        }
    }

    /**
     * Envoyer un SMS
     *
     * @param string $to Numéro de téléphone du destinataire
     * @param string $message Message à envoyer
     * @return bool
     */
    public function sendSMS(string $to, string $message): bool
    {
        if (!isset($this->client)) {
            Log::warning('Twilio non configuré. SMS non envoyé.', [
                'to' => $to,
                'message' => $message,
            ]);
            return false;
        }

        try {
            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message,
            ]);

            Log::info('SMS envoyé avec succès', ['to' => $to]);
            return true;
        } catch (Exception $e) {
            Log::error('Erreur lors de l\'envoi du SMS', [
                'to' => $to,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Envoyer une confirmation de rendez-vous par SMS
     *
     * @param string $to
     * @param string $clientName
     * @param string $date
     * @param string $time
     * @return bool
     */
    public function sendAppointmentConfirmation(
        string $to,
        string $clientName,
        string $date,
        string $time
    ): bool {
        $message = "Bonjour {$clientName}!\n\n"
            . "Votre rendez-vous est confirmé:\n"
            . "Date: {$date}\n"
            . "Heure: {$time}\n\n"
            . "À bientôt chez le Barbier!";

        return $this->sendSMS($to, $message);
    }

    /**
     * Envoyer un rappel de rendez-vous par SMS
     *
     * @param string $to
     * @param string $clientName
     * @param string $date
     * @param string $time
     * @return bool
     */
    public function sendAppointmentReminder(
        string $to,
        string $clientName,
        string $date,
        string $time
    ): bool {
        $message = "Rappel!\n\n"
            . "Bonjour {$clientName}, votre rendez-vous est prévu:\n"
            . "Date: {$date}\n"
            . "Heure: {$time}\n\n"
            . "Nous vous attendons!";

        return $this->sendSMS($to, $message);
    }

    /**
     * Envoyer une notification d'annulation par SMS
     *
     * @param string $to
     * @param string $clientName
     * @return bool
     */
    public function sendAppointmentCancellation(
        string $to,
        string $clientName
    ): bool {
        $message = "Bonjour {$clientName},\n\n"
            . "Votre rendez-vous a été annulé.\n"
            . "Contactez-nous pour reprendre rendez-vous.\n\n"
            . "Le Barbier";

        return $this->sendSMS($to, $message);
    }
}
