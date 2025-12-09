<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAvailabilityRequest;
use App\Models\Availability;
use App\Services\AvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur pour gérer les disponibilités du barbier
 */
class AvailabilityController extends Controller
{
    protected AvailabilityService $availabilityService;

    public function __construct(AvailabilityService $availabilityService)
    {
        $this->availabilityService = $availabilityService;
    }

    /**
     * Afficher la liste des disponibilités
     */
    public function index(Request $request): View
    {
        $query = Availability::where('user_id', auth()->user()->id)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc');

        // Filtrer par statut (futures/passées)
        if ($request->has('filter')) {
            if ($request->filter === 'future') {
                $query->future();
            } elseif ($request->filter === 'past') {
                $query->past();
            }
        } else {
            // Par défaut, afficher les futures disponibilités
            $query->future();
        }

        $availabilities = $query->with('confirmedAppointments')->paginate(15);

        // Ajouter le nombre de créneaux pour chaque disponibilité
        $availabilities->getCollection()->transform(function ($availability) {
            $availability->slots_count = $this->availabilityService->getAvailableSlotsCount($availability);
            return $availability;
        });

        return view('admin.availabilities.index', compact('availabilities'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create(): View
    {
        return view('admin.availabilities.create');
    }

    /**
     * Enregistrer une nouvelle disponibilité
     */
    public function store(StoreAvailabilityRequest $request): RedirectResponse
    {
        $availability = Availability::create([
            'user_id' => auth()->user()->id,
            'date' => $request->date,
            'start_time' => $request->start_time . ':00',
            'end_time' => $request->end_time . ':00',
        ]);

        $slotsCount = $this->availabilityService->getAvailableSlotsCount($availability);

        return redirect()->route('barber.availabilities.index')
            ->with('success', "Disponibilité créée avec succès! {$slotsCount} créneaux de 45 minutes générés.");
    }

    /**
     * Afficher une disponibilité
     */
    public function show(Availability $availability): View
    {
        // Vérifier que la disponibilité appartient au barbier connecté
        if ($availability->user_id !== auth()->user()->id) {
            abort(403, 'Accès refusé.');
        }

        $availability->load('appointments.user');

        // Générer les créneaux avec les informations de réservation
        $slots = $this->availabilityService->generateTimeSlots($availability);

        // Enrichir les créneaux avec les informations de rendez-vous
        $enrichedSlots = $slots->map(function ($slot) use ($availability) {
            $appointment = $availability->appointments()
                ->where('start_time', $slot['start_time_full'])
                ->where('end_time', $slot['end_time_full'])
                ->with('user')
                ->first();

            return (object) [
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'start_time_full' => $slot['start_time_full'],
                'end_time_full' => $slot['end_time_full'],
                'formatted' => $slot['formatted'],
                'is_available' => $slot['available'],
                'is_booked' => !$slot['available'],
                'appointment' => $appointment,
            ];
        });

        return view('admin.availabilities.show', [
            'availability' => $availability,
            'slots' => $enrichedSlots
        ]);
    }

    /**
     * Supprimer une disponibilité
     */
    public function destroy(Availability $availability): RedirectResponse
    {
        // Vérifier que la disponibilité appartient au barbier connecté
        if ($availability->user_id !== auth()->user()->id) {
            abort(403, 'Accès refusé.');
        }

        // Vérifier s'il y a des rendez-vous confirmés
        if ($availability->confirmedAppointments()->exists()) {
            return redirect()->route('barber.availabilities.index')
                ->with('error', 'Impossible de supprimer une disponibilité avec des rendez-vous confirmés.');
        }

        $availability->delete();

        return redirect()->route('barber.availabilities.index')
            ->with('success', 'Disponibilité supprimée avec succès.');
    }
}
