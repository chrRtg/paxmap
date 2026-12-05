<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class Pdgalleryimage extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
        'path',
        'filename',
        'user_id',
        'pdserver_id',
        'pdlocation_id',
        'description',
    ];

    /**
     * Votings and the file belong to the image and are removed with it.
     * The file is only deleted once the database changes are committed.
     */
    protected static function booted(): void
    {
        static::deleting(function (Pdgalleryimage $image) {
            $image->votings()->delete();

            DB::afterCommit(fn () => Storage::disk('public')->delete($image->path));
        });
    }

    public function delete()
    {
        return DB::transaction(fn () => parent::delete());
    }

    /**
     * Get the User that owns the Pdgalleryimage.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Pdserver associated with the Pdgalleryimage.
     *
     * @return BelongsTo
     */
    public function pdserver(): BelongsTo
    {
        return $this->belongsTo(Pdserver::class);
    }

    /**
     * Get the Pdlocation associated with the Pdgalleryimage.
     *
     * @return BelongsTo
     */
    public function pdlocation(): BelongsTo
    {
        return $this->belongsTo(Pdlocation::class);
    }

    /**
     * Get the votings for the Pdgalleryimage.
     *
     * @return HasMany
     */
    public function votings(): HasMany
    {
        return $this->hasMany(Pdgalleryvoting::class, 'pdgalleryimage_id');
    }

    /**
     * Categories associated with this gallery image.
     *
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Pdgallerycategory::class,
            'pdgallerycategory_pdgalleryimage',
            'pdgalleryimage_id',
            'pdgallerycategory_id'
        )->withTimestamps();
    }
}
