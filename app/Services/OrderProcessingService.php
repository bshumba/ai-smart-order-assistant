<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class OrderProcessingService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function process(array $items): array
    {
        $processedItems = [];
        $needsReview = false;

        foreach ($items as $index => $item) {

            if (isset($item['product_id'])) {

                $product = Product::find($item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" =>
                            'The selected product is no longer available.',
                    ]);
                }

                $item['product_name'] = $product->name;
                $item['unit'] = $product->unit;

            } else {

                $product = Product::query()
                    ->whereRaw('LOWER(name) = ?', [
                        strtolower(trim($item['product_name']))
                    ])
                    ->first();
            }

            $issues = [];

            if (! $product) {
                $issues[] = 'Product not found.';
            } else {
                if (! $product->is_active) {
                    $issues[] = 'Product is inactive.';
                }

                if (
                    $this->normalizeUnit($product->unit)
                    !== $this->normalizeUnit($item['unit'])
                ) {
                    $issues[] = 'Unit does not match the product unit.';
                }

                if ($product->stock_quantity < $item['quantity']) {
                    $issues[] = 'Insufficient stock.';
                }
            }

            $isValid = empty($issues);

            if (! $isValid) {
                $needsReview = true;
            }

            $unitPrice = $product?->price;

            $lineTotal = $unitPrice !== null
                ? $unitPrice * $item['quantity']
                : null;

            $processedItems[] = [
                'product_id' => $product?->id,
                'product_name' => $product?->name ?? $item['product_name'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'is_valid' => $isValid,
                'issues' => $issues,
            ];
        }

        return [
            'items' => $processedItems,
            'needs_review' => $needsReview,
        ];
    }

    private function normalizeUnit(string $unit): string
    {
        $unit = strtolower(trim($unit));

        return match ($unit) {
            'kg', 'kgs', 'kilogram', 'kilograms' => 'kg',

            'g', 'gram', 'grams' => 'g',

            'l', 'litre', 'litres', 'liter', 'liters' => 'litre',

            'ml', 'millilitre', 'millilitres',
            'milliliter', 'milliliters' => 'ml',

            'bag', 'bags' => 'bag',

            'piece', 'pieces', 'pc', 'pcs' => 'piece',

            'box', 'boxes' => 'box',

            'bottle', 'bottles' => 'bottle',

            default => $unit,
        };
    }
}
