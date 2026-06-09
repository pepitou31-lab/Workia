<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class EmpresaController extends Controller
{
    public function dashboard()
    {
        $user    = Auth::user()->load('empresa.ofertas.postulaciones');
        $empresa = $user->empresa;

        $totalOfertas      = $empresa?->ofertas()->count() ?? 0;
        $ofertasActivas    = $empresa?->ofertas()->where('estado', 'activa')->count() ?? 0;
        $totalPostulantes  = $empresa?->ofertas()->withCount('postulaciones')->get()->sum('postulaciones_count') ?? 0;
        $ultimasOfertas    = $empresa?->ofertas()->withCount('postulaciones')->latest()->take(5)->get() ?? collect();

        return view('empresa.dashboard', compact(
            'user', 'empresa', 'totalOfertas', 'ofertasActivas', 'totalPostulantes', 'ultimasOfertas'
        ));
    }
}
