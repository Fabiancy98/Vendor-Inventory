<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class ProductPolicy
{
    /**
     * Determine if the user can view the product
     */
    public function view(User $user, Product $product): Response
    {
        // Anyone can view active products
        if ($product->status === 'active') {
            return Response::allow();
        }

        // Users with view own products permission can view their own products
        if ($user->hasPermissionTo('view own products') && $user->id === $product->vendor_id) {
            return Response::allow();
        }

        if ($user->hasPermissionTo('view product')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to view this product.');
    }

    /**
     * Determine if the user can create products
     */
    public function create(User $user): Response
    {
        if ($user->hasPermissionTo('create product')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to create products.');
    }

    /**
     * Determine if the user can update the product
     */
    public function update(User $user, Product $product): Response
    {
        // Vendors can only edit their own products
        if ($user->id === $product->vendor_id && $user->hasPermissionTo('edit product')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to edit this product.');
    }

    /**
     * Determine if the user can delete the product
     */
    public function delete(User $user, Product $product): Response
    {
        // Vendors can only delete their own products
        if ($user->id === $product->vendor_id && $user->hasPermissionTo('delete product')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to delete this product.');
    }

    /**
     * Determine if the user can view any products
     */
    public function viewAny(): Response
    {
        $user = Auth::user();

        if ($user && $user->hasPermissionTo('view product')) {
            return Response::allow();
        }

        // Everyone can view public products
        return Response::allow();
    }

}
