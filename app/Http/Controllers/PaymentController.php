<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use App\Services\PaymentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    public function index(Request $request): View
    {
        $payments = Payment::with('payable')
            ->when($request->query('method'), fn ($q, $m) => $q->where('payment_method', $m))
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        return view('payments.index', [
            'payments' => $payments,
            'method'   => $request->query('method'),
        ]);
    }

    /**
     * Record a payment against a sales or purchase invoice.
     * Invoice status (paid / partial / overdue) is auto-synced by PaymentService.
     */
    public function store(PaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $invoice = $this->resolveInvoice($data['payable_type'], (int) $data['payable_id']);

        $balance = (float) $invoice->balance_due;
        if ($data['amount'] > $balance + 0.001) {
            return back()->withInput()
                ->with('error', 'Payment amount cannot exceed the outstanding balance of '.number_format($balance, 2).'.');
        }

        $this->payments->record($invoice, $data);

        return back()->with('success', 'Payment recorded and invoice status updated.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $this->payments->deletePayment($payment);

        return back()->with('success', 'Payment removed and invoice status recalculated.');
    }

    private function resolveInvoice(string $type, int $id): Model
    {
        return $type === 'sales'
            ? SalesInvoice::findOrFail($id)
            : PurchaseInvoice::findOrFail($id);
    }
}
