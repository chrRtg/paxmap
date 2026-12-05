<?php

namespace App\Policies;

use App\Models\Pdgalleryvoting;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PdgalleryvotingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view_any_pdgalleryvoting');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('view_pdgalleryvoting');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create_pdgalleryvoting');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('update_pdgalleryvoting');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('delete_pdgalleryvoting');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete_any_pdgalleryvoting');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('restore_pdgalleryvoting');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore_any_pdgalleryvoting');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('replicate_pdgalleryvoting');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder_pdgalleryvoting');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pdgalleryvoting $pdgalleryvoting): bool
    {
        return $user->checkPermissionTo('force_delete_pdgalleryvoting');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force_delete_any_pdgalleryvoting');
    }
}
