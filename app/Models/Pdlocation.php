<?php

namespace App\Models;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Traits\HasRoles;

class Pdlocation extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'map',
        'lon',
        'lat',
        'user_id',
        'category_id',
        'description',
        'pdserver_id',        
    ];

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
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the Category associated with the PD-Location.
     *
     * @return BelongsTo
     */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Pdserver::class);
    }
}
