<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectByRole
{
    public function handle($request, Closure $next)
{
    if (Auth::check()) {
        $user = Auth::user();
        dd($user->role); // Ajoutez ceci pour voir la valeur du rôle
        switch ($user->role) {
            case 'admin':
                return redirect()->route('liste-admin');
            case 'etudiant':
                return redirect()->route('front.liste-cours');
            case 'formateur':
                return redirect()->route('front.indexe');
            default:
                return redirect()->route('home');
        }
    }
    return $next($request);
}
}
