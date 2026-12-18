<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Purchase Order | Laudable International</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .item-image-preview { width: 64px; height: 64px; object-fit: cover; display: none; border-radius: 6px; margin-top: 6px; }
        .ts-control { min-width: 170px; }
        .item-image-cell { min-width: 150px; }
    </style>
</head>
<body class="bg-light">
<x-app-navigation>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Create Purchase Order</h2>
            <p class="text-muted mb-0">Issue a new purchase order to a vendor.</p>
        </div>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form id="poForm" action="{{ route('purchase-orders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3"><h5 class="mb-0">Order Details</h5></div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PO Number *</label>
                        <input type="text" name="po_no" value="{{ old('po_no') }}" class="form-control" placeholder="e.g. PO-2026-001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vendor *</label>
                        <select name="vendor_id" class="form-select" required>
                            <option value="">Select Vendor</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Order Date *</label>
                        <input type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expected Delivery Date</label>
                        <input type="date" name="expected_delivery_date" value="{{ old('expected_delivery_date') }}" class="form-control">
                    </div>
                    <div class="col-12 mb-2">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes or instructions...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order Items</h5>
                <button type="button" id="addItemBtn" class="btn btn-sm btn-dark">+ Add Item</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Search Item Code</th><th>Item Name</th><th>Item Description</th>
                                <th>Image</th><th>Quantity</th><th>Rate</th><th>Amount</th><th></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                        <tfoot class="table-light">
                            <tr><th colspan="6" class="text-end">Grand Total:</th><th><span id="grandTotal">0.00</span></th><th></th></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            <button type="submit" class="btn btn-dark px-4">Save Purchase Order</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
<script>
const availableItems = {{ Illuminate\Support\Js::from(
    $items->map(fn ($item) => [
        'id' => $item->id,
        'code' => $item->item_code,
        'name' => $item->description,
    ])->values()->all()
) }};
const oldItems = @json(old('items', []));
const itemsBody = document.getElementById('itemsBody');
const grandTotal = document.getElementById('grandTotal');
let nextRowIndex = 0;

function addRow(data = {}) {
    const index = nextRowIndex++;
    const tr = document.createElement('tr');

    const itemTd = document.createElement('td');
    const select = document.createElement('select');
    select.name = `items[${index}][item_id]`;
    select.className = 'form-select item-select';
    select.required = true;
    select.add(new Option('Search code or name...', ''));
    availableItems.forEach(item => {
        const option = new Option(`${item.code} — ${item.name}`, item.id);
        select.add(option);
    });
    select.value = data.item_id ?? '';
    itemTd.appendChild(select);

    const nameTd = document.createElement('td');
    const itemName = document.createElement('input');
    itemName.type = 'text'; itemName.className = 'form-control item-name';
    itemName.placeholder = 'Item name'; itemName.readOnly = true;
    itemName.style.minWidth = '180px';
    nameTd.appendChild(itemName);

    const updateItemName = () => {
        const selected = availableItems.find(item => String(item.id) === select.value);
        itemName.value = selected ? selected.name : '';
    };
    select.addEventListener('change', updateItemName);

    const descriptionTd = document.createElement('td');
    const description = document.createElement('input');
    description.type = 'text'; description.name = `items[${index}][description]`;
    description.className = 'form-control'; description.placeholder = 'Enter description';
    description.required = true; description.maxLength = 2000;
    description.style.minWidth = '210px'; description.value = data.description ?? '';
    descriptionTd.appendChild(description);

    const imageTd = document.createElement('td');
    imageTd.className = 'item-image-cell';
    const imageInput = document.createElement('input');
    imageInput.type = 'file'; imageInput.name = `items[${index}][image]`;
    imageInput.className = 'form-control form-control-sm'; imageInput.accept = 'image/jpeg,image/png,image/webp';
    const preview = document.createElement('img');
    preview.className = 'item-image-preview'; preview.alt = 'Selected product image preview';
    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (!file) { preview.removeAttribute('src'); preview.style.display = 'none'; return; }
        if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            imageInput.value = ''; preview.style.display = 'none'; return;
        }
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
    imageTd.append(imageInput, preview);

    const qtyTd = document.createElement('td');
    const qty = document.createElement('input');
    qty.type = 'number'; qty.name = `items[${index}][quantity]`;
    qty.className = 'form-control qty-input'; qty.min = '1'; qty.step = '1';
    qty.required = true; qty.value = data.quantity ?? 1; qtyTd.appendChild(qty);

    const rateTd = document.createElement('td');
    const rate = document.createElement('input');
    rate.type = 'number'; rate.name = `items[${index}][rate]`;
    rate.className = 'form-control rate-input'; rate.min = '0'; rate.step = '0.01';
    rate.required = true; rate.value = data.rate ?? 0; rateTd.appendChild(rate);

    const amountTd = document.createElement('td');
    const amount = document.createElement('strong');
    amount.className = 'amount-cell'; amount.textContent = '0.00'; amountTd.appendChild(amount);

    const actionTd = document.createElement('td');
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button'; removeBtn.className = 'btn btn-sm btn-outline-danger';
    removeBtn.textContent = 'Remove'; actionTd.appendChild(removeBtn);

    tr.append(itemTd, nameTd, descriptionTd, imageTd, qtyTd, rateTd, amountTd, actionTd);
    itemsBody.appendChild(tr);
    updateItemName();

    if (window.TomSelect) {
        new TomSelect(select, {
            create: false,
            allowEmptyOption: true,
            maxOptions: 500,
            searchField: ['text'],
            placeholder: 'Search item code or name...',
        });
    }

    qty.addEventListener('input', calculateTotals);
    rate.addEventListener('input', calculateTotals);
    removeBtn.addEventListener('click', () => {
        if (itemsBody.rows.length <= 1) { alert('At least one item is required.'); return; }
        tr.querySelectorAll('input[type="file"]').forEach(input => input.value = '');
        tr.remove(); calculateTotals();
    });
    calculateTotals();
}

function calculateTotals() {
    let total = 0;
    itemsBody.querySelectorAll('tr').forEach(row => {
        const qty = Number(row.querySelector('.qty-input').value) || 0;
        const rate = Number(row.querySelector('.rate-input').value) || 0;
        const amount = qty * rate;
        row.querySelector('.amount-cell').textContent = amount.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
        total += amount;
    });
    grandTotal.textContent = total.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
}

document.getElementById('addItemBtn').addEventListener('click', () => addRow());
if (Array.isArray(oldItems) && oldItems.length) oldItems.forEach(item => addRow(item));
else addRow();
</script>
</x-app-navigation>
</body>
</html>
