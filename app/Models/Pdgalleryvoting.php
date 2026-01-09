<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pdgalleryvoting extends Model
{
    use HasFactory;

    protected $fillable = [
        'pdgalleryimage_id',
        'user_id',
        'vote',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'vote' => 'integer',
    ];

    /**
     * Get the Pdgalleryimage that the voting belongs to.
     *
     * @return BelongsTo
     */
    public function pdgalleryimage(): BelongsTo
    {
        return $this->belongsTo(Pdgalleryimage::class, 'pdgalleryimage_id');
    }

    /**
     * Get the User that made the voting.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
