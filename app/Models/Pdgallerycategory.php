<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pdgallerycategory extends Model
{
    use HasFactory;

    protected $table = 'pdgallerycategories';

    protected $fillable = [
        'slug',
        'name_en',
        'name_de',
        'name_fr',
        'name_es',
        'name_pl',
        'order',
    ];

    /**
     * Images associated with this category.
     *
     * @return BelongsToMany
     */
    public function images(): BelongsToMany
    {
        return $this->belongsToMany(
            Pdgalleryimage::class,
            'pdgallerycategory_pdgalleryimage',
            'pdgallerycategory_id',
            'pdgalleryimage_id'
        )->withTimestamps();
    }
}
