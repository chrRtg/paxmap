<?php

namespace App\Providers;

use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Resources\Resource;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->configureRateLimits();

        // Keep the permission names stored in the database, e.g. "view_any_pdlocation",
        // "widget_UserChart". Shield 4 would otherwise build "ViewAny:Pdlocation".
        FilamentShield::buildPermissionKeyUsing(
            fn (string $entity, string $affix, string $subject): string => Str::snake($affix) . '_'
                . (is_subclass_of($entity, Resource::class) ? Str::snake($subject) : $subject)
        );
    }

    /**
     * Limits per user, or per IP address for visitors. "api" applies to the whole
     * API, the others come on top for the routes that name them.
     */
    private function configureRateLimits(): void
    {
        $client = fn (Request $request) => $request->user('sanctum')?->id ?: $request->ip();

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(120)->by($client($request)));
        RateLimiter::for('api-write', fn (Request $request) => Limit::perMinute(30)->by($client($request)));
        RateLimiter::for('discord-login', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
