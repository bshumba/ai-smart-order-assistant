<?php

namespace App\Services;

use App\Models\Quotation;
use Illuminate\Support\Str;
use App\Enums\QuotationStatus;
use App\Events\QuotationCreated;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(
        string $customerMessage,
        array $processedOrder
    ): Quotation {
        $quotation = DB::transaction(function () use (
            $customerMessage,
            $processedOrder
        ) {
            $needsReview = $processedOrder['needs_review'];

            $subtotal = $needsReview
                ? null
                : collect($processedOrder['items'])->sum('line_total');

            $quotation = Quotation::create([
                'reference' => 'QUO-' . Str::uuid(),
                'customer_message' => $customerMessage,
                'status' => $needsReview
                    ? QuotationStatus::NeedsReview
                    : QuotationStatus::Draft,
                'currency' => config('services.quotation.currency', 'USD'),
                'subtotal' => $subtotal,
                'total' => $subtotal,
            ]);

            foreach ($processedOrder['items'] as $item) {
                $quotation->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $quotation->load('items');
        });

        QuotationCreated::dispatch($quotation);

        return $quotation;
    }
}
