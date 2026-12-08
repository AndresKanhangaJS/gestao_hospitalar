<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $perm = Permission::firstOrCreate(['name' => 'auditoria.listar', 'guard_name' => 'web']);

        foreach (['Super Administrador', 'Administrador'] as $nome) {
            $role = Role::where('name', $nome)->first();
            if ($role && !$role->hasPermissionTo($perm)) {
                $role->givePermissionTo($perm);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'auditoria.listar')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
