<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * Contrôleur pour le dashboard du barbier
 */
class DashboardController extends Controller
{
    /**
     * Afficher le dashboard
     */
    public function index(): View
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Rendez-vous du jour
        $todayAppointments = Appointment::whereHas('availability', function ($query) use ($today) {
            $query->where('date', $today->format('Y-m-d'));
        })
        ->where('status', 'confirmé')
        ->with(['user', 'availability'])
        ->orderBy('start_time')
        ->get();

        // Statistiques
        $stats = [
            'today' => Appointment::whereHas('availability', function ($query) use ($today) {
                $query->where('date', $today->format('Y-m-d'));
            })
            ->where('status', 'confirmé')
            ->count(),

            'week' => Appointment::whereHas('availability', function ($query) use ($startOfWeek, $endOfWeek) {
                $query->whereBetween('date', [
                    $startOfWeek->format('Y-m-d'),
                    $endOfWeek->format('Y-m-d')
                ]);
            })
            ->where('status', 'confirmé')
            ->count(),

            'month' => Appointment::whereHas('availability', function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('date', [
                    $startOfMonth->format('Y-m-d'),
                    $endOfMonth->format('Y-m-d')
                ]);
            })
            ->where('status', 'confirmé')
            ->count(),

            'cancelled' => Appointment::whereHas('availability', function ($query) use ($startOfMonth, $endOfMonth) {
                $query->whereBetween('date', [
                    $startOfMonth->format('Y-m-d'),
                    $endOfMonth->format('Y-m-d')
                ]);
            })
            ->where('status', 'annulé')
            ->count(),
        ];

        // Prochains rendez-vous (7 jours)
        $upcomingAppointments = Appointment::whereHas('availability', function ($query) {
            $query->where('date', '>=', now()->format('Y-m-d'))
                  ->where('date', '<=', now()->addDays(7)->format('Y-m-d'));
        })
        ->where('status', 'confirmé')
        ->with(['user', 'availability'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

        // Disponibilités à venir
        $upcomingAvailabilities = Availability::where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'todayAppointments',
            'stats',
            'upcomingAppointments',
            'upcomingAvailabilities'
        ));
    }
}
