<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine if the user can view the order
     */
    public function view(User $user, Order $order): Response
    {
        $order->load('product');
        // Users can view their own orders
        if ($user->id === $order->user_id && $user->hasPermissionTo('view own orders')) {
            return Response::allow();
        }

        // Vendors can view orders for their products
        if ($user->id === $order->product->vendor_id && $user->hasPermissionTo('view vendor orders')) {
            return Response::allow();
        }


        return Response::deny('You are not authorized to view this order.');
    }



    /**
     * Determine if the user can update the order status
     */
    public function updateStatus(User $user, Order $order): Response
    {
        $order->load('product');
        // Vendors can only update status for their own orders
        if ($user->id === $order->product->vendor_id && $user->hasPermissionTo('update order status')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to update this order status.');
    }

    /**
     * Determine if the user can delete the order
     */
    public function delete(User $user, Order $order): Response
    {
        // Users can only delete their own orders if not yet processed
        if ($user->id === $order->user_id && in_array($order->status, ['pending', 'cancelled'])) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to delete this order.');
    }

    /**
     * Determine if the user can view any orders
     */
    public function viewAny(User $user): Response
    {
        // Users can view their own orders
        if ($user->hasPermissionTo('view own orders')) {
            return Response::allow();
        }

        // Vendors can view their vendor orders
        if ($user->hasPermissionTo('view vendor orders')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to view orders.');
    }

    /**
     * Determine if the user can view vendor orders
     */
    public function viewVendorOrders(User $user, string $vendorId): Response
    {
        // Vendors can view their own orders
        if ($user->id === $vendorId && $user->hasPermissionTo('view vendor orders')) {
            return Response::allow();
        }

        return Response::deny('You are not authorized to view these orders.');
    }

    /**
     * Determine if the user can view user orders
     */
    public function viewUserOrders(User $user, string $userId): Response
    {
        // Users can view their own orders (middleware ensures authentication)
        return Response::allow();
    }
}
