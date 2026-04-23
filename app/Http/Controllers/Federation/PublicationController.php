<?php

namespace App\Http\Controllers\Federation;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PublicationController extends Controller
{
    /** List all publications for the authenticated federation */
    public function index()
    {
        $federation = auth()->user()->federation;

        abort_unless($federation, 403, 'Aucune fédération associée à ce compte.');

        $publications = $federation->publications()
            ->latest()
            ->paginate(15);

        return view('federation.publications.index', compact('federation', 'publications'));
    }

    /** Store a new publication */
    public function store(Request $request): RedirectResponse
    {
        $federation = auth()->user()->federation;
        abort_unless($federation, 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'type'        => 'required|in:payment,event,announcement',
            'amount'      => 'nullable|numeric|min:0|required_if:type,payment',
            'currency'    => 'nullable|string|max:10',
            'due_date'    => 'nullable|date|after_or_equal:today',
            'is_active'   => 'boolean',
        ]);

        $federation->publications()->create([
            ...$validated,
            'currency'  => $validated['currency'] ?? 'XOF',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('app.pub_created'));
    }

    /** Update a publication */
    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $federation = auth()->user()->federation;
        abort_unless($federation && $publication->publisher_id === $federation->id
            && $publication->publisher_type === \App\Models\Federation::class, 403);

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
        $federation = auth()->user()->federation;
        abort_unless($federation && $publication->publisher_id === $federation->id
            && $publication->publisher_type === \App\Models\Federation::class, 403);

        $publication->delete();

        return back()->with('success', __('app.pub_deleted'));
    }
}
