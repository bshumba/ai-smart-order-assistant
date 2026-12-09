<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Services\OrderWorkflowService;
use App\Http\Requests\ExtractOrderRequest;
use App\Exceptions\OrderExtractionException;
use App\Http\Requests\StoreManualOrderRequest;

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

            $request->session()->forget('failed_ai_message');

            return view('orders.preview', [
                'quotation' => $quotation,
            ]);

        } catch (OrderExtractionException $exception) {

            $request->session()->put(
                'failed_ai_message',
                $data['customer_message']
            );

            return redirect()
                ->route('orders.create')
                ->withInput()
                ->with('error', $exception->getMessage());
        }
    }

    public function manualCreate(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'price',
                'unit',
                'stock_quantity',
            ]);

        $customerMessage = $request->query('source') === 'ai-fallback'
            ? $request->session()->get('failed_ai_message')
            : null;

        return view('orders.manual', [
            'products' => $products,
            'customerMessage' => $customerMessage,
        ]);
    }

    public function manualStore(
        StoreManualOrderRequest $request,
        OrderWorkflowService $workflowService
    ): RedirectResponse {

        $data = $request->validated();

        $quotation = $workflowService->createManualQuotation(
            $data['items'],
            $data['customer_message'] ?? null
        );

        $request->session()->forget('failed_ai_message');

        return redirect()
            ->route('quotations.show', $quotation);
    }
}
