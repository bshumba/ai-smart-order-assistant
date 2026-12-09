<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('displays the order creation page', function () {
    $response = $this->get(route('orders.create'));

    $response->assertOk()
        ->assertViewIs('orders.create');
});

it('extracts products from a customer message', function () {
    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'status' => 'completed',
            'output' => [
                [
                    'content' => [
                        [
                            'type' => 'output_text',
                            'text' => json_encode([
                                'items' => [
                                    [
                                        'product_name' => 'beef',
                                        'quantity' => 5,
                                        'unit' => 'kg',
                                    ],
                                ],
                            ]),
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    config([
        'services.openai.api_key' => 'test-api-key',
        'services.openai.model' => 'gpt-4o-mini',
    ]);

    $response = $this->post(route('orders.extract'), [
        'customer_message' => 'I need 5kg of beef.',
    ]);

    $response->assertOk()
        ->assertViewIs('orders.preview')
        ->assertSee('beef')
        ->assertSee('5')
        ->assertSee('kg');
});

it('requires a customer message', function () {
    $response = $this->post(route('orders.extract'), [
        'customer_message' => '',
    ]);

    $response->assertSessionHasErrors('customer_message');
});

it('handles an OpenAI API failure', function () {
    config([
        'services.openai.api_key' => 'test-api-key',
        'services.openai.model' => 'gpt-4o-mini',
    ]);

    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'error' => [
                'message' => 'Service unavailable.',
            ],
        ], 500),
    ]);

    $response = $this->post(route('orders.extract'), [
        'customer_message' => 'I need 5kg of beef.',
    ]);

    $response->assertServerError();
});
