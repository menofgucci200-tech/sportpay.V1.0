<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Federation;

class FederationController extends Controller
{
    public function index()
    {
        $federations = Federation::with('sport')->withCount(['clubs', 'users'])->paginate(10);
        $sports = \App\Models\Sport::orderBy('name')->get();
        return view('admin.federations.index', compact('federations', 'sports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_id' => 'required|exists:sports,id',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $federation = Federation::create([
            'name' => $validated['name'],
            'sport_id' => $validated['sport_id'],
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
        ]);

        $user = \App\Models\User::create([
            'name' => 'Admin ' . $federation->name,
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'federation_id' => $federation->id,
            'sport_id' => $federation->sport_id,
        ]);

        $user->assignRole('federation');

        return back()->with('success', 'Fédération et compte créés avec succès.');
    }

    public function update(Request $request, Federation $federation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sport_id' => 'required|exists:sports,id',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
        ]);

        $federation->update($validated);
        return back()->with('success', 'Fédération mise à jour avec succès.');
    }

    public function destroy(Federation $federation)
    {
        $federation->delete();
        return back()->with('success', 'Fédération supprimée avec succès.');
    }
}
