<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Handles recording payments against an invoice and keeping the invoice's
 * paid_amount + status in sync (full / partial / pending / overdue).
 */
class PaymentService
{
    /**
     * Record a payment for a Sales or Purchase invoice and recalculate status.
     *
     * @param  SalesInvoice|PurchaseInvoice  $invoice
     */
    public function record(Model $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            /** @var Payment $payment */
            $payment = $invoice->payments()->create([
                'amount'           => $data['amount'],
                'payment_date'     => $data['payment_date'],
                'payment_method'   => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
                'notes'            => $data['notes'] ?? null,
            ]);

            $this->syncInvoiceStatus($invoice);

            return $payment;
        });
    }

    public function deletePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $invoice = $payment->payable;
            $payment->delete();

            if ($invoice) {
                $this->syncInvoiceStatus($invoice);
            }
        });
    }

    /**
     * Recompute paid_amount from the sum of payments and set the status.
     *
     * @param  SalesInvoice|PurchaseInvoice  $invoice
     */
    public function syncInvoiceStatus(Model $invoice): void
    {
        $paid = (float) $invoice->payments()->sum('amount');
        $total = (float) $invoice->grand_total;

        $status = $this->resolveStatus($paid, $total, $invoice->due_date);

        $invoice->forceFill([
            'paid_amount' => round($paid, 2),
            'status'      => $status,
        ])->save();
    }

    protected function resolveStatus(float $paid, float $total, $dueDate): string
    {
        if ($paid >= $total && $total > 0) {
            return 'paid';
        }

        $isOverdue = $dueDate
            && Carbon::parse($dueDate)->isPast()
            && $paid < $total;

        if ($paid > 0) {
            return $isOverdue ? 'overdue' : 'partial';
        }

        return $isOverdue ? 'overdue' : 'pending';
    }
}
