<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des rôles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $federationRole = Role::firstOrCreate(['name' => 'federation']);
        $clubRole = Role::firstOrCreate(['name' => 'club']);
        $athleteRole = Role::firstOrCreate(['name' => 'athlete']);

        // Assigner le rôle admin au premier utilisateur pour le test
        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasRole('admin')) {
            $firstUser->assignRole($adminRole);
            $this->command->info('Le rôle Admin a été assigné au premier utilisateur : ' . $firstUser->email);
        }
    }
}
