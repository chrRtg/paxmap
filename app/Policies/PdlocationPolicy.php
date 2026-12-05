<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Pdlocation;
use App\Models\User;

class PdlocationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view_any_pdlocation');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('view_pdlocation');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create_pdlocation');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('update_pdlocation');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('delete_pdlocation');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete_any_pdlocation');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('restore_pdlocation');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore_any_pdlocation');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('replicate_pdlocation');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder_pdlocation');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pdlocation $pdlocation): bool
    {
        return $user->checkPermissionTo('force_delete_pdlocation');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force_delete_any_pdlocation');
    }
}
