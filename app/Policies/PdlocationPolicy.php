<?php

namespace App\Policies;

use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PdlocationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any pdlocations.
     *
     * @return mixed
     */
    public function adminViewAny(User $user)
    {
        return $user->can('pdlocation list');
    }

    /**
     * Determine whether the user can view a specific pdlocation.
     *
     * @return mixed
     */
    public function adminView(User $user, Pdlocation $pdlocation)
    {
        return $user->can('pdlocation list');
    }

    /**
     * Determine whether the user can create pdlocations.
     *
     * @return mixed
     */
    public function adminCreate(User $user)
    {
        return $user->can('pdlocation create');
    }

    /**
     * Determine whether the user can update a specific pdlocation.
     *
     * @return mixed
     */
    public function adminUpdate(User $user, Pdlocation $pdlocation)
    {
        return $user->can('pdlocation edit');
    }
    /**
     * Determine whether the user can update a specific pdlocation.
     *
     * @return mixed
     */
    public function adminUpdateAny(User $user)
    {
        return $user->can('pdlocation edit');
    }

    /**
     * Determine whether the user can delete a specific pdlocation.
     *
     * @return mixed
     */
    public function adminDelete(User $user, Pdlocation $pdlocation)
    {
        return $user->can('pdlocation delete');
    }
}
