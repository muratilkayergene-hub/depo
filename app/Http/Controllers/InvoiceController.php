<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        return response()->json(Invoice::query()->latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_number' => ['required', 'string', 'max:50'],
            'issued_at' => ['required', 'date'],
            'due_at' => ['required', 'date'],
            'status' => ['required', 'string', 'max:30'],
            'total_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = Invoice::create($data);

        return response()->json($invoice, 201);
    }

    public function show(Invoice $invoice)
    {
        return response()->json($invoice);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'status' => ['sometimes', 'string', 'max:30'],
            'due_at' => ['sometimes', 'date'],
        ]);

        $invoice->update($data);

        return response()->json($invoice);
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return response()->json(null, 204);
    }
}
