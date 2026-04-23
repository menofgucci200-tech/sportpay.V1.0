<?php

namespace App\Http\Controllers\Federation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Club;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AthleteController extends Controller
{
    public function index()
    {
        $federation = auth()->user()->federation;
        $athletes = User::role('athlete')
            ->where('federation_id', $federation->id)
            ->with(['club', 'sport'])
            ->latest()
            ->paginate(15);

        $clubs = Club::where('federation_id', $federation->id)->orderBy('name')->get();

        return view('federation.athletes.index', compact('athletes', 'clubs'));
    }

    public function store(Request $request)
    {
        $federation = auth()->user()->federation;

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|lowercase|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:30',
            'club_id'  => 'nullable|exists:clubs,id',
            'password' => ['required', Rules\Password::defaults()],
        ]);

        // Security check: if club_id is provided, it must belong to this federation
        if ($validated['club_id']) {
            $club = Club::findOrFail($validated['club_id']);
            if ($club->federation_id !== $federation->id) {
                return back()->withErrors(['club_id' => 'Ce club n\'appartient pas à votre fédération.']);
            }
        }

        $user = User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'] ?? null,
            'sport_id'      => $federation->sport_id,
            'federation_id' => $federation->id,
            'club_id'       => $validated['club_id'] ?? null,
            'password'      => Hash::make($validated['password']),
        ]);

        $user->assignRole('athlete');

        return back()->with('success', 'Athlète inscrit avec succès.');
    }

    public function update(Request $request, User $athlete)
    {
        $federation = auth()->user()->federation;

        // Security check
        if ($athlete->federation_id !== $federation->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|lowercase|email|max:255|unique:users,email,'.$athlete->id,
            'phone'    => 'nullable|string|max:30',
            'club_id'  => 'nullable|exists:clubs,id',
            'password' => ['nullable', Rules\Password::defaults()],
        ]);

        // Security check for club
        if ($validated['club_id']) {
            $club = Club::findOrFail($validated['club_id']);
            if ($club->federation_id !== $federation->id) {
                return back()->withErrors(['club_id' => 'Ce club n\'appartient pas à votre fédération.']);
            }
        }

        $athlete->update([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'] ?? null,
            'club_id' => $validated['club_id'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $athlete->update(['password' => Hash::make($validated['password'])]);
        }

        return back()->with('success', 'Profil de l\'athlète mis à jour.');
    }

    public function destroy(User $athlete)
    {
        $federation = auth()->user()->federation;

        if ($athlete->federation_id !== $federation->id) {
            abort(403);
        }

        $athlete->delete();
        return back()->with('success', 'Athlète supprimé avec succès.');
    }
}
