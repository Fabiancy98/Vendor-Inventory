<?php

namespace App\Services;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\OrderRepositoryInterface;
use App\Repositories\ProductRepositoryInterface;
use App\Utils;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService
{
    use Utils;
    
    protected OrderRepositoryInterface $orderRepository;
    protected ProductRepositoryInterface $productRepository;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    public function createOrder(string $userId, array $data): Order
    {
        $product = $this->productRepository->findOrFail($data['product_id']);

        if ($product->stock_quantity < $data['quantity']) {
            throw new InvalidArgumentException('Insufficient stock quantity');
        }

        return DB::transaction(function () use ($product, $data, $userId) {
            $product->lockForUpdate();
            $product->decrement('stock_quantity', $data['quantity']);

            $orderData = [
                'product_id' => $data['product_id'],
                'user_id' => $userId,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
                'total_price' => $product->price * $data['quantity'],
                'status' => 'pending',
            ];

            $order = $this->orderRepository->create($orderData);

            $this->invalidateProductListCaches($product->vendor_id);
            
            return $order;
        });
    }

    public function getUserOrders(string $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->getUserOrders($userId, $perPage);
    }

    public function getVendorOrders(string $vendorId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->orderRepository->getVendorOrders($vendorId, $perPage);
    }

    public function updateOrderStatus(Order $order, string $status): Order
    {
        if (!in_array($status, ['confirmed', 'cancelled'])) {
            throw new InvalidArgumentException('Invalid status');
        }

        $order->update(['status' => $status]);
        return $order->fresh();
    }
}
