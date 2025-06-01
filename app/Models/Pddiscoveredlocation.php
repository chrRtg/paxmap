<?php

namespace App\Models;

use App\Models\User;
use App\Models\Pdlocation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pddiscoveredlocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'location_id',
        'clan_id'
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
    public function Pdlocation(): BelongsTo
    {
        return $this->belongsTo(Pdlocation::class);
    }

}
