<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;
    public function getUserOrders(string $userId, int $perPage = 15): LengthAwarePaginator;
    public function getVendorOrders(string $vendorId, int $perPage = 15): LengthAwarePaginator;
}
