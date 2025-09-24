<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        Role::create(['name' => 'Admin/Registrar']);
        Role::create(['name' => 'Cashier']);
        Role::create(['name' => 'Student']);

        // Create Super Admin User
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password'), // Use a secure password
        ]);

        // Assign the Super Admin role to the user
        $superAdmin->assignRole($superAdminRole);
    }
}