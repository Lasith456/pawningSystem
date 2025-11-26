<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
           'role-list',
           'role-create',
           'role-edit',
           'role-delete',
           'product-list',
           'product-create',
           'product-edit',
           'product-delete',
           'customer-list',
           'customer-create',
           'customer-edit',
           'customer-delete',
           'package-list' , 
            'package-create',  
            'package-edit',
            'package-delete',
            'ticket-list',
            'ticket-create',
            'ticket-edit',
            'ticket-delete',
            'karat-list',
            'karat-create',
            'karat-edit',
            'karat-delete',
            'service-charge-list',
            'service-charge-create',
            'service-charge-edit',
            'service-charge-delete',
            'payment-create',
            'payment-view',
            'vehicle-list',
            'vehicle-create',
            'vehicle-edit',
            'vehicle-delete'

        ];

        foreach ($permissions as $permission) {
             Permission::firstOrCreate(['name' => $permission]);
        }
    }
}

//php artisan db:seed --class=PermissionTableSeeder