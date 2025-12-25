<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Spatie\Permission\Traits\HasRoles;

class Pdserver extends Model
{
    use HasFactory;

    protected $fillable = [
        'region',
        'name'
    ];

    /**
     * Get the pdgallery images for the Pdserver.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pdgalleryimages()
    {
        return $this->hasMany(Pdgalleryimage::class);
    }
}
