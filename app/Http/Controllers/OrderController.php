<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Services\OrderWorkflowService;
use App\Http\Requests\ExtractOrderRequest;

class OrderController extends Controller
{
    public function create(): View
    {
        return view('orders.create');
    }

    public function extract(
        ExtractOrderRequest $request,
        OrderWorkflowService $workflowService
    ): View
    {
        $data = $request->validated();

        $quotation = $workflowService->createQuotation(
            $data['customer_message']
        );

        return view('orders.preview', [
            'quotation' => $quotation
        ]);
    }
}
