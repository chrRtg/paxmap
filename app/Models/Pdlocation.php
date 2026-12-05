<?php

namespace App\Models;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Map;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;

class Pdlocation extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'lon',
        'lat',
        'user_id',
        'categorie_id',
        'description',
        'pdserver_id',
        'map_id',
    ];

    /**
     * Gallery images and "discovered" entries of a location are removed with it.
     */
    protected static function booted(): void
    {
        static::deleting(function (Pdlocation $location) {
            $location->pdgalleryimages()->get()->each->delete();

            Pddiscoveredlocation::where('location_id', $location->id)->delete();
        });
    }

    public function delete()
    {
        return DB::transaction(fn () => parent::delete());
    }

    /**
     * Get the User associated with the PD-Location.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Category associated with the PD-Location.
     *
     * @return BelongsTo
     */
    public function Categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Get the Server associated with the PD-Location.
     *
     * @return BelongsTo
     */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Pdserver::class);
    }


    /**
     * Get the Map associated with the PD-Location.
     *
     * @return BelongsTo
     */
    public function Map(): BelongsTo
    {
        return $this->belongsTo(Map::class);
    }

    /**
     * Get the pdgallery images for the Pdlocation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pdgalleryimages()
    {
        return $this->hasMany(Pdgalleryimage::class);
    }
}
