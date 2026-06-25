<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $existingPermissions = \Spatie\Permission\Models\Permission::pluck('name')->toArray();

        $permissions = [
            'view_own_bookings',
            'create_booking',
            'cancel_own_booking',
            'respond_to_booking',
            'review_booking',
            'view_own_inbox',
            'create_package',
            'manage_calendar',
            'manage_coverage',
            'view_own_earnings',
            'deliver_booking',
            'view_studio_inbox',
            'assign_photographer',
            'manage_team',
            'view_studio_earnings',
            'view_hotel_referrals',
            'request_payout',
            'manage_users',
            'manage_partners',
            'manage_packages',
            'manage_bookings',
            'manage_escrow',
            'manage_disputes',
            'view_reports',
            'manage_settings',
            'approve_partner',
        ];

        foreach ($permissions as $permission) {
            if (!in_array($permission, $existingPermissions)) {
                \Spatie\Permission\Models\Permission::create(['name' => $permission, 'guard_name' => 'web']);
            }
        }
    }
}
