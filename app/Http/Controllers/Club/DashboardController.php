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
            'athletes_count'     => $club ? $club->users()->role('athlete')->count() : 0,
            'revenue'            => '0 FCFA',
            'publications_count' => $club ? $club->publications()->count() : 0,
            'active_pub_count'   => $club ? $club->publications()->where('is_active', true)->count() : 0,
        ];

        $publications = $club
            ? $club->publications()->latest()->paginate(5)
            : collect();

        return view('club.dashboard', compact('stats', 'club', 'publications'));
    }
}
