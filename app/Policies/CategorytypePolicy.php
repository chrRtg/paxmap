<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Categorytype;
use App\Models\User;

class CategorytypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view_any_categorytype');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('view_categorytype');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create_categorytype');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('update_categorytype');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('delete_categorytype');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any_categorytype');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('restore_categorytype');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any_categorytype');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('replicate_categorytype');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder_categorytype');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Categorytype $categorytype): bool
    {
        return $user->checkPermissionTo('force-delete_categorytype');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any_categorytype');
    }
}
