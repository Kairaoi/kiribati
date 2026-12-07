<?php

namespace App\Policies;

use App\Models\National\Eregistry\ExternalPartner;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExternalPartnerPolicy
{

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if ($user->hasRole(['registry', 'system-admin'])) {
            return true;
        }
        return false;
    }


    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ExternalPartner $partner): bool
    {
        if ($user->hasRole(['registry', 'admin']) && $user->organisation_id === $partner->organisation_id) {
            return true;
        }

        if ($user->hasRole('system-admin')) {
            return true;
        }
        
        return false;
    }


    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasRole(['registry', 'system-admin']) ) {
            return true;
        }
        return false;
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ExternalPartner $partner): bool
    {

        if ($user->hasRole(['registry']) && $user->organisation_id === $partner->organisation_id) {
            return true;
        }

        if ($user->hasRole('system-admin')) {
            return true;
        }

        return false;
    }
    

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ExternalPartner $partner): bool
    {
        if ($user->hasRole(['registry']) && $user->organisation_id === $partner->organisation_id) {
            return true;
        }

        
        if ($user->hasRole('system-admin')) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    // public function restore(User $user, Division $division): bool
    // {
    //     return false;
    // }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    // public function forceDelete(User $user, Division $division): bool
    // {
    //     return false;
    // }
}
