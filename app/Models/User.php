<?php

namespace App\Models;

use BezhanSalleh\FilamentShield\Support\Utils;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasFactory, HasRoles, Notifiable, HasApiTokens;

    /**
     * Roles and permissions are shared by the backend and the map, whichever guard
     * a request was authenticated with.
     */
    protected string $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'discord_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
    ];

    /**
     * The backend is open to administrators and to users who were given the panel
     * role explicitly. Shield's HasPanelShield trait is not used, because it hands
     * that role to every user created during a web request.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole([Utils::getSuperAdminName(), Utils::getPanelUserRoleName()]);
    }

    /**
     * Get the pdgallery images for the User.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pdgalleryimages()
    {
        return $this->hasMany(Pdgalleryimage::class);
    }

    /**
     * Get the gallery votings for the User.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pdgalleryvotings()
    {
        return $this->hasMany(Pdgalleryvoting::class);
    }
}
