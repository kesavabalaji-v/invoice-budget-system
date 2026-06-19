<?php

namespace App\Services;

use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Illuminate\Support\Carbon;

/**
 * Generates sequential, human-readable invoice numbers.
 * Format: PREFIX-YYYYMM-#### e.g. SAL-202501-0007 / PUR-202501-0012
 */
class InvoiceNumberService
{
    public function forSales(): string
    {
        return $this->generate('SAL', SalesInvoice::class);
    }

    public function forPurchase(): string
    {
        return $this->generate('PUR', PurchaseInvoice::class);
    }

    protected function generate(string $prefix, string $modelClass): string
    {
        $period = Carbon::now()->format('Ym');

        $count = $modelClass::withTrashed()
            ->where('invoice_number', 'like', "{$prefix}-{$period}-%")
            ->count();

        $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$period}-{$sequence}";
    }
}
