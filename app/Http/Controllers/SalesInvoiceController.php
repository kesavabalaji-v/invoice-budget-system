<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalesInvoiceRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Services\InvoiceCalculationService;
use App\Services\InvoiceNumberService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SalesInvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceCalculationService $calculator,
        private readonly InvoiceNumberService $numbers,
        private readonly PaymentService $payments,
    ) {
    }

    public function index(Request $request): View
    {
        $invoices = SalesInvoice::with('customer')
            ->search($request->query('q'))
            ->status($request->query('status'))
            ->latest('invoice_date')
            ->paginate(10)
            ->withQueryString();

        return view('sales_invoices.index', [
            'invoices' => $invoices,
            'q'        => $request->query('q'),
            'status'   => $request->query('status'),
        ]);
    }

    public function create(): View
    {
        return view('sales_invoices.create', [
            'customers'     => Customer::active()->orderBy('name')->get(),
            'products'      => Product::active()->orderBy('name')->get(),
            'invoiceNumber' => $this->numbers->forSales(),
        ]);
    }

    public function store(SalesInvoiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $totals = $this->calculator->calculateInvoice($data['items']);

        $invoice = DB::transaction(function () use ($data, $totals) {
            $invoice = SalesInvoice::create([
                'invoice_number'  => $this->numbers->forSales(),
                'customer_id'     => $data['customer_id'],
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

        return redirect()->route('sales-invoices.show', $invoice)
            ->with('success', "Sales invoice {$invoice->invoice_number} created.");
    }

    public function show(SalesInvoice $salesInvoice): View
    {
        $salesInvoice->load(['customer', 'items.product', 'payments']);

        return view('sales_invoices.show', ['invoice' => $salesInvoice]);
    }

    public function edit(SalesInvoice $salesInvoice): View
    {
        $salesInvoice->load('items');

        return view('sales_invoices.edit', [
            'invoice'   => $salesInvoice,
            'customers' => Customer::active()->orderBy('name')->get(),
            'products'  => Product::active()->orderBy('name')->get(),
        ]);
    }

    public function update(SalesInvoiceRequest $request, SalesInvoice $salesInvoice): RedirectResponse
    {
        $data = $request->validated();
        $totals = $this->calculator->calculateInvoice($data['items']);

        DB::transaction(function () use ($data, $totals, $salesInvoice) {
            $salesInvoice->update([
                'customer_id'     => $data['customer_id'],
                'invoice_date'    => $data['invoice_date'],
                'due_date'        => $data['due_date'] ?? null,
                'subtotal'        => $totals['subtotal'],
                'tax_amount'      => $totals['tax_amount'],
                'discount_amount' => $totals['discount_amount'],
                'grand_total'     => $totals['grand_total'],
                'notes'           => $data['notes'] ?? null,
            ]);

            // Replace line items (simplest reliable strategy for edits).
            $salesInvoice->items()->delete();

            foreach ($data['items'] as $i => $rawItem) {
                $line = $totals['items'][$i];
                $salesInvoice->items()->create([
                    'product_id'          => $rawItem['product_id'],
                    'quantity'            => $line['quantity'],
                    'unit_price'          => $line['unit_price'],
                    'tax_percentage'      => $line['tax_percentage'],
                    'discount_percentage' => $line['discount_percentage'],
                    'line_total'          => $line['line_total'],
                ]);
            }
        });

        $this->payments->syncInvoiceStatus($salesInvoice);

        return redirect()->route('sales-invoices.show', $salesInvoice)
            ->with('success', 'Sales invoice updated.');
    }

    public function destroy(SalesInvoice $salesInvoice): RedirectResponse
    {
        $salesInvoice->delete();

        return redirect()->route('sales-invoices.index')
            ->with('success', 'Sales invoice deleted.');
    }

    public function print(SalesInvoice $salesInvoice): View
    {
        $salesInvoice->load(['customer', 'items.product', 'payments']);

        return view('sales_invoices.print', ['invoice' => $salesInvoice]);
    }
}
