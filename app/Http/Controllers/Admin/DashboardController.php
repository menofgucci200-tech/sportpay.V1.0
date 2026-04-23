<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Club;
use App\Models\Federation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'athletes_count' => User::role('athlete')->count(),
            'clubs_count' => Club::count(),
            'federations_count' => Federation::count(),
            'publications_count' => \App\Models\Publication::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
