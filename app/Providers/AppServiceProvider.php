<?php

namespace App\Providers;

use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Resources\Resource;
use Illuminate\Support\Str;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Keep the permission names stored in the database, e.g. "view_any_pdlocation",
        // "widget_UserChart". Shield 4 would otherwise build "ViewAny:Pdlocation".
        FilamentShield::buildPermissionKeyUsing(
            fn (string $entity, string $affix, string $subject): string => Str::snake($affix) . '_'
                . (is_subclass_of($entity, Resource::class) ? Str::snake($subject) : $subject)
        );
    }
}
