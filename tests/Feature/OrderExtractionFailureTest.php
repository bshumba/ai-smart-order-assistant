<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class OrderExtractionFailureTest extends TestCase
{
    public function test_connection_failure_preserves_customer_message(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' =>
                Http::failedConnection(),
        ]);

        $message = 'I need 5 kg of beef.';

        $response = $this->post(route('orders.extract'), [
            'customer_message' => $message,
        ]);

        $response->assertRedirect(route('orders.create'));

        $response->assertSessionHas(
            'error',
            'We could not connect to the AI service in time. Please try again.'
        );

        $response->assertSessionHasInput(
            'customer_message',
            $message
        );
    }

    public function test_quota_exhaustion_is_handled_gracefully(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' =>
                Http::response([
                    'error' => [
                        'code' => 429,
                        'status' => 'RESOURCE_EXHAUSTED',
                        'message' => 'Quota exhausted',
                    ],
                ], 429),
        ]);

        $message = 'I need 10 kg of cement.';

        $response = $this->post(route('orders.extract'), [
            'customer_message' => $message,
        ]);

        $response->assertRedirect(route('orders.create'));

        $response->assertSessionHas(
            'error',
            'The AI service has reached its usage limit. Please try again later.'
        );

        $response->assertSessionHasInput(
            'customer_message',
            $message
        );
    }
}
