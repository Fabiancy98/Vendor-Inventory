<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Product",
 *     required={"id", "name", "price", "stock_quantity", "status"},
 *     @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440001"),
 *     @OA\Property(property="name", type="string", example="Ankara Fabric"),
 *     @OA\Property(property="description", type="string", nullable=true, example="High quality Ankara fabric"),
 *     @OA\Property(property="price", type="number", format="decimal", example="5000.00"),
 *     @OA\Property(property="stock_quantity", type="integer", example=100),
 *     @OA\Property(property="status", type="string", enum={"active", "inactive"}, example="active"),
 *     @OA\Property(
 *         property="vendor",
 *         type="object",
 *         nullable=true,
 *         @OA\Property(property="id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
 *         @OA\Property(property="business_name", type="string", example="Ankara Store")
 *     ),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock_quantity' => $this->stock_quantity,
            'status' => $this->status,
            'vendor' => [
                'id' => $this->vendor['id'] ?? null,
                'business_name' => $this->vendor['business_name'] ?? null,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
