<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pour vérifier que l'utilisateur est un barbier
 */
class IsBarber
{
    /**
     * Gérer une requête entrante
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('barber.login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        if (!auth()->user()->isBarber()) {
            abort(403, 'Accès refusé. Vous devez être un barbier pour accéder à cette page.');
        }

        return $next($request);
    }
}
