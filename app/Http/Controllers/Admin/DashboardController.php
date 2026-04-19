<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'groupes'    => Groupe::count(),
            'formateurs' => Formateur::count(),
            'salles'     => Salle::count(),
            'seances'    => Seance::count(),
        ];

        $recentSeances = Seance::with(['groupe', 'formateur', 'salle'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSeances'));
    }
}
