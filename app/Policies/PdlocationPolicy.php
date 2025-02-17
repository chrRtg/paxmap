<?php

namespace App\Policies;

use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PdlocationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_pdlocation');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pdlocation $pdlocation): bool
    {
        return $user->can('view_pdlocation');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_pdlocation');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pdlocation $pdlocation): bool
    {
        return $user->can('update_pdlocation');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pdlocation $pdlocation): bool
    {
        return $user->can('delete_pdlocation');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pdlocation $pdlocation): bool
    {
        return $user->can('restore_pdlocation');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pdlocation $pdlocation): bool
    {
        return $user->can('force_delete_pdlocation');
    }
}
