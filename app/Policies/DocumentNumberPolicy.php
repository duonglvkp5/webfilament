<?php

namespace App\Policies;

use App\Models\DocumentNumber;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentNumberPolicy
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
    public function view(User $user, DocumentNumber $documentNumber): bool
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
    public function update(User $user, DocumentNumber $documentNumber): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DocumentNumber $documentNumber): bool
    {
        return $user->hasAnyPermission(['he_thong','khai_bao']);
    }
}
