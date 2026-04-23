<?php

namespace App\Http\Controllers\Federation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $federation = auth()->user()->federation;
        
        $stats = [
            'clubs_count' => $federation ? $federation->clubs()->count() : 0,
            'athletes_count' => $federation ? $federation->users()->role('athlete')->count() : 0,
            'revenue' => '0 FCFA', // Placeholder pour l'instant
        ];

        return view('federation.dashboard', compact('stats', 'federation'));
    }
}
