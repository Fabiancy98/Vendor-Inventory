<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function findOrFail(string $id): Product
    {
        return Product::findOrFail($id);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    public function getVendorProducts(string $vendorId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Product::where('vendor_id', $vendorId);

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->with('vendor:id,business_name')->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getPublicProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        // dd($filters);
        $query = Product::where('status', 'active');

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['vendor_id'])) {
            $query->where('vendor_id', $filters['vendor_id']);
        }

        return $query->with('vendor:id,business_name')->orderBy('created_at', 'desc')->paginate($perPage);
    }
}
