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
            'users_count' => User::count(),
            'clubs_count' => Club::count(),
            'federations_count' => Federation::count(),
            'payments_count' => 0, // Placeholder
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
