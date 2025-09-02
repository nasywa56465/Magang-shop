<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create permissions
        Permission::create(['name' => 'view products']);
        Permission::create(['name' => 'edit products']);
        Permission::create(['name' => 'delete products']);
        Permission::create(['name' => 'view users']);
        Permission::create(['name' => 'edit users']);
        Permission::create(['name' => 'delete users']);
        Permission::create(['name' => 'publish products']);
        Permission::create(['name' => 'unpublish products']);
        Permission::create(['name' => 'edit product categories']);
        Permission::create(['name' => 'delete product categories']);
         Permission::create(['name' => 'view product categories']);

        // create roles and assign existing permissions
        $role1 = Role::create(['name' => 'seller']);
        $role1->givePermissionTo('edit products');
        $role1->givePermissionTo('delete products');
        $role1->givePermissionTo('view product categories');

        $role2 = Role::create(['name' => 'customer']);
        $role2->givePermissionTo('view products');
        $role2->givePermissionTo('view product categories');


        $role3 = Role::create(['name' => 'Super-Admin']);
        // gets all permissions via Gate::before rule; see AuthServiceProvider

        // create demo users
        $user = \App\Models\User::factory()->create([
            'name' => 'Seller User',
            'email' => 'seller@example.com',
        ]);
        $user->assignRole($role1);

        $user = \App\Models\User::factory()->create([
            'name' => 'Example Customer User',
            'email' => 'customer@example.com',
        ]);
        $user->assignRole($role2);

        $user = \App\Models\User::factory()->create([
            'name' => 'Example Super-Admin User',
            'email' => 'superadmin@example.com',
        ]);
        $user->assignRole($role3);
    }
}