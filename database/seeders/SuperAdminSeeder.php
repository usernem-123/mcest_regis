<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or retrieve the Super Admin role
        $role = Role::firstOrCreate([
            'role_name' => 'Super Admin',
        ], [
            'description' => 'Full system access',
        ]);

        // 2. Create or retrieve the admin account
        $user = User::firstOrCreate([
            'email' => 'admin@mcest.local',
        ], [
            'name' => 'System Administrator',
            'password' => 'ChangeMe123!',
            'email_verified_at' => now(),
        ]);

        // 3. Attach role to user
        $user->roles()->syncWithoutDetaching([$role->role_id]);

        // 4. Attach all permissions to role
        $role->permissions()->sync(
            Permission::pluck('permission_id')->toArray()
        );
    }
}