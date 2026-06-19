<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseInvoiceRequest;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\Supplier;
use App\Services\InvoiceCalculationService;
use App\Services\InvoiceNumberService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseInvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceCalculationService $calculator,
        private readonly InvoiceNumberService $numbers,
        private readonly PaymentService $payments,
    ) {
    }

    public function index(Request $request): View
    {
        $invoices = PurchaseInvoice::with('supplier')
            ->search($request->query('q'))
            ->status($request->query('status'))
            ->latest('invoice_date')
            ->paginate(10)
            ->withQueryString();

        return view('purchase_invoices.index', [
            'invoices' => $invoices,
            'q'        => $request->query('q'),
            'status'   => $request->query('status'),
        ]);
    }

    public function create(): View
    {
        return view('purchase_invoices.create', [
            'suppliers'     => Supplier::active()->orderBy('name')->get(),
            'products'      => Product::active()->orderBy('name')->get(),
            'invoiceNumber' => $this->numbers->forPurchase(),
        ]);
    }

    public function store(PurchaseInvoiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $totals = $this->calculator->calculateInvoice($data['items']);

        $invoice = DB::transaction(function () use ($data, $totals) {
            $invoice = PurchaseInvoice::create([
                'invoice_number'  => $this->numbers->forPurchase(),
                'supplier_id'     => $data['supplier_id'],
                'invoice_date'    => $data['invoice_date'],
                'due_date'        => $data['due_date'] ?? null,
                'subtotal'        => $totals['subtotal'],
                'tax_amount'      => $totals['tax_amount'],
                'discount_amount' => $totals['discount_amount'],
                'grand_total'     => $totals['grand_total'],
                'paid_amount'     => 0,
                'status'          => 'pending',
                'notes'           => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $i => $rawItem) {
                $line = $totals['items'][$i];
                $invoice->items()->create([
                    'product_id'          => $rawItem['product_id'],
                    'quantity'            => $line['quantity'],
                    'unit_price'          => $line['unit_price'],
                    'tax_percentage'      => $line['tax_percentage'],
                    'discount_percentage' => $line['discount_percentage'],
                    'line_total'          => $line['line_total'],
                ]);
            }

            return $invoice;
        });

        $this->payments->syncInvoiceStatus($invoice);

        return redirect()->route('purchase-invoices.show', $invoice)
            ->with('success', "Purchase invoice {$invoice->invoice_number} created.");
    }

    public function show(PurchaseInvoice $purchaseInvoice): View
    {
        $purchaseInvoice->load(['supplier', 'items.product', 'payments']);

        return view('purchase_invoices.show', ['invoice' => $purchaseInvoice]);
    }

    public function edit(PurchaseInvoice $purchaseInvoice): View
    {
        $purchaseInvoice->load('items');

        return view('purchase_invoices.edit', [
            'invoice'   => $purchaseInvoice,
            'suppliers' => Supplier::active()->orderBy('name')->get(),
            'products'  => Product::active()->orderBy('name')->get(),
        ]);
    }

    public function update(PurchaseInvoiceRequest $request, PurchaseInvoice $purchaseInvoice): RedirectResponse
    {
        $data = $request->validated();
        $totals = $this->calculator->calculateInvoice($data['items']);

        DB::transaction(function () use ($data, $totals, $purchaseInvoice) {
            $purchaseInvoice->update([
                'supplier_id'     => $data['supplier_id'],
                'invoice_date'    => $data['invoice_date'],
                'due_date'        => $data['due_date'] ?? null,
                'subtotal'        => $totals['subtotal'],
                'tax_amount'      => $totals['tax_amount'],
                'discount_amount' => $totals['discount_amount'],
                'grand_total'     => $totals['grand_total'],
                'notes'           => $data['notes'] ?? null,
            ]);

            $purchaseInvoice->items()->delete();

            foreach ($data['items'] as $i => $rawItem) {
                $line = $totals['items'][$i];
                $purchaseInvoice->items()->create([
                    'product_id'          => $rawItem['product_id'],
                    'quantity'            => $line['quantity'],
                    'unit_price'          => $line['unit_price'],
                    'tax_percentage'      => $line['tax_percentage'],
                    'discount_percentage' => $line['discount_percentage'],
                    'line_total'          => $line['line_total'],
                ]);
            }
        });

        $this->payments->syncInvoiceStatus($purchaseInvoice);

        return redirect()->route('purchase-invoices.show', $purchaseInvoice)
            ->with('success', 'Purchase invoice updated.');
    }

    public function destroy(PurchaseInvoice $purchaseInvoice): RedirectResponse
    {
        $purchaseInvoice->delete();

        return redirect()->route('purchase-invoices.index')
            ->with('success', 'Purchase invoice deleted.');
    }

    public function print(PurchaseInvoice $purchaseInvoice): View
    {
        $purchaseInvoice->load(['supplier', 'items.product', 'payments']);

        return view('purchase_invoices.print', ['invoice' => $purchaseInvoice]);
    }
}
