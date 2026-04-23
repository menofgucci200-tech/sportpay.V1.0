<?php

namespace App\Http\Controllers\Club;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PublicationController extends Controller
{
    /** List all publications for the authenticated club */
    public function index()
    {
        $club = auth()->user()->club;

        abort_unless($club, 403, 'Aucun club associé à ce compte.');

        $publications = $club->publications()
            ->latest()
            ->paginate(15);

        return view('club.publications.index', compact('club', 'publications'));
    }

    /** Store a new publication */
    public function store(Request $request): RedirectResponse
    {
        $club = auth()->user()->club;
        abort_unless($club, 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'type'        => 'required|in:payment,event,announcement',
            'amount'      => 'nullable|numeric|min:0|required_if:type,payment',
            'currency'    => 'nullable|string|max:10',
            'due_date'    => 'nullable|date|after_or_equal:today',
            'is_active'   => 'boolean',
        ]);

        $club->publications()->create([
            ...$validated,
            'currency'  => $validated['currency'] ?? 'XOF',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('app.pub_created'));
    }

    /** Update a publication */
    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $club = auth()->user()->club;
        abort_unless($club && $publication->publisher_id === $club->id
            && $publication->publisher_type === \App\Models\Club::class, 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'type'        => 'required|in:payment,event,announcement',
            'amount'      => 'nullable|numeric|min:0',
            'currency'    => 'nullable|string|max:10',
            'due_date'    => 'nullable|date',
            'is_active'   => 'boolean',
        ]);

        $publication->update([
            ...$validated,
            'is_active' => $request->boolean('is_active', $publication->is_active),
        ]);

        return back()->with('success', __('app.pub_updated'));
    }

    /** Delete a publication */
    public function destroy(Publication $publication): RedirectResponse
    {
        $club = auth()->user()->club;
        abort_unless($club && $publication->publisher_id === $club->id
            && $publication->publisher_type === \App\Models\Club::class, 403);

        $publication->delete();

        return back()->with('success', __('app.pub_deleted'));
    }
}
