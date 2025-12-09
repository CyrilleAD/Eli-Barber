<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\BarberLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Contrôleur pour l'authentification des barbiers
 */
class BarberAuthController extends Controller
{
    /**
     * Afficher le formulaire de connexion barbier
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isBarber()) {
            return redirect()->route('barber.dashboard');
        }

        return view('auth.barber-login');
    }

    /**
     * Authentifier le barbier
     */
    public function login(BarberLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        return redirect()->route('barber.dashboard')
            ->with('success', 'Bienvenue dans votre espace barbier!');
    }

    /**
     * Déconnecter le barbier
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }
}
