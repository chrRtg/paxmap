<?php

namespace App\Policies;

use App\Models\Pdgallerycategory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PdgallerycategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view_any_pdgallerycategory');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('view_pdgallerycategory');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create_pdgallerycategory');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('update_pdgallerycategory');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('delete_pdgallerycategory');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any_pdgallerycategory');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('restore_pdgallerycategory');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any_pdgallerycategory');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('replicate_pdgallerycategory');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder_pdgallerycategory');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pdgallerycategory $pdgallerycategory): bool
    {
        return $user->checkPermissionTo('force-delete_pdgallerycategory');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any_pdgallerycategory');
    }
}
