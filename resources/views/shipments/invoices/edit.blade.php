@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>
                @switch($invoice->invoice_type)
                    @case('performa') Performa Invoice @break
                    @case('bank') Bank Invoice @break
                    @case('customer') Customer Invoice @break
                    @default Invoice
                @endswitch
            </h2>
            <h5 class="text-muted">{{ $shipment->shipment_no }}</h5>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('shipments.invoices.print', [$shipment->id, $invoice->id]) }}"
               target="_blank" class="btn btn-outline-primary">Print Preview</a>
            <a href="{{ route('shipments.invoices.index', $shipment->id) }}"
               class="btn btn-outline-secondary">Back to Invoices</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <form method="POST" action="{{ route('shipments.invoices.update', [$shipment->id, $invoice->id]) }}">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-header"><strong>Invoice Details</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Invoice No.</label>
                        <input type="text" name="invoice_no" class="form-control" value="{{ old('invoice_no', $invoice->invoice_no) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">F.I.No.</label>
                        <input type="text" name="fi_no" class="form-control"
                               value="{{ old('fi_no', $invoice->fi_no) }}"
                               placeholder="Enter F.I.No.">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Invoice Date</label>
                        <input type="date" name="invoice_date" class="form-control" value="{{ old('invoice_date', $invoice->invoice_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Currency</label>
                        <input type="text" name="currency" class="form-control" value="{{ old('currency', $invoice->currency ?? 'USD') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $invoice->customer_name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Destination</label>
                        <input type="text" name="destination" class="form-control" value="{{ old('destination', $invoice->destination) }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Customer Address</label>
                        <textarea name="customer_address" class="form-control" rows="2">{{ old('customer_address', $invoice->customer_address) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">AWB No.</label>
                        <input type="text" name="awb_no" class="form-control" value="{{ old('awb_no', $invoice->awb_no) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">AWB Date</label>
                        <input type="date" name="awb_date" class="form-control" value="{{ old('awb_date', $invoice->awb_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payment Terms</label>
                        <textarea name="payment_terms" class="form-control" rows="2">{{ old('payment_terms', $invoice->payment_terms) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $invoice->remarks) }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Additional Info</label>
                        <textarea name="additional_info" class="form-control" rows="2" placeholder="Enter information to display in the invoice">{{ old('additional_info', $invoice->additional_info) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <strong>Category Summary</strong>
                <span class="text-muted ms-2">One invoice row per category. Quantities come from the Packing List.</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="invoiceItems">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:380px">Description</th>
                                <th class="text-end" style="min-width:110px">Total Pcs</th>
                                <th class="text-end" style="min-width:140px">Each USD</th>
                                <th class="text-end" style="min-width:150px">Total (USD)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoice->items as $line)
                                <tr>
                                    <td>
                                        <strong>{{ strtoupper($line->category) }}</strong>
                                        @if($line->product_code)
                                            <div class="mt-1" style="white-space:pre-line">{{ $line->product_code }}</div>
                                        @endif
                                        @if($line->lot_no)
                                            <div class="mt-1"><strong>LOT NO:</strong> {{ $line->lot_no }}</div>
                                        @endif
                                        @if($line->description)
                                            <div class="mt-1 text-muted" style="white-space:pre-line">{{ $line->description }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end quantity-cell">{{ number_format((float)$line->quantity, 0) }}</td>
                                    <td>
                                        <input type="number" name="unit_price[{{ $line->id }}]"
                                               class="form-control price-input text-end" min="0" step="0.000001"
                                               value="{{ old('unit_price.'.$line->id, number_format((float)$line->unit_price, 6, '.', '')) }}" required>
                                    </td>
                                    <td class="text-end line-total">{{ number_format((float)$line->line_total, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No category summary lines found. Generate invoices from the saved Packing List.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-light">
                            <tr><th colspan="3" class="text-end">TOTAL VALUE C &amp; F BY AIR</th><th class="text-end" id="grandTotal">0.00</th></tr>
                        </tfoot>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <a href="{{ route('shipments.invoices.index', $shipment->id) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-lg">Save Invoice</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('invoiceItems');
    function calculateTotals() {
        let grandTotal = 0;
        table.querySelectorAll('tbody tr').forEach(function (row) {
            const quantityCell = row.querySelector('.quantity-cell');
            const priceInput = row.querySelector('.price-input');
            const totalCell = row.querySelector('.line-total');
            if (!quantityCell || !priceInput || !totalCell) return;
            const quantity = parseFloat(quantityCell.textContent.replace(/,/g, '')) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const lineTotal = quantity * price;
            totalCell.textContent = lineTotal.toFixed(2);
            grandTotal += lineTotal;
        });
        document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
    }
    table.addEventListener('input', function (event) {
        if (event.target.classList.contains('price-input')) calculateTotals();
    });
    calculateTotals();
});
</script>
@endsection
