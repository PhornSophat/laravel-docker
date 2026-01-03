<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User permissions
            ['name' => 'users.manage'],
            
            // Product permissions
            ['name' => 'products.create'],
            ['name' => 'products.update'],
            ['name' => 'products.delete'],
            
            // Category permissions
            ['name' => 'category.create'],
            ['name' => 'category.update'],
            ['name' => 'category.delete'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }
    }
}
