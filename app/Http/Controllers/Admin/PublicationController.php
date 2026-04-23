<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::with('publisher')
            ->latest()
            ->paginate(15);

        return view('admin.publications.index', compact('publications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:payment,event,announcement',
            'amount'      => 'nullable|numeric|min:0',
            'due_date'    => 'nullable|date',
            'is_active'   => 'boolean',
        ]);

        $admin = auth()->user();
        
        $publication = new Publication($validated);
        $publication->publisher_type = get_class($admin);
        $publication->publisher_id   = $admin->id;
        $publication->is_active      = $request->has('is_active');
        $publication->save();

        return back()->with('success', __('app.pub_created'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:payment,event,announcement',
            'amount'      => 'nullable|numeric|min:0',
            'due_date'    => 'nullable|date',
            'is_active'   => 'boolean',
        ]);

        $publication->update($validated);
        $publication->is_active = $request->has('is_active');
        $publication->save();

        return back()->with('success', __('app.pub_updated'));
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return back()->with('success', __('app.pub_deleted'));
    }
}
