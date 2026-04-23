<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sport;
use App\Models\Federation;
use App\Models\Club;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AthleteController extends Controller
{
    public function index()
    {
        $athletes = User::role('athlete')
            ->with(['sport', 'club', 'federation'])
            ->latest()
            ->paginate(15);

        $sports      = Sport::orderBy('name')->get();
        $federations = Federation::orderBy('name')->get();
        $clubs       = Club::orderBy('name')->get();

        return view('admin.athletes.index', compact('athletes', 'sports', 'federations', 'clubs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|lowercase|email|max:255|unique:users,email',
            'phone'         => 'nullable|string|max:30',
            'sport_id'      => 'required|exists:sports,id',
            'federation_id' => 'nullable|exists:federations,id',
            'club_id'       => 'nullable|exists:clubs,id',
            'password'      => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'] ?? null,
            'sport_id'      => $validated['sport_id'],
            'federation_id' => $validated['federation_id'] ?? null,
            'club_id'       => $validated['club_id'] ?? null,
            'password'      => Hash::make($validated['password']),
        ]);

        $user->assignRole('athlete');

        return back()->with('success', 'Athlète inscrit avec succès.');
    }

    public function update(Request $request, User $athlete)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|lowercase|email|max:255|unique:users,email,'.$athlete->id,
            'phone'         => 'nullable|string|max:30',
            'sport_id'      => 'required|exists:sports,id',
            'federation_id' => 'nullable|exists:federations,id',
            'club_id'       => 'nullable|exists:clubs,id',
            'password'      => ['nullable', Rules\Password::defaults()],
        ]);

        $athlete->update([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'] ?? null,
            'sport_id'      => $validated['sport_id'],
            'federation_id' => $validated['federation_id'] ?? null,
            'club_id'       => $validated['club_id'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $athlete->update(['password' => Hash::make($validated['password'])]);
        }

        return back()->with('success', 'Profil de l\'athlète mis à jour.');
    }

    public function destroy(User $athlete)
    {
        $athlete->delete();
        return back()->with('success', 'Athlète supprimé avec succès.');
    }
}
