<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class ProductionAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('deployment.admin_email');
        $password = config('deployment.admin_password');
        $name = config('deployment.admin_name', 'Admin');

        if (empty($email) || empty($password)) {
            Log::info('ProductionAdminSeeder skipped: ADMIN_EMAIL or ADMIN_PASSWORD not configured.');
            return;
        }

        // Ensure super_admin role exists
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole('super_admin')) {
            $user->assignRole('super_admin');
        }

        Log::info('ProductionAdminSeeder: Admin account ensured.');
    }
}
