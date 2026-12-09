<?php

namespace App\Services;

use App\Models\Quotation;
use App\Services\AI\OrderExtractionService;

class OrderWorkflowService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private OrderExtractionService $extractionService,
        private OrderProcessingService $processingService,
        private QuotationService $quotationService
    ) {}

    public function createQuotation(string $customerMessage): Quotation
    {
        // Step 1: Extract items from the customer's message.
        $extractedOrder = $this->extractionService->extract($customerMessage);

        // Step 2: Match products and check business rules.
        $processedOrder = $this->processingService->process(
            $extractedOrder['items']
        );

        // Step 3: Save the quotation and its items.
        return $this->quotationService->create(
            $customerMessage,
            $processedOrder
        );
    }

    public function createManualQuotation(
        array $items,
        ?string $customerMessage = null
    ): Quotation {

        $processedOrder = $this->processingService->process(
            $items
        );

        return $this->quotationService->create(
            filled($customerMessage)
                ? $customerMessage
                : 'Manual quotation',
            $processedOrder
        );
    }
}
