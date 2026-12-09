<?php

use App\Models\Product;
use App\Services\OrderProcessingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('matches a product and calculates its line total', function () {
    Product::create([
        'name' => 'Beef',
        'description' => 'Fresh beef',
        'price' => 12.50,
        'stock_quantity' => 50,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $service = new OrderProcessingService();

    $result = $service->process([
        [
            'product_name' => 'beef',
            'quantity' => 5,
            'unit' => 'kg',
        ],
    ]);

    expect($result['needs_review'])->toBeFalse()
        ->and($result['items'][0]['product_name'])->toBe('Beef')
        ->and($result['items'][0]['line_total'])->toEqual(62.5)
        ->and($result['items'][0]['issues'])->toBeEmpty();
});

it('flags an unknown product for review', function () {
    $service = new OrderProcessingService();

    $result = $service->process([
        [
            'product_name' => 'Lamb',
            'quantity' => 5,
            'unit' => 'kg',
        ],
    ]);

    expect($result['needs_review'])->toBeTrue()
        ->and($result['items'][0]['product_id'])->toBeNull()
        ->and($result['items'][0]['unit_price'])->toBeNull()
        ->and($result['items'][0]['line_total'])->toBeNull()
        ->and($result['items'][0]['issues'])->toContain('Product not found.');
});

it('flags insufficient stock and unit mismatches', function () {
    Product::create([
        'name' => 'Chicken',
        'description' => 'Fresh chicken',
        'price' => 10.00,
        'stock_quantity' => 2,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $service = new OrderProcessingService();

    $result = $service->process([
        [
            'product_name' => 'Chicken',
            'quantity' => 5,
            'unit' => 'kg',
        ],
        [
            'product_name' => 'Chicken',
            'quantity' => 1,
            'unit' => 'bottle',
        ],
    ]);

    expect($result['needs_review'])->toBeTrue()
        ->and($result['items'][0]['issues'])
            ->toContain('Insufficient stock.')
        ->and($result['items'][1]['issues'])
            ->toContain('Unit does not match the product unit.');
});
