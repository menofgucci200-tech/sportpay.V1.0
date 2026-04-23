<?php

namespace App\Http\Controllers\Federation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Club;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ClubController extends Controller
{
    public function index()
    {
        $federation = auth()->user()->federation;
        $clubs = Club::where('federation_id', $federation->id)
            ->withCount('users')
            ->latest()
            ->paginate(15);

        return view('federation.clubs.index', compact('clubs'));
    }

    public function store(Request $request)
    {
        $federation = auth()->user()->federation;

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|string|min:6',
        ]);

        $club = Club::create([
            'name'            => $validated['name'],
            'sport_id'        => $federation->sport_id,
            'federation_id'   => $federation->id,
            'primary_color'   => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
        ]);

        $user = User::create([
            'name'          => 'Admin ' . $club->name,
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'club_id'       => $club->id,
            'sport_id'      => $club->sport_id,
            'federation_id' => $club->federation_id,
        ]);

        $user->assignRole('club');

        return back()->with('success', 'Le club ' . $club->name . ' a été créé avec succès.');
    }

    public function update(Request $request, Club $club)
    {
        $federation = auth()->user()->federation;

        if ($club->federation_id !== $federation->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'primary_color'   => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
        ]);

        $club->update($validated);

        return back()->with('success', 'Les informations du club ont été mises à jour.');
    }

    public function destroy(Club $club)
    {
        $federation = auth()->user()->federation;

        if ($club->federation_id !== $federation->id) {
            abort(403);
        }

        // Logic to handle club deletion (maybe check if it has athletes)
        $club->delete();

        return back()->with('success', 'Le club a été supprimé.');
    }
}
