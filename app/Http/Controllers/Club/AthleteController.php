<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AthleteController extends Controller
{
    public function index()
    {
        $club = auth()->user()->club;
        $athletes = User::role('athlete')
            ->where('club_id', $club->id)
            ->with(['sport'])
            ->latest()
            ->paginate(15);

        return view('club.athletes.index', compact('athletes'));
    }

    public function store(Request $request)
    {
        $club = auth()->user()->club;

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|lowercase|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:30',
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'] ?? null,
            'sport_id'      => $club->sport_id,
            'federation_id' => $club->federation_id,
            'club_id'       => $club->id,
            'password'      => Hash::make($validated['password']),
        ]);

        $user->assignRole('athlete');

        return back()->with('success', 'Athlète inscrit au club avec succès.');
    }

    public function update(Request $request, User $athlete)
    {
        $club = auth()->user()->club;

        if ($athlete->club_id !== $club->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|lowercase|email|max:255|unique:users,email,'.$athlete->id,
            'phone'    => 'nullable|string|max:30',
            'password' => ['nullable', Rules\Password::defaults()],
        ]);

        $athlete->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $athlete->update(['password' => Hash::make($validated['password'])]);
        }

        return back()->with('success', 'Profil de l\'athlète mis à jour.');
    }

    public function destroy(User $athlete)
    {
        $club = auth()->user()->club;

        if ($athlete->club_id !== $club->id) {
            abort(403);
        }

        $athlete->delete();
        return back()->with('success', 'Athlète retiré du club.');
    }
}
