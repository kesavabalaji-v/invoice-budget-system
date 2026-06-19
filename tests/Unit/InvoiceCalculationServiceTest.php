<?php

namespace Tests\Unit;

use App\Services\InvoiceCalculationService;
use PHPUnit\Framework\TestCase;

class InvoiceCalculationServiceTest extends TestCase
{
    private InvoiceCalculationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new InvoiceCalculationService();
    }

    public function test_single_line_applies_discount_then_tax(): void
    {
        // 2 x 1000 = 2000 gross; 10% discount = 200; taxable 1800; 18% tax = 324; total 2124.
        $line = $this->service->calculateLine([
            'quantity' => 2,
            'unit_price' => 1000,
            'tax_percentage' => 18,
            'discount_percentage' => 10,
        ]);

        $this->assertSame(2000.0, $line['gross']);
        $this->assertSame(200.0, $line['discount']);
        $this->assertSame(1800.0, $line['taxable']);
        $this->assertSame(324.0, $line['tax']);
        $this->assertSame(2124.0, $line['line_total']);
    }

    public function test_invoice_totals_aggregate_all_lines(): void
    {
        $totals = $this->service->calculateInvoice([
            ['quantity' => 1, 'unit_price' => 500, 'tax_percentage' => 0, 'discount_percentage' => 0],
            ['quantity' => 2, 'unit_price' => 1000, 'tax_percentage' => 18, 'discount_percentage' => 10],
        ]);

        $this->assertSame(2500.0, $totals['subtotal']);      // 500 + 2000
        $this->assertSame(200.0, $totals['discount_amount']); // 0 + 200
        $this->assertSame(324.0, $totals['tax_amount']);      // 0 + 324
        $this->assertSame(2624.0, $totals['grand_total']);    // 500 + 2124
        $this->assertCount(2, $totals['items']);
    }

    public function test_zero_quantity_produces_zero_totals(): void
    {
        $totals = $this->service->calculateInvoice([
            ['quantity' => 0, 'unit_price' => 1000, 'tax_percentage' => 18, 'discount_percentage' => 5],
        ]);

        $this->assertSame(0.0, $totals['grand_total']);
    }
}
