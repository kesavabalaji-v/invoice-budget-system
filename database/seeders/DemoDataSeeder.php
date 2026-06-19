<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use App\Models\Supplier;
use App\Services\InvoiceCalculationService;
use App\Services\InvoiceNumberService;
use App\Services\PaymentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeds realistic demo data so the dashboard, reports and charts
 * render meaningfully on a fresh install.
 */
class DemoDataSeeder extends Seeder
{
    public function __construct(
        private readonly InvoiceCalculationService $calculator,
        private readonly InvoiceNumberService $numbers,
        private readonly PaymentService $payments,
    ) {
    }

    public function run(): void
    {
        $customers = collect([
            ['name' => 'Arjun Mehta', 'company_name' => 'Mehta Traders', 'email' => 'arjun@mehtatraders.in', 'phone' => '9840012345', 'gst_number' => '33ABCDE1234F1Z5'],
            ['name' => 'Priya Nair', 'company_name' => 'Coastal Retail', 'email' => 'priya@coastalretail.in', 'phone' => '9840023456', 'gst_number' => '33PQRSX6789K1Z2'],
            ['name' => 'Rahul Verma', 'company_name' => 'Verma Distributors', 'email' => 'rahul@vermadist.in', 'phone' => '9840034567', 'gst_number' => '33LMNOP4321Q1Z9'],
            ['name' => 'Sneha Iyer', 'company_name' => 'Iyer & Sons', 'email' => 'sneha@iyersons.in', 'phone' => '9840045678', 'gst_number' => null],
        ])->map(fn ($c) => Customer::create($c + ['address' => 'Chennai, Tamil Nadu', 'status' => 'active']));

        $suppliers = collect([
            ['name' => 'Global Imports', 'company_name' => 'Global Imports Pvt Ltd', 'email' => 'sales@globalimports.in', 'phone' => '9940011223', 'gst_number' => '33GLOBL1111A1Z0'],
            ['name' => 'Tech Wholesale', 'company_name' => 'Tech Wholesale Co', 'email' => 'orders@techwholesale.in', 'phone' => '9940022334', 'gst_number' => '33TECHW2222B1Z7'],
            ['name' => 'Prime Supplies', 'company_name' => 'Prime Supplies LLP', 'email' => 'hello@primesupplies.in', 'phone' => '9940033445', 'gst_number' => null],
        ])->map(fn ($s) => Supplier::create($s + ['address' => 'Bengaluru, Karnataka', 'status' => 'active']));

        $products = collect([
            ['name' => 'Wireless Mouse', 'sku' => 'WM-001', 'price' => 750.00, 'tax_percentage' => 18.00],
            ['name' => 'Mechanical Keyboard', 'sku' => 'KB-002', 'price' => 3200.00, 'tax_percentage' => 18.00],
            ['name' => '27" Monitor', 'sku' => 'MN-003', 'price' => 14500.00, 'tax_percentage' => 18.00],
            ['name' => 'USB-C Hub', 'sku' => 'HB-004', 'price' => 1899.00, 'tax_percentage' => 18.00],
            ['name' => 'Laptop Stand', 'sku' => 'LS-005', 'price' => 1299.00, 'tax_percentage' => 12.00],
            ['name' => 'Webcam 1080p', 'sku' => 'WC-006', 'price' => 2499.00, 'tax_percentage' => 18.00],
        ])->map(fn ($p) => Product::create($p + ['description' => $p['name'].' — demo stock item.', 'status' => 'active']));

        // Budgets for the current and previous two months.
        $methods = ['cash', 'bank_transfer', 'upi', 'card', 'cheque'];
        for ($m = 2; $m >= 0; $m--) {
            $date = Carbon::now()->subMonths($m);
            $budget = Budget::create([
                'name'          => $date->format('F').' Operating Budget',
                'month'         => (int) $date->month,
                'year'          => (int) $date->year,
                'budget_amount' => 150000,
                'notes'         => 'Auto-generated demo budget.',
            ]);

            foreach (['Office Rent' => 45000, 'Utilities' => 8500, 'Marketing' => 22000, 'Salaries' => 60000] as $name => $amount) {
                Expense::create([
                    'budget_id'    => $budget->id,
                    'name'         => $name,
                    'expense_date' => $date->copy()->day(min(15, $date->daysInMonth)),
                    'amount'       => $amount,
                    'notes'        => null,
                ]);
            }
        }

        // Sales invoices spread across the last 5 months.
        for ($i = 0; $i < 14; $i++) {
            $invoiceDate = Carbon::now()->subDays(random_int(0, 150));
            $customer = $customers->random();
            $items = $this->randomItems($products);
            $totals = $this->calculator->calculateInvoice($items);

            $invoice = SalesInvoice::create([
                'invoice_number'  => $this->numbers->forSales(),
                'customer_id'     => $customer->id,
                'invoice_date'    => $invoiceDate,
                'due_date'        => $invoiceDate->copy()->addDays(30),
                'subtotal'        => $totals['subtotal'],
                'tax_amount'      => $totals['tax_amount'],
                'discount_amount' => $totals['discount_amount'],
                'grand_total'     => $totals['grand_total'],
                'paid_amount'     => 0,
                'status'          => 'pending',
                'notes'           => null,
            ]);

            foreach ($items as $idx => $raw) {
                $line = $totals['items'][$idx];
                $invoice->items()->create([
                    'product_id'          => $raw['product_id'],
                    'quantity'            => $line['quantity'],
                    'unit_price'          => $line['unit_price'],
                    'tax_percentage'      => $line['tax_percentage'],
                    'discount_percentage' => $line['discount_percentage'],
                    'line_total'          => $line['line_total'],
                ]);
            }

            $this->maybePay($invoice, $methods);
        }

        // Purchase invoices.
        for ($i = 0; $i < 10; $i++) {
            $invoiceDate = Carbon::now()->subDays(random_int(0, 150));
            $supplier = $suppliers->random();
            $items = $this->randomItems($products);
            $totals = $this->calculator->calculateInvoice($items);

            $invoice = PurchaseInvoice::create([
                'invoice_number'  => $this->numbers->forPurchase(),
                'supplier_id'     => $supplier->id,
                'invoice_date'    => $invoiceDate,
                'due_date'        => $invoiceDate->copy()->addDays(30),
                'subtotal'        => $totals['subtotal'],
                'tax_amount'      => $totals['tax_amount'],
                'discount_amount' => $totals['discount_amount'],
                'grand_total'     => $totals['grand_total'],
                'paid_amount'     => 0,
                'status'          => 'pending',
                'notes'           => null,
            ]);

            foreach ($items as $idx => $raw) {
                $line = $totals['items'][$idx];
                $invoice->items()->create([
                    'product_id'          => $raw['product_id'],
                    'quantity'            => $line['quantity'],
                    'unit_price'          => $line['unit_price'],
                    'tax_percentage'      => $line['tax_percentage'],
                    'discount_percentage' => $line['discount_percentage'],
                    'line_total'          => $line['line_total'],
                ]);
            }

            $this->maybePay($invoice, $methods);
        }
    }

    /** Build 1–4 random line items referencing seeded products. */
    private function randomItems($products): array
    {
        return $products->random(random_int(1, 4))->map(fn ($p) => [
            'product_id'          => $p->id,
            'quantity'            => random_int(1, 8),
            'unit_price'          => (float) $p->price,
            'tax_percentage'      => (float) $p->tax_percentage,
            'discount_percentage' => collect([0, 0, 5, 10])->random(),
        ])->values()->all();
    }

    /** Randomly record a full, partial, or no payment to vary invoice statuses. */
    private function maybePay($invoice, array $methods): void
    {
        $roll = random_int(1, 3);
        $total = (float) $invoice->grand_total;

        if ($roll === 1) {
            $this->payments->syncInvoiceStatus($invoice); // leave unpaid
            return;
        }

        $amount = $roll === 2 ? round($total, 2) : round($total * 0.4, 2);

        $this->payments->record($invoice, [
            'amount'           => $amount,
            'payment_date'     => $invoice->invoice_date->copy()->addDays(random_int(1, 20)),
            'payment_method'   => $methods[array_rand($methods)],
            'reference_number' => 'REF'.random_int(10000, 99999),
            'notes'            => null,
        ]);
    }
}
