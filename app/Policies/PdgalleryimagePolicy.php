<?php

namespace App\Policies;

use App\Models\Pdgalleryimage;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PdgalleryimagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view_any_pdgalleryimage');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('view_pdgalleryimage');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create_pdgalleryimage');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('update_pdgalleryimage');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('delete_pdgalleryimage');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any_pdgalleryimage');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('restore_pdgalleryimage');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any_pdgalleryimage');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('replicate_pdgalleryimage');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder_pdgalleryimage');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pdgalleryimage $pdgalleryimage): bool
    {
        return $user->checkPermissionTo('force-delete_pdgalleryimage');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any_pdgalleryimage');
    }
}
