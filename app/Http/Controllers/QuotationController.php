<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::latest()
            ->paginate(10);

        return view('quotations.index', compact('quotations'));
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('items');

        return view('quotations.show', compact('quotation'));
    }
}
