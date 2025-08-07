<?php

namespace App\Policies;

use App\Models\StorageBox;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StorageBoxPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao','nhap_lieu']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StorageBox $storageBox): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao','nhap_lieu']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao','nhap_lieu']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StorageBox $storageBox): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StorageBox $storageBox): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao']);
    }
}
