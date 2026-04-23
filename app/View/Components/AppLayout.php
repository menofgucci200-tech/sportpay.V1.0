<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $user = auth()->user();
        
        if ($user) {
            if ($user->hasRole('admin')) {
                return view('layouts.admin');
            }
            if ($user->hasAnyRole(['federation', 'club'])) {
                return view('layouts.organization');
            }
        }

        return view('layouts.app');
    }
}
