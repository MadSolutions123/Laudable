
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create GRN | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f8;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            white-space: nowrap;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .qty-input {
            min-width: 85px;
        }

        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
        }

        .invalid-quantity {
            border-color: #dc3545 !important;
            background: #fff3f3;
        }
    </style>
</head>

<body>

<x-app-navigation>
<div class="container-fluid px-3 px-lg-5 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Create Goods Receipt</h2>
            <p class="text-muted mb-0">Receive goods against an existing Purchase Order</p>
        </div>

        <a href="{{ route('goods-receipts.index') }}"
           class="btn btn-outline-secondary">
            Back to GRN List
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">1. Select Purchase Order</h5>

            <form method="GET"
                  action="{{ route('goods-receipts.create') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-8">
                        <label class="form-label">Purchase Order</label>

                        <select name="purchase_order_id"
                                class="form-select"
                                required>
                            <option value="">-- Select PO --</option>

                            @foreach($orders as $order)
                                <option value="{{ $order->id }}"
                                    @selected(
                                        (string) request('purchase_order_id')
                                        === (string) $order->id
                                    )>
                                    {{ $order->po_no }}
                                    — {{ $order->vendor?->name }}
                                    ({{ $order->status }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark w-100">
                            Load Purchase Order
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    @if($selectedOrder)

        <form method="POST"
              action="{{ route('goods-receipts.store') }}"
              id="grnForm">

            @csrf

            <input type="hidden"
                   name="purchase_order_id"
                   value="{{ $selectedOrder->id }}">

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">2. Receiving Information</h5>

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">PO Number</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $selectedOrder->po_no }}"
                                   readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Vendor</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $selectedOrder->vendor?->name }}"
                                   readonly>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Receipt Date *</label>
                            <input type="date"
                                   name="receipt_date"
                                   class="form-control"
                                   value="{{ old('receipt_date', date('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Delivery Challan No.</label>
                            <input type="text"
                                   name="delivery_challan_no"
                                   class="form-control"
                                   value="{{ old('delivery_challan_no') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Received By</label>
                            <input type="text"
                                   name="received_by"
                                   class="form-control"
                                   value="{{ old('received_by') }}">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">General Remarks</label>
                            <input type="text"
                                   name="remarks"
                                   class="form-control"
                                   value="{{ old('remarks') }}">
                        </div>

                    </div>

                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">3. Receive Items</h5>

                    <p class="text-muted small mb-3">
                        Enter the quantities received in this delivery.
                        Accepted + Faulty must equal Received Now.
                        Leave Received Now as 0 for items not delivered.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle"
                               id="receivingTable">

                            <thead class="table-light">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Ordered</th>
                                    <th>Previously Received</th>
                                    <th>Outstanding</th>
                                    <th>Received Now</th>
                                    <th>Accepted</th>
                                    <th>Faulty</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>

                            <tbody>

                            @foreach($selectedOrder->items as $index => $poItem)

                                @php
                                    $previous = $poItem
                                        ->goodsReceiptItems
                                        ->sum('received_qty');

                                    $outstanding = max(
                                        0,
                                        $poItem->quantity - $previous
                                    );
                                @endphp

                                <tr class="receiving-row"
                                    data-outstanding="{{ $outstanding }}">

                                    <td>
                                        <strong>
                                            {{ $poItem->item?->item_code }}
                                        </strong>

                                        <input type="hidden"
                                               name="items[{{ $index }}][purchase_order_item_id]"
                                               value="{{ $poItem->id }}">
                                    </td>

                                    <td>
                                        {{ $poItem->item?->description }}
                                    </td>

                                    <td>{{ $poItem->quantity }}</td>

                                    <td>{{ $previous }}</td>

                                    <td class="fw-bold text-primary">
                                        {{ $outstanding }}
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][received_qty]"
                                               class="form-control form-control-sm qty-input received-input"
                                               min="0"
                                               max="{{ $outstanding }}"
                                               step="1"
                                               value="{{ old('items.'.$index.'.received_qty', 0) }}"
                                               @readonly($outstanding == 0)>
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][accepted_qty]"
                                               class="form-control form-control-sm qty-input accepted-input"
                                               min="0"
                                               max="{{ $outstanding }}"
                                               step="1"
                                               value="{{ old('items.'.$index.'.accepted_qty', 0) }}"
                                               @readonly($outstanding == 0)>
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="items[{{ $index }}][faulty_qty]"
                                               class="form-control form-control-sm qty-input faulty-input"
                                               min="0"
                                               max="{{ $outstanding }}"
                                               step="1"
                                               value="{{ old('items.'.$index.'.faulty_qty', 0) }}"
                                               @readonly($outstanding == 0)>
                                    </td>

                                    <td>
                                        <input type="text"
                                               name="items[{{ $index }}][remarks]"
                                               class="form-control form-control-sm"
                                               placeholder="Optional"
                                               value="{{ old('items.'.$index.'.remarks') }}"
                                               @readonly($outstanding == 0)>
                                    </td>

                                </tr>

                            @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="row g-3 mt-3">

                        <div class="col-md-4">
                            <div class="summary-box">
                                <small class="text-muted">Total Received Now</small>
                                <h4 id="totalReceived" class="mb-0">0</h4>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="summary-box">
                                <small class="text-muted">Total Accepted</small>
                                <h4 id="totalAccepted" class="mb-0 text-success">0</h4>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="summary-box">
                                <small class="text-muted">Total Faulty</small>
                                <h4 id="totalFaulty" class="mb-0 text-danger">0</h4>
                            </div>
                        </div>

                    </div>

                    <div id="quantityWarning"
                         class="alert alert-danger mt-3 d-none">
                        Check the quantities. Received must equal
                        Accepted + Faulty and must not exceed Outstanding.
                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-5">

                <a href="{{ route('goods-receipts.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>

                <button type="submit"
                        id="saveGrnBtn"
                        class="btn btn-success px-5">
                    Save Goods Receipt
                </button>

            </div>

        </form>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('grnForm');

    if (!form) return;

    const rows = document.querySelectorAll('.receiving-row');

    const saveButton = document.getElementById('saveGrnBtn');
    const warning = document.getElementById('quantityWarning');

    function getQty(input) {
        const value = Number(input.value);

        return Number.isFinite(value) ? value : 0;
    }

    function validateQuantities() {

        let totalReceived = 0;
        let totalAccepted = 0;
        let totalFaulty = 0;

        let valid = true;

        rows.forEach(function (row) {

            const outstanding = Number(row.dataset.outstanding);

            const receivedInput = row.querySelector('.received-input');
            const acceptedInput = row.querySelector('.accepted-input');
            const faultyInput = row.querySelector('.faulty-input');

            const received = getQty(receivedInput);
            const accepted = getQty(acceptedInput);
            const faulty = getQty(faultyInput);

            const rowValid =
                Number.isInteger(received) &&
                Number.isInteger(accepted) &&
                Number.isInteger(faulty) &&
                received >= 0 &&
                accepted >= 0 &&
                faulty >= 0 &&
                received <= outstanding &&
                received === accepted + faulty;

            [receivedInput, acceptedInput, faultyInput].forEach(function (input) {
                input.classList.toggle('invalid-quantity', !rowValid);
            });

            if (!rowValid) valid = false;

            totalReceived += received;
            totalAccepted += accepted;
            totalFaulty += faulty;
        });

        document.getElementById('totalReceived').textContent = totalReceived;
        document.getElementById('totalAccepted').textContent = totalAccepted;
        document.getElementById('totalFaulty').textContent = totalFaulty;

        const canSave = valid && totalReceived > 0;

        saveButton.disabled = !canSave;
        warning.classList.toggle('d-none', valid);

        return canSave;
    }

    rows.forEach(function (row) {
        row.querySelectorAll('input[type="number"]').forEach(function (input) {
            input.addEventListener('input', validateQuantities);
        });
    });

    form.addEventListener('submit', function (event) {
        if (!validateQuantities()) {
            event.preventDefault();
        }
    });

    validateQuantities();
});
</script>

</x-app-navigation>
</body>
</html>
