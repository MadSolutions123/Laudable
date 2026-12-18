@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Shipment Invoices</h2>
            <h5 class="text-muted">{{ $shipment->shipment_no }}</h5>
        </div>

        <a href="{{ route('shipments.edit', $shipment->id) }}"
           class="btn btn-outline-secondary">
            Back to Packing List
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $invoiceTypes = [
            'performa' => 'Performa Invoice',
            'bank' => 'Bank Invoice',
            'customer' => 'Customer Invoice',
        ];
    @endphp

    <div class="row g-4">

        @foreach($invoiceTypes as $type => $label)

            @php
                $invoice = $shipment->invoices->firstWhere('invoice_type', $type);
            @endphp

            <div class="col-md-4">
                <div class="card h-100 shadow-sm">

                    <div class="card-body">
                        <h5 class="card-title">{{ $label }}</h5>

                        @if($invoice)

                            <span class="badge bg-warning text-dark mb-3">
                                {{ ucfirst($invoice->status) }}
                            </span>

                            <p class="mb-1">
                                <strong>Invoice No:</strong>
                                {{ $invoice->invoice_no ?? 'Not assigned' }}
                            </p>

                            <p class="mb-1">
                                <strong>Date:</strong>
                                {{ $invoice->invoice_date?->format('d-m-Y') ?? 'Not assigned' }}
                            </p>

                            <p class="mb-3">
                                <strong>Products:</strong>
                                {{ $invoice->items->count() }}
                            </p>

                            <a href="{{ route('shipments.invoices.edit', [
                                $shipment->id,
                                $invoice->id
                            ]) }}" class="btn btn-primary w-100">
                                Open {{ $label }}
                            </a>

                        @else

                            <p class="text-muted">
                                This invoice has not been generated yet.
                            </p>

                        @endif

                    </div>
                </div>
            </div>

        @endforeach

    </div>

</div>
@endsection
