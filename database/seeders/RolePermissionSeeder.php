<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $staffRole = Role::where('name', 'staff')->first();

        // Get permissions
        $usersManage = Permission::where('name', 'users.manage')->first();
        $productsCreate = Permission::where('name', 'products.create')->first();
        $productsUpdate = Permission::where('name', 'products.update')->first();
        $productsDelete = Permission::where('name', 'products.delete')->first();
        $categoryCreate = Permission::where('name', 'category.create')->first();
        $categoryUpdate = Permission::where('name', 'category.update')->first();
        $categoryDelete = Permission::where('name', 'category.delete')->first();

        // Admin has all permissions
        $adminRole->permissions()->syncWithoutDetaching([
            $usersManage->id,
            $productsCreate->id,
            $productsUpdate->id,
            $productsDelete->id,
            $categoryCreate->id,
            $categoryUpdate->id,
            $categoryDelete->id,
        ]);

        // Manager has product and category permissions (no user management)
        $managerRole->permissions()->syncWithoutDetaching([
            $productsCreate->id,
            $productsUpdate->id,
            $productsDelete->id,
            $categoryCreate->id,
            $categoryUpdate->id,
            $categoryDelete->id,
        ]);

        // Staff can only create and update (no delete)
        $staffRole->permissions()->syncWithoutDetaching([
            $productsCreate->id,
            $productsUpdate->id,
            $categoryCreate->id,
            $categoryUpdate->id,
        ]);
    }
}
