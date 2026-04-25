<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function create(array $data): Product;
    public function findOrFail(string $id): Product;
    public function update(Product $product, array $data): Product;
    public function delete(Product $product): bool;
    public function getVendorProducts(string $vendorId, array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function getPublicProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator;
}
