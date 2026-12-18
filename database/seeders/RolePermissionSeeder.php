<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🔥 Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ================= PERMISSIONS (WITH TYPE GROUPING) =================
        $permissions = [

            // ================= DASHBOARD =================
            ['name' => 'view-dashboard', 'guard_name' => 'web', 'type' => 'Dashboard'],

            // ================= ORDERS =================
            ['name' => 'view-orders', 'guard_name' => 'web', 'type' => 'Orders'],
            ['name' => 'create-order', 'guard_name' => 'web', 'type' => 'Orders'],
            // ['name' => 'assign-driver', 'guard_name' => 'web', 'type' => 'Orders'],
            ['name' => 'manage-order-actions', 'guard_name' => 'web', 'type' => 'Orders'],
            ['name' => 'active-orders', 'guard_name' => 'web', 'type' => 'Orders'],
            ['name' => 'order-history', 'guard_name' => 'web', 'type' => 'Orders'],

            // ================= USERS =================
            ['name' => 'view-users', 'guard_name' => 'web', 'type' => 'Users'],
            // ['name' => 'manage-users', 'guard_name' => 'web', 'type' => 'Users'],
            ['name' => 'add-users', 'guard_name' => 'web', 'type' => 'Users'],
            ['name' => 'manage-user-actions', 'guard_name' => 'web', 'type' => 'Users'],


            // ================= FACILITIES =================
            ['name' => 'view-facilities', 'guard_name' => 'web', 'type' => 'Facilities'],
            ['name' => 'add-facilities', 'guard_name' => 'web', 'type' => 'Facilities'],
            ['name' => 'manage-facility-actions', 'guard_name' => 'web', 'type' => 'Facilities'],

            // ================= VEHICLES =================
            ['name' => 'view-vehicles', 'guard_name' => 'web', 'type' => 'Vehicles'],
            ['name' => 'add-vehicles', 'guard_name' => 'web', 'type' => 'Vehicles'],
            ['name' => 'manage-vehicle-actions', 'guard_name' => 'web', 'type' => 'Vehicles'],

            // ================= DRIVERS =================
            ['name' => 'view-drivers', 'guard_name' => 'web', 'type' => 'Drivers'],
            ['name' => 'add-drivers', 'guard_name' => 'web', 'type' => 'Drivers'],
            ['name' => 'manage-driver-actions', 'guard_name' => 'web', 'type' => 'Drivers'],

            // ================= BILLING =================
            ['name' => 'billing-access', 'guard_name' => 'web', 'type' => 'Billing'],

            // ================= REPORTS =================
            ['name' => 'view-reports', 'guard_name' => 'web', 'type' => 'Reports'],

            // ================= SUPPORT =================
            ['name' => 'view-support', 'guard_name' => 'web', 'type' => 'Support'],
            ['name' => 'raise-ticket', 'guard_name' => 'web', 'type' => 'Support'],
            ['name' => 'manage-support-actions', 'guard_name' => 'web', 'type' => 'Support'],


            // ================= COMPANY =================
            ['name' => 'view-company', 'guard_name' => 'web', 'type' => 'Company'],
            ['name' => 'create-company', 'guard_name' => 'web', 'type' => 'Company'],
            // ['name' => 'edit-company', 'guard_name' => 'web', 'type' => 'Company'],
            ['name' => 'manage-company-actions', 'guard_name' => 'web', 'type' => 'Company'],

            // ================= EARNINGS =================
            // ['name' => 'view-earnings', 'guard_name' => 'web', 'type' => 'Earnings'],

            // ================= SETTINGS =================
            ['name' => 'view-settings', 'guard_name' => 'web', 'type' => 'Price Settings'],
            ['name' => 'add-settings', 'guard_name' => 'web', 'type' => 'Price Settings'],
            ['name' => 'manage-setting-actions', 'guard_name' => 'web', 'type' => 'Price Settings'],

            // ================= ROLES =================
            ['name' => 'view-roles', 'guard_name' => 'web', 'type' => 'Roles'],
            ['name' => 'add-roles', 'guard_name' => 'web', 'type' => 'Roles'],
            ['name' => 'manage-role-actions', 'guard_name' => 'web', 'type' => 'Roles'],

            // ================= NOTIFICATIONS =================
            ['name' => 'view-notifications', 'guard_name' => 'web', 'type' => 'Notifications'],
            ['name' => 'manage-notification-actions', 'guard_name' => 'web', 'type' => 'Notifications'],

            // ================= COMPLIANCES =================
            ['name' => 'view-compliances', 'guard_name' => 'web', 'type' => 'Compliances'],

            ['name' => 'recurring-routes', 'guard_name' => 'web', 'type' => 'Routes'],
            ['name' => 'add-recurring-routes', 'guard_name' => 'web', 'type' => 'Routes'],
            ['name' => 'manage-route-actions', 'guard_name' => 'web', 'type' => 'Routes'],

            ['name' => 'driver-cod', 'guard_name' => 'web', 'type' => 'COD Management'],
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['name' => $perm['name'], 'guard_name' => $perm['guard_name']],
                ['type' => $perm['type']]
            );
        }

        // ================= ROLES =================
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        // $dispatcher = Role::firstOrCreate(['name' => 'Dispatcher']);
        // $lab = Role::firstOrCreate(['name' => 'Lab Staff']);
        // $billing = Role::firstOrCreate(['name' => 'Billing']);
        // $viewer = Role::firstOrCreate(['name' => 'Viewer']);

        // ================= ASSIGN PERMISSIONS =================

        // Admin → all permissions
        $admin->syncPermissions(Permission::all());

        // Dispatcher
        // $dispatcher->syncPermissions([
        //     'view-dashboard',
        //     'view-orders',
        //     'assign-driver',
        // ]);

        // Lab Staff
        // $lab->syncPermissions([
        //     'view-dashboard',
        //     'lab-access',
        // ]);

        // Billing
        // $billing->syncPermissions([
        //     'view-dashboard',
        //     'billing-access',
        //     'view-reports',
        // ]);

        // Viewer
        // $viewer->syncPermissions([
        //     'view-dashboard',
        // ]);

        // ================= AUTO ASSIGN ROLE TO USERS =================

        // Example: assign Admin to first user
        $adminUser = User::first();

        if ($adminUser && !$adminUser->hasRole('Admin')) {
            $adminUser->assignRole($admin);
        }
    }
}
