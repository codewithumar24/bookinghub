<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'bookings.view', 'bookings.manage',
            'services.manage', 'staff.manage',
            'billing.manage', 'chat.access',
            'reviews.manage', 'settings.manage',
            'analytics.view', 'platform.manage',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $superAdmin = Role::findOrCreate('super_admin', 'web');
        $superAdmin->givePermissionTo(Permission::all());

        $businessOwner = Role::findOrCreate('business_owner', 'web');
        $businessOwner->givePermissionTo([
            'bookings.view', 'bookings.manage', 'services.manage', 'staff.manage',
            'billing.manage', 'chat.access', 'reviews.manage', 'settings.manage', 'analytics.view',
        ]);

        $staff = Role::findOrCreate('staff', 'web');
        $staff->givePermissionTo(['bookings.view', 'bookings.manage', 'chat.access']);

        $customer = Role::findOrCreate('customer', 'web');
        $customer->givePermissionTo(['bookings.view', 'chat.access']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
