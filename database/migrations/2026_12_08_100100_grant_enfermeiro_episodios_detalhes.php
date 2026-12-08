<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * As rotas passaram a exigir permissões reais. O Enfermeiro precisa de
     * 'episodios.detalhes' para abrir o episódio e fazer a triagem.
     */
    public function up(): void
    {
        $role = Role::where('name', 'Enfermeiro')->first();
        $perm = Permission::where('name', 'episodios.detalhes')->first();

        if ($role && $perm && !$role->hasPermissionTo($perm)) {
            $role->givePermissionTo($perm);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        $role = Role::where('name', 'Enfermeiro')->first();
        if ($role) {
            $role->revokePermissionTo('episodios.detalhes');
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
