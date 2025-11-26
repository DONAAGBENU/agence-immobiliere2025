<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        $adminEmails = [
            'admin@agence.com',
        ];

        // Vérification si l'utilisateur est admin par email OU par rôle
        $user = Auth::user();
        $isAdmin = in_array(strtolower($user->email), $adminEmails) || 
                   (isset($user->role) && $user->role === 'admin');
        
        if (!$isAdmin) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return $next($request);
    }
}