<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Eliminar datos previos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        Permission::truncate();
        Role::truncate();
        \DB::table('role_has_permissions')->truncate();

        // Crear permisos
        $permissions = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'ver presupuestos',
            'crear presupuestos',
            'editar presupuestos',
            'eliminar presupuestos',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles
        $padre = Role::create(['name' => 'padre']);
        $hijo = Role::create(['name' => 'hijo']);
        $invitado = Role::create(['name' => 'invitado']);

        // Asignar permisos a cada rol
        $padre->givePermissionTo(Permission::all());

        $hijo->givePermissionTo([
            'ver productos',
            'ver presupuestos',
        ]);

        // Invitado sin permisos por ahora
    }
}