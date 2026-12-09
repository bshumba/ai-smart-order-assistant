<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use App\Services\AI\OrderExtractionService;

beforeEach(function () {
    config([
        'services.openai.api_key' => 'test-api-key',
        'services.openai.model' => 'gpt-4o-mini',
    ]);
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
                                    [
                                        'product_name' => 'chicken',
                                        'quantity' => 3,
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

    $service = new OrderExtractionService();

    $result = $service->extract(
        'I need 5kg of beef and 3kg of chicken.'
    );

    expect($result)->toBe([
        'items' => [
            [
                'product_name' => 'beef',
                'quantity' => 5,
                'unit' => 'kg',
            ],
            [
                'product_name' => 'chicken',
                'quantity' => 3,
                'unit' => 'kg',
            ],
        ],
    ]);

    Http::assertSent(function (Request $request) {
        return $request->url() === 'https://api.openai.com/v1/responses'
            && $request->hasHeader('Authorization', 'Bearer test-api-key')
            && $request->data()['model'] === 'gpt-4o-mini'
            && $request->data()['text']['format']['type'] === 'json_schema';
    });
});

it('throws an exception when the OpenAI API returns an error', function () {
    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'error' => [
                'message' => 'Invalid API key.',
            ],
        ], 401),
    ]);

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('I need 5kg of beef.'))
        ->toThrow(\Illuminate\Http\Client\RequestException::class);
});

it('throws an exception when the AI response is incomplete', function () {
    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'status' => 'incomplete',
            'output' => [],
        ], 200),
    ]);

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('I need 5kg of beef.'))
        ->toThrow(
            RuntimeException::class,
            'OpenAI did not complete the order extraction.'
        );
});

it('throws an exception when the AI refuses the request', function () {
    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'status' => 'completed',
            'output' => [
                [
                    'content' => [
                        [
                            'type' => 'refusal',
                            'refusal' => 'I cannot process this request.',
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('Some customer message.'))
        ->toThrow(
            RuntimeException::class,
            'OpenAI refused to process the order.'
        );
});

it('rejects an invalid extracted quantity', function () {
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
                                        'quantity' => -5,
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

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('I need beef.'))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('throws an exception when the AI returns malformed JSON', function () {
    Http::fake([
        'api.openai.com/v1/responses' => Http::response([
            'status' => 'completed',
            'output' => [
                [
                    'content' => [
                        [
                            'type' => 'output_text',
                            'text' => 'This is not valid JSON',
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('I need beef.'))
        ->toThrow(\JsonException::class);
});

it('does not make a request when the API key is missing', function () {
    config([
        'services.openai.api_key' => null,
    ]);

    Http::fake();

    $service = new OrderExtractionService();

    expect(fn () => $service->extract('I need beef.'))
        ->toThrow(
            RuntimeException::class,
            'OpenAI API key is not configured.'
        );

    Http::assertNothingSent();
});
