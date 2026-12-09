<?php

use App\Enums\QuotationStatus;
use App\Models\Quotation;
use App\Services\QuotationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a quotation with its items and calculates the total', function () {
    $service = new QuotationService();

    $processedOrder = [
        'needs_review' => false,
        'items' => [
            [
                'product_id' => null,
                'product_name' => 'Beef',
                'quantity' => 5,
                'unit' => 'kg',
                'unit_price' => 12.50,
                'line_total' => 62.50,
            ],
            [
                'product_id' => null,
                'product_name' => 'Chicken',
                'quantity' => 3,
                'unit' => 'kg',
                'unit_price' => 10.00,
                'line_total' => 30.00,
            ],
        ],
    ];

    $quotation = $service->create(
        'I need 5kg of beef and 3kg of chicken.',
        $processedOrder
    );

    expect($quotation)->toBeInstanceOf(Quotation::class)
        ->and($quotation->status)->toBe(QuotationStatus::Draft)
        ->and($quotation->subtotal)->toEqual(92.50)
        ->and($quotation->total)->toEqual(92.50)
        ->and($quotation->items)->toHaveCount(2);
});

it('creates a quotation that needs review with null totals', function () {
    $service = new QuotationService();

    $processedOrder = [
        'needs_review' => true,
        'items' => [
            [
                'product_id' => null,
                'product_name' => 'Lamb',
                'quantity' => 5,
                'unit' => 'kg',
                'unit_price' => null,
                'line_total' => null,
            ],
        ],
    ];

    $quotation = $service->create(
        'I need 5kg of lamb.',
        $processedOrder
    );

    expect($quotation->status)->toBe(QuotationStatus::NeedsReview)
        ->and($quotation->subtotal)->toBeNull()
        ->and($quotation->total)->toBeNull()
        ->and($quotation->items)->toHaveCount(1);
});
