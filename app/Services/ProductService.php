<?php

namespace App\Services;

use App\Events\ProductCreated;
use App\Models\Products_model;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function listForVendor(int $vendorId)
    {
        return Products_model::where('vendor_id', $vendorId)->latest()->paginate(10);
    }

   public function create(array $data, int $vendorId): Products_model
{
    return DB::transaction(function () use ($data, $vendorId) {
        $product = Products_model::create([
            'vendor_id'    => $vendorId,
            'product_code' => generateProductCode(),
            'title'        => $data['title'],
            'detail'       => $data['detail'] ?? null,
            'price'        => $data['price'],
            'image'        => $data['image'] ?? null,
            'status'       => 'pending',
        ]);

        // 🔔 Fire Event
        ProductCreated::dispatch($product);

        return $product;
    });
}

    public function update(Products_model $product, array $data): Products_model
    {
        $product->update($data);
        return $product;
    }

    public function delete(Products_model $product): void
    {
        $product->delete();
    }

}
