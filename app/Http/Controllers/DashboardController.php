<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load(['sport', 'club', 'federation']);
        
        // Fetch publications targeted to this athlete (from their club or federation)
        $publications = Publication::active()
            ->forAthlete($user)
            ->with('publisher')
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'publications'));
    }
}
