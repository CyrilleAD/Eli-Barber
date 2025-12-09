<?php

namespace App\Http\Controllers;

use App\Http\Requests\Client\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\NotificationService;
use App\Jobs\SyncGoogleCalendar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Contrôleur pour gérer les rendez-vous (partie publique)
 */
class AppointmentController extends Controller
{
    protected AvailabilityService $availabilityService;
    protected NotificationService $notificationService;

    public function __construct(
        AvailabilityService $availabilityService,
        NotificationService $notificationService
    ) {
        $this->availabilityService = $availabilityService;
        $this->notificationService = $notificationService;
    }

    /**
     * Afficher la liste des disponibilités
     */
    public function index(Request $request): View
    {
        // Obtenir toutes les disponibilités futures avec leurs créneaux disponibles
        $availabilities = Availability::where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->with('appointments')
            ->get()
            ->map(function ($availability) {
                // Générer les créneaux de 45 minutes pour chaque disponibilité
                $availability->availableSlots = $this->availabilityService->generateSlots(
                    $availability->start_time,
                    $availability->end_time
                )->filter(function ($slot) use ($availability) {
                    // Vérifier si le créneau est disponible
                    return $availability->isTimeSlotAvailable($slot['start'], $slot['end']);
                });

                $availability->available_slots_count = $availability->availableSlots->count();

                return $availability;
            })
            ->filter(function ($availability) {
                // Ne garder que les disponibilités qui ont au moins un créneau disponible
                return $availability->available_slots_count > 0;
            });

        return view('appointments.index', compact('availabilities'));
    }

    /**
     * Afficher le formulaire de réservation
     */
    public function create(Request $request): View|RedirectResponse
    {
        $availabilityId = $request->get('availability_id');
        $startTime = $request->get('start_time');
        $endTime = $request->get('end_time');

        if (!$availabilityId || !$startTime || !$endTime) {
            abort(404, 'Informations manquantes pour créer un rendez-vous.');
        }

        $availability = Availability::with('user')->findOrFail($availabilityId);

        // Vérifier que le créneau est toujours disponible
        if (!$availability->isTimeSlotAvailable($startTime, $endTime)) {
            return redirect()->route('appointments.index')
                ->with('error', 'Ce créneau n\'est plus disponible. Veuillez en choisir un autre.');
        }

        return view('appointments.create', compact('availability', 'startTime', 'endTime'));
    }

    /**
     * Enregistrer un nouveau rendez-vous
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Vérifier que le créneau est toujours disponible
            $availability = Availability::findOrFail($request->availability_id);

            if (!$availability->isTimeSlotAvailable($request->start_time, $request->end_time)) {
                return redirect()->route('appointments.index')
                    ->with('error', 'Ce créneau n\'est plus disponible. Veuillez en choisir un autre.');
            }

            // Créer ou récupérer l'utilisateur
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'password' => Hash::make(uniqid()),
                    'role' => 'client',
                ]);
            } else {
                // Mettre à jour les informations si nécessaire
                $user->update([
                    'name' => $request->name,
                    'phone' => $request->phone ?? $user->phone,
                ]);
            }

            // Créer le rendez-vous
            $appointment = Appointment::create([
                'user_id' => $user->id,
                'availability_id' => $request->availability_id,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'notes' => $request->notes,
                'status' => 'confirmé',
            ]);

            // Envoyer les notifications
            $this->notificationService->sendAppointmentConfirmation($appointment);

            // Synchroniser avec Google Calendar
            SyncGoogleCalendar::dispatch($appointment, 'create')->onQueue('calendar');

            DB::commit();

            return redirect()->route('appointments.confirmation', $appointment->id)
                ->with('success', 'Votre rendez-vous a été confirmé avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('appointments.index')
                ->with('error', 'Une erreur est survenue lors de la création du rendez-vous. Veuillez réessayer.');
        }
    }

    /**
     * Afficher la page de confirmation
     */
    public function confirmation(Appointment $appointment): View
    {
        $appointment->load(['availability', 'user']);

        return view('appointments.confirmation', compact('appointment'));
    }
}
