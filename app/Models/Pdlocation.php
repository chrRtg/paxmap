<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Controller;
use BalajiDharma\LaravelCategory\Models\Category;
use App\Models\User;

class Pdlocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'map',
        'lon',
        'lat',
        'user_id',
        'category_id'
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
}
