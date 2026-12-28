<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['permission_name' => 'manage_staff', 'description' => 'Manage staff accounts'],
            ['permission_name' => 'manage_backups', 'description' => 'Manage system backups'],
            ['permission_name' => 'view_logs', 'description' => 'View system logs'],
            ['permission_name' => 'view_system_status', 'description' => 'View system status'],
            ['permission_name' => 'manage_system_status', 'description' => 'Update system status'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['permission_name' => $permission['permission_name']],
                ['description' => $permission['description']]
            );
        }
    }
}