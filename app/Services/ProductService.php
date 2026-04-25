<?php

namespace App\Services;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use App\Utils;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    use Utils;

    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function createProduct(string $vendorId, array $data): Product
    {
        $data['vendor_id'] = $vendorId;
        $product = $this->productRepository->create($data);

        // Invalidate list caches
        $this->invalidateProductListCaches($vendorId);

        return $product;
    }

    public function getVendorProducts(string $vendorId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {

        // Get version, default to 0 to match initialization
        $version = Cache::get('vendor_products_version_' . $vendorId, 0);
        $cacheKey = "vendor_{$vendorId}_products_v{$version}_" . md5(serialize($filters));

        $cached = Cache::get($cacheKey);

        if ($cached) {
            $items = collect($cached['items'])->map(
                fn(array $item) => (new Product)->forceFill($item)
            );

            return new LengthAwarePaginator(
                $items,
                $cached['total'],
                $cached['perPage'],
                $cached['currentPage'],
                ['path' => request()->path()]
            );
        }


        $paginator = $this->productRepository->getVendorProducts($vendorId, $filters, $perPage);

        Cache::put($cacheKey, [
            'items'       => collect($paginator->items())->map->toArray()->all(),
            'total'       => $paginator->total(),
            'perPage'     => $paginator->perPage(),
            'currentPage' => $paginator->currentPage(),
        ], 600);

        return $paginator;
    }

    public function getVendorProduct(Product $product): Product
    {
        $cacheKey = "product_{$product->id}";
        $cached = Cache::get($cacheKey);

        if ($cached) {
            return (new Product)->forceFill($cached);
        }

        // Reload from database to ensure fresh data
        $freshProduct = $product->fresh();

        Cache::put($cacheKey, $freshProduct->toArray(), 600);

        return $freshProduct;
    }

    public function getPublicProduct(Product $product): Product
    {
        $cacheKey = "product_{$product->id}";
        $cached = Cache::get($cacheKey);

        if ($cached) {
            return (new Product)->forceFill($cached);
        }

        // Reload from database to ensure fresh data
        $freshProduct = $product->fresh();

        Cache::put($cacheKey, $freshProduct->toArray(), 600);

        return $freshProduct;
    }

    public function getPublicProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        // Get version, default to 0 to match initialization
        $version = Cache::get('public_products_version', 0);
        $cacheKey = "public_products_v{$version}_" . md5(serialize($filters));
        $cached = Cache::get($cacheKey);

        if ($cached) {
            $items = collect($cached['items'])->map(
                fn(array $item) => (new Product)->forceFill($item)
            );

            return new LengthAwarePaginator(
                $items,
                $cached['total'],
                $cached['perPage'],
                $cached['currentPage'],
                ['path' => request()->path()]
            );
        }

        $paginator = $this->productRepository->getPublicProducts($filters, $perPage);

        Cache::put($cacheKey, [
            'items'       => collect($paginator->items())->map->toArray()->all(),
            'total'       => $paginator->total(),
            'perPage'     => $paginator->perPage(),
            'currentPage' => $paginator->currentPage(),
        ], 600);

        return $paginator;
    }

    public function updateProduct(string $vendorId, Product $product, array $data): Product
    {

        // Clear specific product cache FIRST
        Cache::forget("product_{$product->id}");

        // Invalidate BEFORE update
        $this->invalidateProductListCaches($vendorId);

        $updatedProduct = $this->productRepository->update($product, $data);

        return $updatedProduct;
    }

    public function deleteProduct(string $vendorId, Product $product): bool
    {
        // Check for pending orders
        $pendingOrdersCount = Order::where('product_id', $product->id)
            ->where('status', 'pending')
            ->count();

        if ($pendingOrdersCount > 0) {
            throw new \InvalidArgumentException('Cannot delete product with pending orders. Please complete or cancel pending orders first.');
        }

        // Clear caches FIRST
        Cache::forget("product_{$product->id}");

        // Invalidate BEFORE update
        $this->invalidateProductListCaches($vendorId);

        $result = $this->productRepository->delete($product);

        return $result;
    }
}
