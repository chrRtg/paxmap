<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/**
 * Brings the stored permissions in line with the policies: "delete_any_map"
 * instead of "delete-any_map", and no leftovers of the removed "api" guard.
 */
return new class extends Migration
{
    private const SUBJECTS = [
        'categorie', 'categorytype', 'map', 'pdgallerycategory', 'pdgalleryimage',
        'pdgalleryvoting', 'pdlocation', 'pdserver', 'permission', 'role', 'user',
    ];

    private const ABILITIES = [
        'view_any', 'view', 'create', 'update', 'delete', 'delete_any', 'restore',
        'restore_any', 'replicate', 'reorder', 'force_delete', 'force_delete_any',
    ];

    public function up(): void
    {
        DB::transaction(function () {
            $this->renameHyphenated();
            $this->deleteUnusedApiPermissions();
            $this->createMissing();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Grants held under a hyphenated name move to the underscore name.
     */
    private function renameHyphenated(): void
    {
        $permissions = DB::table('permissions')->where('name', 'regexp', '^(delete-any|restore-any|force-delete-any|force-delete)_')->get();

        foreach ($permissions as $old) {
            [$ability, $subject] = explode('_', $old->name, 2);
            $newId = $this->permissionId(str_replace('-', '_', $ability) . '_' . $subject, $old->guard_name);

            foreach (['role_has_permissions', 'model_has_permissions'] as $pivot) {
                $grants = DB::table($pivot)->where('permission_id', $old->id)->get()
                    ->map(fn ($grant) => array_replace((array) $grant, ['permission_id' => $newId]));

                DB::table($pivot)->insertOrIgnore($grants->all());
                DB::table($pivot)->where('permission_id', $old->id)->delete();
            }

            DB::table('permissions')->where('id', $old->id)->delete();
        }
    }

    private function deleteUnusedApiPermissions(): void
    {
        DB::table('permissions')
            ->where('guard_name', 'api')
            ->whereNotIn('id', DB::table('role_has_permissions')->select('permission_id'))
            ->whereNotIn('id', DB::table('model_has_permissions')->select('permission_id'))
            ->delete();
    }

    /**
     * Creates the permissions without granting them to anyone.
     */
    private function createMissing(): void
    {
        foreach (self::SUBJECTS as $subject) {
            foreach (self::ABILITIES as $ability) {
                $this->permissionId("{$ability}_{$subject}", 'web');
            }
        }
    }

    private function permissionId(string $name, string $guard): int
    {
        $attributes = ['name' => $name, 'guard_name' => $guard];

        return DB::table('permissions')->where($attributes)->value('id')
            ?? DB::table('permissions')->insertGetId($attributes + ['created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        // The removed entries had no effect, there is nothing to restore.
    }
};
