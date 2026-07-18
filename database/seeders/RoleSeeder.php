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
        // 1. Buat atau dapatkan Role Kasir
        $roleKasir = Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);

        // Permissions untuk Kasir
        $permissionsKasir = [
            'ViewAny:Order',
            'View:Order',
            'Create:Order',
            'Update:Order',
            
            'ViewAny:Menu',
            'View:Menu',
            
            'ViewAny:Category',
            'View:Category',
            
            'ViewAny:PaketMenu',
            'View:PaketMenu',
            
            'View:PointOfSale', // Halaman POS
        ];

        // Sinkronisasi permission ke Kasir
        foreach ($permissionsKasir as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission) {
                $roleKasir->givePermissionTo($permission);
            }
        }

        // 2. Buat atau dapatkan Role Dapur
        $roleDapur = Role::firstOrCreate(['name' => 'dapur', 'guard_name' => 'web']);

        // Permissions untuk Dapur
        $permissionsDapur = [
            'ViewAny:Order',
            'View:Order',
            'Update:Order', // Untuk update status makanan jadi
            
            'ViewAny:Menu',
            'View:Menu',
            
            'View:KitchenDisplaySystem', // Halaman KDS Dapur
        ];

        // Sinkronisasi permission ke Dapur
        foreach ($permissionsDapur as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission) {
                $roleDapur->givePermissionTo($permission);
            }
        }
    }
}
