<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $club = auth()->user()->club;
        
        $stats = [
            'athletes_count' => $club ? $club->users()->role('athlete')->count() : 0,
            'revenue' => '0 FCFA', // Placeholder
        ];

        return view('club.dashboard', compact('stats', 'club'));
    }
}
