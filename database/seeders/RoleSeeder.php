<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $clientPermissions = ['view_own_bookings', 'create_booking', 'cancel_own_booking', 'respond_to_booking', 'review_booking'];
        $photographerPermissions = ['view_own_inbox', 'respond_to_booking', 'create_package', 'manage_calendar', 'manage_coverage', 'view_own_earnings', 'deliver_booking'];
        $studioPermissions = ['view_studio_inbox', 'assign_photographer', 'manage_team', 'view_studio_earnings'];
        $hotelPermissions = ['view_hotel_referrals', 'request_payout'];
        $adminPermissions = ['manage_users', 'manage_partners', 'manage_packages', 'manage_bookings', 'manage_escrow', 'manage_disputes', 'view_reports', 'manage_settings', 'approve_partner'];
        $superadminPermissions = Permission::pluck('name')->toArray();

        foreach (['client', 'photographer', 'studio', 'hotel', 'admin', 'superadmin'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        Role::where('name', 'client')->first()->syncPermissions($clientPermissions);
        Role::where('name', 'photographer')->first()->syncPermissions($photographerPermissions);
        Role::where('name', 'studio')->first()->syncPermissions(array_merge($studioPermissions, $photographerPermissions));
        Role::where('name', 'hotel')->first()->syncPermissions($hotelPermissions);
        Role::where('name', 'admin')->first()->syncPermissions($adminPermissions);
        Role::where('name', 'superadmin')->first()->syncPermissions($superadminPermissions);
    }
}
