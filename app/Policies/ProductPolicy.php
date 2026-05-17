<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;

    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Product $product): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): Response
    {
        return $user->is_admin == 1
            ? Response::allow()
            : Response::denyAsNotFound();
    }
    public function edit(User $user, Product $product): Response
    {
        return $user->is_admin == 1
            ? Response::allow()
            : Response::deny('You have no permission to edit');
    }
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Product $product)
    {
        if($user->is_admin){
            return true;
        }
        return $user->id === $product->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        if($user->is_admin){
            return true;
        }
        return $user->id === $product->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        //
    }
}
