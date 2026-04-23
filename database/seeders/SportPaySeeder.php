<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sport;
use App\Models\Federation;
use App\Models\Club;

class SportPaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- Sports ---
        $football    = Sport::firstOrCreate(['name' => 'Football'],        ['theme_color' => '#10B981']);
        $basketball  = Sport::firstOrCreate(['name' => 'Basketball'],      ['theme_color' => '#F59E0B']);
        $tennis      = Sport::firstOrCreate(['name' => 'Tennis'],          ['theme_color' => '#3B82F6']);
        $athletics   = Sport::firstOrCreate(['name' => 'Athlétisme'],      ['theme_color' => '#8B5CF6']);
        $volleyball  = Sport::firstOrCreate(['name' => 'Volleyball'],      ['theme_color' => '#EC4899']);
        $handball    = Sport::firstOrCreate(['name' => 'Handball'],        ['theme_color' => '#EF4444']);
        $swimming    = Sport::firstOrCreate(['name' => 'Natation'],        ['theme_color' => '#06B6D4']);
        $cycling     = Sport::firstOrCreate(['name' => 'Cyclisme'],        ['theme_color' => '#F97316']);
        $boxing      = Sport::firstOrCreate(['name' => 'Boxe'],            ['theme_color' => '#DC2626']);
        $judo        = Sport::firstOrCreate(['name' => 'Judo'],            ['theme_color' => '#7C3AED']);
        $taekwondo   = Sport::firstOrCreate(['name' => 'Taekwondo'],       ['theme_color' => '#BE185D']);
        $karate      = Sport::firstOrCreate(['name' => 'Karaté'],          ['theme_color' => '#B45309']);
        $rugby       = Sport::firstOrCreate(['name' => 'Rugby'],           ['theme_color' => '#65A30D']);
        $golf        = Sport::firstOrCreate(['name' => 'Golf'],            ['theme_color' => '#16A34A']);
        $badminton   = Sport::firstOrCreate(['name' => 'Badminton'],       ['theme_color' => '#0284C7']);
        $tabletennis = Sport::firstOrCreate(['name' => 'Tennis de Table'], ['theme_color' => '#7E22CE']);

        // --- Federations (linked to sport) ---
        // updateOrCreate ensures sport_id is always set even on existing records
        $fed1 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Football'],
            ['sport_id' => $football->id, 'primary_color' => '#15803d']
        );
        $fed2 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Basketball'],
            ['sport_id' => $basketball->id, 'primary_color' => '#b45309']
        );
        $fed3 = Federation::updateOrCreate(
            ['name' => "Fédération Ivoirienne d'Athlétisme"],
            ['sport_id' => $athletics->id, 'primary_color' => '#6d28d9']
        );
        $fed4 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Handball'],
            ['sport_id' => $handball->id, 'primary_color' => '#b91c1c']
        );
        $fed5 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Tennis'],
            ['sport_id' => $tennis->id, 'primary_color' => '#1d4ed8']
        );
        $fed6 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Volleyball'],
            ['sport_id' => $volleyball->id, 'primary_color' => '#be185d']
        );
        $fed7 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Natation'],
            ['sport_id' => $swimming->id, 'primary_color' => '#0e7490']
        );
        $fed8 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Boxe'],
            ['sport_id' => $boxing->id, 'primary_color' => '#991b1b']
        );
        $fed9 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Judo'],
            ['sport_id' => $judo->id, 'primary_color' => '#5b21b6']
        );
        $fed10 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Karaté'],
            ['sport_id' => $karate->id, 'primary_color' => '#92400e']
        );
        $fed11 = Federation::updateOrCreate(
            ['name' => 'Fédération Ivoirienne de Rugby'],
            ['sport_id' => $rugby->id, 'primary_color' => '#3f6212']
        );

        // --- Clubs (linked to sport AND federation) ---
        // updateOrCreate ensures sport_id is always set even on existing records
        Club::updateOrCreate(
            ['name' => 'ASEC Mimosas'],
            ['sport_id' => $football->id, 'federation_id' => $fed1->id, 'primary_color' => '#facc15', 'secondary_color' => '#000000']
        );
        Club::updateOrCreate(
            ['name' => 'Africa Sports National'],
            ['sport_id' => $football->id, 'federation_id' => $fed1->id, 'primary_color' => '#b91c1c', 'secondary_color' => '#166534']
        );
        Club::firstOrCreate(
            ['name' => 'Stella Club d\'Adjamé'],
            ['sport_id' => $football->id, 'federation_id' => $fed1->id, 'primary_color' => '#2563eb']
        );
        Club::firstOrCreate(
            ['name' => 'SOA (Société Omnisports d\'Agboville)'],
            ['sport_id' => $football->id, 'federation_id' => $fed1->id, 'primary_color' => '#047857']
        );
        Club::firstOrCreate(
            ['name' => 'Abidjan Basket Club'],
            ['sport_id' => $basketball->id, 'federation_id' => $fed2->id, 'primary_color' => '#dc2626']
        );
        Club::firstOrCreate(
            ['name' => 'ASEC Basketball'],
            ['sport_id' => $basketball->id, 'federation_id' => $fed2->id, 'primary_color' => '#d97706']
        );
        Club::firstOrCreate(
            ['name' => 'Handball Club Abidjan'],
            ['sport_id' => $handball->id, 'federation_id' => $fed4->id, 'primary_color' => '#ef4444']
        );
        Club::firstOrCreate(
            ['name' => 'Tennis Club de Cocody'],
            ['sport_id' => $tennis->id, 'federation_id' => $fed5->id, 'primary_color' => '#3b82f6']
        );
    }
}
