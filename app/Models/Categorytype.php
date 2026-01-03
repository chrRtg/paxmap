<?php

namespace App\Models;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

class Categorytype extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'name',
        'description',
        'machine_name',
        'is_flat',
        'mapspecific',
        'order',
        'name_de',
        'name_fr',
        'name_es',
        'name_pl',
    ];

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_flat' => 'boolean',
    ];

    public function categorie(): HasMany
    {
        return $this->hasMany(Categorie::class);
    }
}
