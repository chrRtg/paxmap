<?php

namespace App\Models;

use App\Models\Categorytype;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Traits\HasRoles;

class Categorie extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'weight',
        'enabled',
        'public',
        'type',
        'name_de',
        'name_fr',
        'name_es',
        'name_pl',
        'categorytype_id',
        'file',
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
        'enabled' => 'boolean',
        'public' => 'boolean',
    ];

    public function categoryType(): BelongsTo
    {
        // Explicit foreign key since column is `categorytype_id` (not `category_type_id`)
        return $this->belongsTo(Categorytype::class, 'categorytype_id');
    }

}
