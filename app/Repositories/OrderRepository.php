<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function getUserOrders(string $userId, int $perPage = 15): LengthAwarePaginator
    {
        return Order::where('user_id', $userId)
            ->with(['product:id,name,price,vendor_id', 'product.vendor:id,business_name'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getVendorOrders(string $vendorId, int $perPage = 15): LengthAwarePaginator
    {
        return Order::whereHas('product', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })
            ->with(['product:id,name,price,vendor_id', 'user:id,name', 'product.vendor:id,business_name'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
