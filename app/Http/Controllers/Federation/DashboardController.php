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
            'clubs_count'        => $federation ? $federation->clubs()->count() : 0,
            'athletes_count'     => $federation ? $federation->users()->role('athlete')->count() : 0,
            'revenue'            => '0 FCFA',
            'publications_count' => $federation ? $federation->publications()->count() : 0,
            'active_pub_count'   => $federation ? $federation->publications()->where('is_active', true)->count() : 0,
        ];

        $publications = $federation
            ? $federation->publications()->latest()->paginate(5)
            : collect();

        $recentClubs = $federation
            ? $federation->clubs()->withCount('users')->latest()->take(5)->get()
            : collect();

        $recentAthletes = $federation
            ? $federation->users()->role('athlete')->with('club')->latest()->take(5)->get()
            : collect();

        return view('federation.dashboard', compact('stats', 'federation', 'publications', 'recentClubs', 'recentAthletes'));
    }
}
