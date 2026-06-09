<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CandidatoController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user()->load('postulaciones.oferta.empresa');
        $postulaciones = $user->postulaciones()->latest()->take(5)->get();
        $totalPostulaciones = $user->postulaciones()->count();
        $pendientes = $user->postulaciones()->where('estado', 'pendiente')->count();
        $aceptadas  = $user->postulaciones()->where('estado', 'aceptado')->count();

        return view('candidato.dashboard', compact(
            'user', 'postulaciones', 'totalPostulaciones', 'pendientes', 'aceptadas'
        ));
    }
}
