<?php

namespace App\Services;

use App\Models\User;

class ThemeResolverService
{
    /**
     * Resolves the theme configuration for a given user based on Club > Federation > Default priority.
     *
     * @param User|null $user
     * @return array
     */
    public function resolveForUser(?User $user): array
    {
        $defaultTheme = [
            'primary_color' => '#10B981', // Emerald 500
            'secondary_color' => '#047857', // Emerald 700
            'logo_path' => null,
            'theme_mode' => 'system',
            'settings' => [],
            'sport_theme_color' => null,
        ];

        if (!$user) {
            return $defaultTheme;
        }

        $federation = $user->federation;
        $club = $user->club;
        $sport = $user->sport;

        $theme = $defaultTheme;

        // Apply Federation overrides
        if ($federation) {
            if ($federation->primary_color) $theme['primary_color'] = $federation->primary_color;
            if ($federation->secondary_color) $theme['secondary_color'] = $federation->secondary_color;
            if ($federation->logo_path) $theme['logo_path'] = $federation->logo_path;
            if ($federation->theme_mode) $theme['theme_mode'] = $federation->theme_mode;
            if ($federation->settings) $theme['settings'] = array_replace_recursive($theme['settings'], $federation->settings);
        }

        // Apply Club overrides (Highest Priority)
        if ($club) {
            if ($club->primary_color) $theme['primary_color'] = $club->primary_color;
            if ($club->secondary_color) $theme['secondary_color'] = $club->secondary_color;
            if ($club->logo_path) $theme['logo_path'] = $club->logo_path;
            if ($club->settings) $theme['settings'] = array_replace_recursive($theme['settings'], $club->settings);
        }

        // Apply Sport specific settings
        if ($sport) {
            if ($sport->theme_color) $theme['sport_theme_color'] = $sport->theme_color;
        }

        return $theme;
    }
}
