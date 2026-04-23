<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    /**
     * Supported locales.
     */
    protected array $supported = ['fr', 'en'];

    /**
     * Switch the application locale.
     */
    public function switch(Request $request, string $locale)
    {
        if (!in_array($locale, $this->supported)) {
            abort(400, 'Unsupported locale.');
        }

        // Persist in session (works for guests too)
        session(['locale' => $locale]);

        // If the user is authenticated, also persist in DB
        if (Auth::check()) {
            Auth::user()->update(['locale' => $locale]);
        }

        return redirect()->back()->with('status', __('app.language_changed'));
    }
}
