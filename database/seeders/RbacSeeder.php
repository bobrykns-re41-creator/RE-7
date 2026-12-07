<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
        $createPost = Permission::findOrCreate(
            'createPost',
            'web'
        );
        $updatePost = Permission::findOrCreate(
            'updatePost',
            'web'
        );
        $updateOwnPost = Permission::findOrCreate(
            'updateOwnPost',
            'web'
        );
        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([
            $createPost,
            $updateOwnPost,
        ]);

        $createVinyl = Permission::findOrCreate('createVinyl', 'web');
        $updateOwnVinyl = Permission::findOrCreate('updateOwnVinyl', 'web');
        $updateVinyl = Permission::findOrCreate('updateVinyl', 'web');
        $deleteVinyl = Permission::findOrCreate('deleteVinyl', 'web');

        $customer = Role::findOrCreate('customer', 'web');
        $customer->syncPermissions([]);

        $manager = Role::findOrCreate('manager', 'web');
        $manager->syncPermissions([
            $createVinyl,
            $updateOwnVinyl,
        ]);

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createPost,
            $updatePost,
            $updateOwnPost,
            $createVinyl,
            $updateOwnVinyl,
            $updateVinyl,
            $deleteVinyl,
        ]);
    }
}
