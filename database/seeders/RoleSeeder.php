<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            // Report permissions
            'view_reports',
            'view_own_reports',
            'create_reports',
            'edit_reports',
            'edit_own_reports',
            'delete_reports',
            'approve_reports',
            
            // Master data permissions
            'manage_products',
            'manage_materials',
            'manage_production_lines',
            
            // User management
            'manage_users',
            'manage_roles',
            
            // Dashboard
            'view_dashboard',
            'view_analytics',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create Roles and assign permissions
        
        // Admin - Full access (developer)
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Manager - Full access
        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo(Permission::all());

        // Supervisor - Can approve reports
        $supervisor = Role::create(['name' => 'supervisor']);
        $supervisor->givePermissionTo([
            'view_reports',
            'create_reports',
            'edit_reports',
            'approve_reports',
            'view_dashboard',
            'view_analytics',
        ]);

        // Quality Control
        $qc = Role::create(['name' => 'quality_control']);
        $qc->givePermissionTo([
            'view_reports',
            'create_reports',
            'edit_reports',
            'view_dashboard',
        ]);

        // Foreman/Forelady
        $foreman = Role::create(['name' => 'foreman']);
        $foreman->givePermissionTo([
            'view_reports',
            'create_reports',
            'edit_reports',
            'view_dashboard',
        ]);

        // Ketua Regu
        $ketuaRegu = Role::create(['name' => 'ketua_regu']);
        $ketuaRegu->givePermissionTo([
            'view_own_reports',
            'create_reports',
            'edit_own_reports',
            'view_dashboard',
        ]);

        // Checker - Input from field
        $checker = Role::create(['name' => 'checker']);
        $checker->givePermissionTo([
            'view_own_reports',
            'create_reports',
            'edit_own_reports',
            'view_dashboard',
        ]);

        // Operator - View only
        $operator = Role::create(['name' => 'operator']);
        $operator->givePermissionTo([
            'view_own_reports',
            'view_dashboard',
        ]);
    }
}
