@extends('layouts.app')

@section('content')

<style>
    #packingTable,
    #packingTable th,
    #packingTable td,
    #packingTable input,
    #packingTable select {
        font-size: 12px;
    }
</style>

<div class="container-fluid py-4">

    <div class="mb-4">
        <div class="mb-3">
            <h2>{{ $shipment->packing_list_name ?: ($shipment->parent_shipment_id ? 'Customer Packing List' : 'Packing List') }}</h2>
            <h5 class="text-muted mb-0">{{ $shipment->shipment_no }}</h5>
        </div>

        <div class="p-3 border rounded bg-light">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">
                    Back to Shipments
                </a>

                @if($shipment->status === 'draft')
                    <form method="POST" action="{{ route('shipments.complete', $shipment->id) }}"
                          class="m-0"
                          onsubmit="return confirm('Mark this Packing List as complete? You will no longer be able to edit it.');">
                        @csrf
                        <button type="submit" class="btn btn-success">Mark Complete</button>
                    </form>
                @else
                    <span class="badge bg-success px-3 py-2">COMPLETED</span>
                @endif

                <form method="POST" action="{{ route('shipments.packing-list.rename', $shipment->id) }}" class="d-flex flex-wrap align-items-center gap-2 m-0">
                    @csrf
                    <input type="text" name="packing_list_name" class="form-control"
                           value="{{ old('packing_list_name', $shipment->packing_list_name ?: ($shipment->parent_shipment_id ? 'Customer Packing List' : 'Packing List')) }}"
                           maxlength="150" required style="width:220px;max-width:100%" aria-label="Packing List name">
                    <button type="submit" class="btn btn-outline-primary">Rename</button>
                </form>

                @if(!$shipment->parent_shipment_id && !$shipment->customerCopy()->exists())
                    <form method="POST" action="{{ route('shipments.packing-list.customer-copy', $shipment->id) }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-success">Create Customer Packing List Copy</button>
                    </form>
                @elseif($shipment->parent_shipment_id)
                    <span class="badge bg-info text-dark px-3 py-2">Separate Customer Copy</span>
                @else
                    <a href="{{ route('shipments.edit', $shipment->customerCopy()->first()->id) }}" class="btn btn-outline-success">
                        Open Customer Packing List
                    </a>
                @endif
            </div>

            <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mt-3 pt-3 border-top">
                <a href="{{ route('shipments.packing-list.print', $shipment->id) }}"
                   target="_blank" id="printPackingList"
                   class="btn btn-outline-primary {{ $shipment->items->isEmpty() ? 'disabled' : '' }}"
                   aria-disabled="{{ $shipment->items->isEmpty() ? 'true' : 'false' }}"
                   style="{{ $shipment->items->isEmpty() ? 'pointer-events:none;opacity:.55;' : '' }}">
                    Print
                </a>

                <button type="submit" form="packingListForm" class="btn btn-primary" {{ $shipment->status !== 'draft' ? 'disabled' : '' }}>
                    Save Packing List
                </button>

                @if($shipment->invoices()->exists())
                    <a href="{{ route('shipments.invoices.index', $shipment->id) }}" class="btn btn-primary">
                        <i class="bi bi-eye"></i> View Invoices
                    </a>
                @elseif($shipment->items->count() > 0)
                    <form method="POST" action="{{ route('shipments.invoices.generate', $shipment->id) }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-receipt"></i> Make Invoice
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-secondary" disabled>Save Packing List First</button>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <strong>Shipment:</strong> {{ $shipment->shipment_no }}
                </div>
                <div class="col-md-4">
                    <strong>Status:</strong> {{ strtoupper($shipment->status) }}
                </div>
                <div class="col-md-4">
                    <strong>Maximum rows per printed page:</strong> 20
                </div>
            </div>
        </div>
    </div>

    <form id="packingListForm" method="POST" action="{{ route('shipments.items.store', $shipment->id) }}">
        @csrf

        <div class="card mb-3">
            <div class="card-header">
                <strong>Packing List Details</strong>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Lot No. (applies to all products)</label>
                        <input type="text" name="lot_no" class="form-control"
                               value="{{ old('lot_no', $shipment->items->first()?->lot_no) }}"
                               placeholder="Enter shipment lot number">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Invoice No.</label>
                        <input type="text" name="invoice_no" class="form-control"
                               value="{{ old('invoice_no', $shipment->invoice_no) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Invoice Date</label>
                        <input type="date" name="invoice_date" class="form-control"
                               value="{{ old('invoice_date', $shipment->invoice_date?->format('Y-m-d') ?? $shipment->invoice_date) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Destination</label>
                        <input type="text" name="destination" class="form-control"
                               value="{{ old('destination', $shipment->destination) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">AWB No.</label>
                        <input type="text" name="awb_no" class="form-control"
                               value="{{ old('awb_no', $shipment->awb_no) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">AWB Date</label>
                        <input type="date" name="awb_date" class="form-control"
                               value="{{ old('awb_date', $shipment->awb_date?->format('Y-m-d') ?? $shipment->awb_date) }}">
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Packing List Products</strong>
                <button type="button" class="btn btn-success btn-sm" id="addRow">
                    + Add Product
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle" id="packingTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:120px">Lot No.</th>
                                <th style="min-width:220px">Product / Model No.</th>
                                <th style="min-width:90px">Qty</th>
                                <th style="min-width:140px">Category</th>
                                <th style="min-width:240px">Description</th>
                                <th style="min-width:120px">Carton No.</th>
                                <th style="min-width:120px">Total Cartons</th>
                                <th style="width:70px">Add</th>
                                <th>Remove</th>
                            </tr>
                        </thead>

                        <tbody id="packingRows">
                            @forelse($shipment->items as $line)
                            <tr>
                                <td><input type="text" class="form-control lot-display" value="{{ $line->lot_no }}" readonly></td>
                                <td>
                                    <select name="item_id[]" class="form-select product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($items as $product)
                                            <option value="{{ $product->id }}"
                                                data-category="{{ $product->category }}"
                                                data-description="{{ $product->description }}"
                                                {{ $line->item_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->item_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" step="1" value="{{ (int) $line->quantity }}" required></td>
                                <td><input type="text" class="form-control category-field" value="{{ $line->category }}" readonly></td>
                                <td><input type="text" name="description[]" class="form-control description-field" value="{{ $line->description }}"></td>
                                <td><input type="text" name="carton_no[]" class="form-control" value="{{ $line->carton_no }}"></td>
                                <td><input type="number" name="total_cartons[]" class="form-control" min="0" step="0.01" value="{{ $line->total_cartons }}"></td>
                                <td><button type="button" class="btn btn-success btn-sm insert-row" title="Add a row below this row">+</button></td>
                                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
                            </tr>
                            @empty
                            <tr>
                                <td><input type="text" class="form-control lot-display" readonly></td>
                                <td>
                                    <select name="item_id[]" class="form-select product-select" required>
                                        <option value="">Select Product</option>
                                        @foreach($items as $product)
                                            <option value="{{ $product->id }}"
                                                data-category="{{ $product->category }}"
                                                data-description="{{ $product->description }}">
                                                {{ $product->item_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" step="1" required></td>
                                <td><input type="text" class="form-control category-field" readonly></td>
                                <td><input type="text" name="description[]" class="form-control description-field"></td>
                                <td><input type="text" name="carton_no[]" class="form-control"></td>
                                <td><input type="number" name="total_cartons[]" class="form-control" min="0" step="0.01"></td>
                                <td><button type="button" class="btn btn-success btn-sm insert-row" title="Add a row below this row">+</button></td>
                                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <strong>Total product rows:</strong> <span id="rowCount">0</span>
                        <span class="mx-2">|</span>
                        <strong>Printed pages:</strong> <span id="pageCount">1</span>
                    </div>
                    <button type="button" class="btn btn-success" id="addRowBottom">
                        + Add Another Product
                    </button>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    Each printed Packing List page will contain a maximum of 20 product rows.
                    Page subtotals and individual page printing will be implemented in the print layout.
                </div>
            </div>


        </div>
    </form>


</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rows = document.getElementById('packingRows');
    const productOptions = `
        <option value="">Select Product</option>
        @foreach($items as $product)
            <option value="{{ $product->id }}"
                data-category="{{ addslashes($product->category) }}"
                data-description="{{ addslashes($product->description) }}">
                {{ $product->item_code }}
            </option>
        @endforeach
    `;

    const lotHeaderInput = document.querySelector('input[name="lot_no"]');
    const printButton = document.getElementById('printPackingList');

    function setPrintEnabled(enabled) {
        if (!printButton) return;
        printButton.classList.toggle('disabled', !enabled);
        printButton.setAttribute('aria-disabled', enabled ? 'false' : 'true');
        printButton.style.pointerEvents = enabled ? 'auto' : 'none';
        printButton.style.opacity = enabled ? '1' : '.55';
    }

    function markPackingListChanged() {
        setPrintEnabled(false);
    }

    function syncLotNumber() {
        const lotNumber = lotHeaderInput ? lotHeaderInput.value : '';
        rows.querySelectorAll('.lot-display').forEach(function (field) {
            field.value = lotNumber;
        });
    }

    if (lotHeaderInput) {
        lotHeaderInput.addEventListener('input', function () {
            syncLotNumber();
            markPackingListChanged();
        });
    }

    // Any edit means the current saved printout is out of date.
    rows.addEventListener('input', markPackingListChanged);
    rows.addEventListener('change', markPackingListChanged);

    const packingForm = document.querySelector('form[action="{{ route('shipments.items.store', $shipment->id) }}"]');
    if (packingForm) {
        packingForm.addEventListener('submit', function () {
            setPrintEnabled(false);
        });
    }

    function updateCounts() {
        syncLotNumber();
        const count = rows.querySelectorAll('tr').length;
        document.getElementById('rowCount').textContent = count;
        document.getElementById('pageCount').textContent = Math.max(1, Math.ceil(count / 20));
    }

    function addRow(afterRow = null) {
        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td><input type="text" class="form-control lot-display" readonly></td>
            <td><select name="item_id[]" class="form-select product-select" required>${productOptions}</select></td>
            <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" step="1" required></td>
            <td><input type="text" class="form-control category-field" readonly></td>
            <td><input type="text" name="description[]" class="form-control description-field"></td>
            <td><input type="text" name="carton_no[]" class="form-control"></td>
            <td><input type="number" name="total_cartons[]" class="form-control" min="0" step="0.01"></td>
            <td><button type="button" class="btn btn-success btn-sm insert-row" title="Add a row below this row">+</button></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
        `;

        if (afterRow && afterRow.parentNode === rows) {
            afterRow.insertAdjacentElement('afterend', tr);
        } else {
            rows.appendChild(tr);
        }
        updateCounts();
        markPackingListChanged();
    }

    document.getElementById('addRow').addEventListener('click', addRow);
    document.getElementById('addRowBottom').addEventListener('click', addRow);

    rows.addEventListener('change', function(e) {
        if (e.target.classList.contains('product-select')) {
            const option = e.target.selectedOptions[0];
            const tr = e.target.closest('tr');

            tr.querySelector('.category-field').value = option.dataset.category || '';
            tr.querySelector('.description-field').value = option.dataset.description || '';
        }
    });

    rows.addEventListener('click', function(e) {
        if (e.target.classList.contains('insert-row')) {
            addRow(e.target.closest('tr'));
            return;
        }

        if (e.target.classList.contains('remove-row')) {
            if (rows.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
                updateCounts();
                markPackingListChanged();
            } else {
                alert('At least one row is required.');
            }
        }
    });

    updateCounts();
});
</script>
@endsection