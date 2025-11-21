<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Création des rôles
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        // 2. Création d'un utilisateur admin
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@highfive.com',
            'password' => bcrypt('password'), 
            
        ]);
        $admin->assignRole($adminRole);
        // 3. Création d'un utilisateur standard
        $user = User::factory()->create([
            'name' => 'Alice Doe',
            'email' => 'alice@highfive.com',
            'password' => bcrypt('password'), 
        ]);
        $user->assignRole($userRole);


    }

}
