<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\PdlocationResource;
use App\Models\Categorie;
use App\Models\Categorytype;
use App\Models\Map;
use App\Models\Pdgallerycategory;
use App\Models\Pdgalleryimage;
use App\Models\Pdgalleryvoting;
use App\Models\Pdlocation;
use App\Models\Pdserver;
use App\Models\User;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\CreateRole;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\EditRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * The permission names are stored in the production database. A package update
 * must neither rename them nor drop them when a role is saved.
 */
class PermissionNamesTest extends TestCase
{
    use RefreshDatabase;

    /** Roles and their permissions as used in production. */
    private const ROLES = [
        'admin' => 'view_any_role view_role view_any_user view_user view_map view_any_map view_any_pdserver view_pdserver view_any_pdlocation view_pdlocation view_any_categorytype view_categorytype create_pdgalleryimage view_any_pdgalleryimage view_pdgalleryimage update_pdgalleryimage view_any_pdgallerycategory view_pdgallerycategory view_pdgalleryvoting view_any_pdgalleryvoting',
        'Category Editor' => 'view_any_categorytype view_categorytype delete_categorytype create_categorytype update_categorytype',
        'guest' => 'update_pdgalleryvoting create_pdgalleryvoting view_any_pdgalleryvoting view_pdgalleryvoting update_pdgalleryimage create_pdgalleryimage view_any_pdgalleryimage view_pdgalleryimage view_any_pdgallerycategory view_map view_pdgallerycategory view_categorytype view_any_categorytype view_pdlocation create_pdlocation update_pdlocation delete_pdlocation view_any_map',
        'Maps and Servers' => 'delete_any_map restore_map restore_any_map reorder_map create_pdserver update_pdserver delete_pdserver delete_any_pdserver replicate_pdserver restore_pdserver restore_any_pdserver reorder_pdserver force_delete_map force_delete_any_map force_delete_pdserver force_delete_any_pdserver delete_map update_map create_map view_map view_any_map view_any_pdserver view_pdserver replicate_map',
        'PDlocation Delete' => 'view_pdlocation view_any_pdlocation delete_pdlocation delete_any_pdlocation',
        'PDlocation Edit' => 'update_pdlocation view_any_pdlocation view_pdlocation',
        'PdlocationAdmin' => 'view_pdlocation view_any_pdlocation create_pdlocation update_pdlocation delete_pdlocation delete_any_pdlocation force_delete_any_pdlocation',
    ];

    private const PAGES = [
        '/admin/categorytypes' => 'view_any_categorytype',
        '/admin/maps' => 'view_any_map',
        '/admin/pdlocations' => 'view_any_pdlocation',
        '/admin/pdservers' => 'view_any_pdserver',
        '/admin/pdgallerycategories' => 'view_any_pdgallerycategory',
        '/admin/pdgalleryimages' => 'view_any_pdgalleryimage',
        '/admin/pdgalleryvotings' => 'view_any_pdgalleryvoting',
        '/admin/users' => 'view_any_user',
        '/admin/shield/roles' => 'view_any_role',
    ];

    private function productionRole(string $name): Role
    {
        $role = Role::findOrCreate($name, 'web');

        foreach (explode(' ', self::ROLES[$name]) as $permission) {
            $role->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $role;
    }

    public static function roles(): array
    {
        return array_map(fn ($role) => [$role], array_combine(array_keys(self::ROLES), array_keys(self::ROLES)));
    }

    #[DataProvider('roles')]
    public function test_a_production_role_opens_exactly_its_pages(string $name): void
    {
        $this->withoutVite();
        $user = $this->userWithRole('panel_user');
        $user->assignRole($this->productionRole($name));

        foreach (self::PAGES as $path => $permission) {
            $expected = str_contains(' ' . self::ROLES[$name] . ' ', " {$permission} ") ? 200 : 403;

            $this->assertSame($expected, $this->actingAs($user)->get($path)->getStatusCode(), $path);
        }
    }

    public static function policies(): array
    {
        $models = [
            'categorie' => Categorie::class,
            'categorytype' => Categorytype::class,
            'map' => Map::class,
            'pdgallerycategory' => Pdgallerycategory::class,
            'pdgalleryimage' => Pdgalleryimage::class,
            'pdgalleryvoting' => Pdgalleryvoting::class,
            'pdlocation' => Pdlocation::class,
            'pdserver' => Pdserver::class,
            'role' => Role::class,
            'user' => User::class,
        ];

        return array_map(fn ($suffix, $model) => [$suffix, $model], array_keys($models), $models);
    }

    #[DataProvider('policies')]
    public function test_policies_check_the_stored_permission_names(string $suffix, string $model): void
    {
        // MapPolicy is the only policy that spells "delete_any" and "restore_any" with underscores.
        $any = $suffix === 'map' ? '_any' : '-any';
        $abilities = [
            'viewAny' => 'view_any', 'view' => 'view', 'create' => 'create', 'update' => 'update',
            'delete' => 'delete', 'deleteAny' => "delete{$any}", 'restore' => 'restore',
            'restoreAny' => "restore{$any}", 'replicate' => 'replicate', 'reorder' => 'reorder',
            'forceDelete' => 'force-delete', 'forceDeleteAny' => 'force-delete-any',
        ];

        foreach ($abilities as $ability => $prefix) {
            $allowed = $this->userWithPermissions("{$prefix}_{$suffix}");
            $denied = User::factory()->create();
            $arguments = in_array($ability, ['viewAny', 'create', 'deleteAny', 'restoreAny', 'reorder', 'forceDeleteAny'])
                ? $model
                : new $model();

            $this->assertTrue($allowed->can($ability, $arguments), "{$ability} {$suffix}");
            $this->assertFalse($denied->can($ability, $arguments), "{$ability} {$suffix}");
        }
    }

    public static function editableRoles(): array
    {
        return self::roles();
    }

    #[DataProvider('editableRoles')]
    public function test_saving_a_role_keeps_its_permissions(string $name): void
    {
        $role = $this->productionRole($name);
        $this->actingAs($this->userWithRole('super_admin'));

        Livewire::test(EditRole::class, ['record' => $role->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(
            explode(' ', self::ROLES[$name]),
            $role->fresh()->permissions()->pluck('name')->all()
        );
    }

    public function test_a_new_role_gets_permissions_in_the_stored_format(): void
    {
        $this->actingAs($this->userWithRole('super_admin'));

        Livewire::test(CreateRole::class)
            ->fillForm([
                'name' => 'Location Keeper',
                'guard_name' => 'web',
                PdlocationResource::class => ['view_pdlocation', 'view_any_pdlocation'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(
            ['view_pdlocation', 'view_any_pdlocation'],
            Role::findByName('Location Keeper', 'web')->permissions()->pluck('name')->all()
        );
    }
}
