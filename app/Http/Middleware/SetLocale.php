<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: 1) Session, 2) Authenticated user's DB preference, 3) App default (fr)
        if (session()->has('locale')) {
            App::setLocale(session('locale'));
        } elseif (Auth::check() && Auth::user()->locale) {
            $locale = Auth::user()->locale;
            session(['locale' => $locale]);
            App::setLocale($locale);
        } else {
            App::setLocale(config('app.locale', 'fr'));
        }

        return $next($request);
    }
}
