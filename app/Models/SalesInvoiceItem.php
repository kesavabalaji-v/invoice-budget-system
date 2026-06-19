<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesInvoiceItem extends Model
{
    protected $fillable = [
        'sales_invoice_id', 'product_id', 'quantity', 'unit_price',
        'tax_percentage', 'discount_percentage', 'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity'            => 'decimal:2',
            'unit_price'          => 'decimal:2',
            'tax_percentage'      => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'line_total'          => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(SalesInvoice::class, 'sales_invoice_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
