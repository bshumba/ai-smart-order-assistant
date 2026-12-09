<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Services\OrderWorkflowService;
use App\Http\Requests\ExtractOrderRequest;
use App\Exceptions\OrderExtractionException;

class OrderController extends Controller
{
    public function create(): View
    {
        return view('orders.create');
    }

    public function extract(
        ExtractOrderRequest $request,
        OrderWorkflowService $workflowService
    ): View|RedirectResponse {

        $data = $request->validated();

        try {
            $quotation = $workflowService->createQuotation(
                $data['customer_message']
            );

            return view('orders.preview', [
                'quotation' => $quotation,
            ]);

        } catch (OrderExtractionException $exception) {

            return redirect()
                ->route('orders.create')
                ->withInput()
                ->with('error', $exception->getMessage());
        }
    }
}
