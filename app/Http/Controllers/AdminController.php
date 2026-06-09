<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Oferta;
use App\Models\Postulacion;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsuarios    = User::count();
        $totalCandidatos  = User::whereHas('role', fn($q) => $q->where('nombre', 'candidato'))->count();
        $totalEmpresas    = User::whereHas('role', fn($q) => $q->where('nombre', 'empresa'))->count();
        $totalOfertas     = Oferta::count();
        $ofertasActivas   = Oferta::where('estado', 'activa')->count();
        $totalPostulaciones = Postulacion::count();
        $ultimosUsuarios  = User::with('role')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsuarios', 'totalCandidatos', 'totalEmpresas',
            'totalOfertas', 'ofertasActivas', 'totalPostulaciones', 'ultimosUsuarios'
        ));
    }
}
