<?php

namespace App;

use Illuminate\Support\Facades\Cache;

trait Utils
{
    private function invalidateProductListCaches(string $vendorId): void
    {
        // Get current version or initialize to 0
        $vendorVersion = Cache::get('vendor_products_version_' . $vendorId, 0);
        $publicVersion = Cache::get('public_products_version', 0);

        // Increment to next version
        Cache::put('vendor_products_version_' . $vendorId, $vendorVersion + 1, 86400);
        Cache::put('public_products_version', $publicVersion + 1, 86400);
    }
}
