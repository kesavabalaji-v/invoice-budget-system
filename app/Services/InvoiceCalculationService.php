<?php

namespace App\Services;

/**
 * Centralises all monetary calculation for both Sales and Purchase invoices so
 * the formula lives in exactly one place (DRY). Controllers/services pass in
 * the raw line items and receive fully-computed totals back.
 */
class InvoiceCalculationService
{
    /**
     * Compute a single line item.
     *
     * Logic per line:
     *   gross      = quantity * unit_price
     *   discount   = gross * (discount_percentage / 100)
     *   taxable    = gross - discount
     *   tax        = taxable * (tax_percentage / 100)
     *   line_total = taxable + tax
     *
     * @param  array{quantity?:float,unit_price?:float,tax_percentage?:float,discount_percentage?:float}  $item
     * @return array{quantity:float,unit_price:float,tax_percentage:float,discount_percentage:float,gross:float,discount:float,taxable:float,tax:float,line_total:float}
     */
    public function calculateLine(array $item): array
    {
        $quantity   = (float) ($item['quantity'] ?? 0);
        $unitPrice  = (float) ($item['unit_price'] ?? 0);
        $taxPct     = (float) ($item['tax_percentage'] ?? 0);
        $discPct    = (float) ($item['discount_percentage'] ?? 0);

        $gross    = $quantity * $unitPrice;
        $discount = $gross * ($discPct / 100);
        $taxable  = $gross - $discount;
        $tax      = $taxable * ($taxPct / 100);
        $lineTotal = $taxable + $tax;

        return [
            'quantity'            => round($quantity, 2),
            'unit_price'          => round($unitPrice, 2),
            'tax_percentage'      => round($taxPct, 2),
            'discount_percentage' => round($discPct, 2),
            'gross'               => round($gross, 2),
            'discount'            => round($discount, 2),
            'taxable'             => round($taxable, 2),
            'tax'                 => round($tax, 2),
            'line_total'          => round($lineTotal, 2),
        ];
    }

    /**
     * Compute invoice-level totals from a collection of raw item arrays.
     *
     * @param  array<int,array>  $items
     * @return array{items:array<int,array>,subtotal:float,tax_amount:float,discount_amount:float,grand_total:float}
     */
    public function calculateInvoice(array $items): array
    {
        $subtotal = 0.0;   // sum of gross (qty * price) before discount/tax
        $taxAmount = 0.0;
        $discountAmount = 0.0;
        $grandTotal = 0.0;
        $computed = [];

        foreach ($items as $item) {
            $line = $this->calculateLine($item);

            $subtotal       += $line['gross'];
            $discountAmount += $line['discount'];
            $taxAmount      += $line['tax'];
            $grandTotal     += $line['line_total'];

            $computed[] = $line;
        }

        return [
            'items'           => $computed,
            'subtotal'        => round($subtotal, 2),
            'tax_amount'      => round($taxAmount, 2),
            'discount_amount' => round($discountAmount, 2),
            'grand_total'     => round($grandTotal, 2),
        ];
    }
}
