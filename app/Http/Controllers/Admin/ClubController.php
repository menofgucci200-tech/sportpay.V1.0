<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Club;
use App\Models\Federation;
use App\Models\Sport;

class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::with(['federation', 'sport'])->withCount('users')->paginate(10);
        $federations = Federation::orderBy('name')->get();
        $sports = Sport::orderBy('name')->get();
        return view('admin.clubs.index', compact('clubs', 'federations', 'sports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'sport_id'        => 'required|exists:sports,id',
            'federation_id'   => 'nullable|exists:federations,id',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|string|min:6',
        ]);

        $club = Club::create([
            'name'            => $validated['name'],
            'sport_id'        => $validated['sport_id'],
            'federation_id'   => $validated['federation_id'] ?? null,
            'primary_color'   => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
        ]);

        $user = \App\Models\User::create([
            'name'          => 'Admin ' . $club->name,
            'email'         => $validated['email'],
            'password'      => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'club_id'       => $club->id,
            'sport_id'      => $club->sport_id,
            'federation_id' => $club->federation_id,
        ]);

        $user->assignRole('club');

        return back()->with('success', 'Club et compte créés avec succès.');
    }

    public function update(Request $request, Club $club)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'sport_id'        => 'required|exists:sports,id',
            'federation_id'   => 'nullable|exists:federations,id',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
        ]);

        $club->update($validated);
        return back()->with('success', 'Club mis à jour avec succès.');
    }

    public function destroy(Club $club)
    {
        $club->delete();
        return back()->with('success', 'Club supprimé avec succès.');
    }
}
