<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Quotation;
use App\Events\QuotationCreated;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ManualQuotationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_quotation_is_created_without_ai(): void
    {
        Http::fake();

        Event::fake([
            QuotationCreated::class,
        ]);

        $product = Product::create([
            'name' => 'Beef',
            'description' => 'Test product',
            'price' => 12.50,
            'stock_quantity' => 100,
            'unit' => 'kg',
            'is_active' => true,
        ]);

        $response = $this->post(
            route('orders.manual.store'),
            [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 5,
                    ],
                ],
            ]
        );

        $quotation = Quotation::firstOrFail();

        $response->assertRedirect(
            route('quotations.show', $quotation)
        );

        $this->assertEquals(62.50, $quotation->total);

        $this->assertCount(1, $quotation->items);

        Http::assertNothingSent();

        Event::assertDispatched(QuotationCreated::class);
    }
}
