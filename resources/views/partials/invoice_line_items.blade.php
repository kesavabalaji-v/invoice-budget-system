{{--
    Shared dynamic line-item editor for Sales & Purchase invoice forms.
    Expects: $products (collection), optional $invoice (with loaded items).
    Posts items[] arrays: product_id, quantity, unit_price, tax_percentage, discount_percentage.
    Server recomputes all totals authoritatively via InvoiceCalculationService.
--}}
@php $cur = config('app.currency_symbol','₹'); @endphp

<div class="card border mt-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Line Items</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addRowBtn"><i class="bi bi-plus-lg"></i> Add Item</button>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0" id="itemsTable">
            <thead class="table-light">
                <tr>
                    <th style="min-width:200px">Product</th>
                    <th style="width:90px" class="text-end">Qty</th>
                    <th style="width:120px" class="text-end">Unit Price</th>
                    <th style="width:90px" class="text-end">Tax %</th>
                    <th style="width:90px" class="text-end">Disc %</th>
                    <th style="width:130px" class="text-end">Line Total</th>
                    <th style="width:40px"></th>
                </tr>
            </thead>
            <tbody id="itemsBody"></tbody>
        </table>
    </div>
</div>

@error('items')<div class="text-danger small mt-2">{{ $message }}</div>@enderror

<div class="row justify-content-end mt-3">
    <div class="col-md-4">
        <table class="table table-sm">
            <tr><td class="text-muted">Subtotal</td><td class="text-end" id="sumSubtotal">{{ $cur }}0.00</td></tr>
            <tr><td class="text-muted">Discount</td><td class="text-end" id="sumDiscount">{{ $cur }}0.00</td></tr>
            <tr><td class="text-muted">Tax</td><td class="text-end" id="sumTax">{{ $cur }}0.00</td></tr>
            <tr class="fw-bold border-top"><td>Grand Total</td><td class="text-end" id="sumGrand">{{ $cur }}0.00</td></tr>
        </table>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const CUR = @json($cur);
    const PRODUCTS = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (float) $p->price, 'tax' => (float) $p->tax_percentage])->values());
    const EXISTING = @json(isset($invoice) ? $invoice->items->map(fn($it) => ['product_id' => $it->product_id, 'quantity' => (float) $it->quantity, 'unit_price' => (float) $it->unit_price, 'tax_percentage' => (float) $it->tax_percentage, 'discount_percentage' => (float) $it->discount_percentage])->values() : []);

    const body = document.getElementById('itemsBody');
    let idx = 0;

    function money(n) { return CUR + Number(n || 0).toFixed(2); }

    function productOptions(selectedId) {
        let html = '<option value="">— Select —</option>';
        PRODUCTS.forEach(p => {
            html += `<option value="${p.id}" data-price="${p.price}" data-tax="${p.tax}" ${p.id == selectedId ? 'selected' : ''}>${p.name}</option>`;
        });
        return html;
    }

    function addRow(data) {
        data = data || {};
        const i = idx++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${i}][product_id]" class="form-select form-select-sm prod" required>${productOptions(data.product_id)}</select>
            </td>
            <td><input type="number" step="0.01" min="0.01" name="items[${i}][quantity]" class="form-control form-control-sm text-end qty" value="${data.quantity ?? 1}" required></td>
            <td><input type="number" step="0.01" min="0" name="items[${i}][unit_price]" class="form-control form-control-sm text-end price" value="${data.unit_price ?? 0}" required></td>
            <td><input type="number" step="0.01" min="0" max="100" name="items[${i}][tax_percentage]" class="form-control form-control-sm text-end tax" value="${data.tax_percentage ?? 0}"></td>
            <td><input type="number" step="0.01" min="0" max="100" name="items[${i}][discount_percentage]" class="form-control form-control-sm text-end disc" value="${data.discount_percentage ?? 0}"></td>
            <td class="text-end lineTotal">${CUR}0.00</td>
            <td><button type="button" class="btn btn-sm btn-light text-danger removeRow"><i class="bi bi-x-lg"></i></button></td>`;
        body.appendChild(tr);
        recalcRow(tr);
    }

    function recalcRow(tr) {
        const qty = parseFloat(tr.querySelector('.qty').value) || 0;
        const price = parseFloat(tr.querySelector('.price').value) || 0;
        const tax = parseFloat(tr.querySelector('.tax').value) || 0;
        const disc = parseFloat(tr.querySelector('.disc').value) || 0;
        const gross = qty * price;
        const discountAmt = gross * disc / 100;
        const taxable = gross - discountAmt;
        const taxAmt = taxable * tax / 100;
        const lineTotal = taxable + taxAmt;
        tr.querySelector('.lineTotal').textContent = money(lineTotal);
        tr._calc = { gross, discountAmt, taxAmt, lineTotal };
        recalcTotals();
    }

    function recalcTotals() {
        let sub = 0, disc = 0, tax = 0, grand = 0;
        body.querySelectorAll('tr').forEach(tr => {
            if (!tr._calc) return;
            sub += tr._calc.gross;
            disc += tr._calc.discountAmt;
            tax += tr._calc.taxAmt;
            grand += tr._calc.lineTotal;
        });
        document.getElementById('sumSubtotal').textContent = money(sub);
        document.getElementById('sumDiscount').textContent = money(disc);
        document.getElementById('sumTax').textContent = money(tax);
        document.getElementById('sumGrand').textContent = money(grand);
    }

    body.addEventListener('input', e => {
        if (e.target.matches('.qty,.price,.tax,.disc')) recalcRow(e.target.closest('tr'));
    });
    body.addEventListener('change', e => {
        if (e.target.matches('.prod')) {
            const opt = e.target.selectedOptions[0];
            const tr = e.target.closest('tr');
            if (opt && opt.dataset.price !== undefined) {
                tr.querySelector('.price').value = opt.dataset.price;
                tr.querySelector('.tax').value = opt.dataset.tax;
            }
            recalcRow(tr);
        }
    });
    body.addEventListener('click', e => {
        if (e.target.closest('.removeRow')) {
            e.target.closest('tr').remove();
            recalcTotals();
        }
    });
    document.getElementById('addRowBtn').addEventListener('click', () => addRow());

    // Initialise: existing rows (edit) or one blank row (create).
    if (EXISTING.length) { EXISTING.forEach(addRow); } else { addRow(); }
})();
</script>
@endpush
