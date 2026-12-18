<!DOCTYPE html>

<style>
    /* SCREEN STYLING */
    body {
        background: #f5f6f8;
        font-family: Arial, sans-serif;
        color: #222;
    }

    .card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        border: 1px solid #ccc !important;
        padding: 10px;
        vertical-align: middle;
    }

    .table thead th {
        background: #f0f0f0 !important;
        font-weight: 700;
    }

    .po-item-image {
        width: 130px;
        height: 130px;
        object-fit: contain;
        display: block;
        margin: auto;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 4px;
    }

    .po-no-image {
        width: 130px;
        height: 130px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        color: #888;
        background: #f8f9fa;
        border: 1px dashed #ccc;
        border-radius: 6px;
        font-size: 11px;
    }

    /* PRINT STYLING */
    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    @media print {
        html, body {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            color: #000 !important;
            font-size: 11px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print { display: none !important; }

        .container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .card {
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .card-body { padding: 0 !important; }
        h2 { font-size: 23px !important; font-weight: 700 !important; }
        h4 { font-size: 17px !important; font-weight: 700 !important; }
        h6 { font-size: 12px !important; }
        p { margin-bottom: 5px !important; }

        .row { display: flex !important; flex-wrap: wrap !important; }
        .col-md-6 { width: 50% !important; flex: 0 0 50% !important; }
        .text-md-end { text-align: right !important; }
        .table-responsive { overflow: visible !important; }

        .table {
            width: 100% !important;
            table-layout: fixed;
            border-collapse: collapse !important;
            font-size: 9px !important;
        }

        .table th, .table td {
            border: 1px solid #777 !important;
            padding: 5px !important;
            overflow-wrap: anywhere;
            vertical-align: middle !important;
        }

        .table thead th, .table tfoot th { background: #f0f0f0 !important; }
        thead { display: table-header-group; }
        tfoot { display: table-row-group; }
        tr { break-inside: avoid; page-break-inside: avoid; }

        .po-item-image, .po-no-image {
            width: 95px !important;
            height: 95px !important;
            max-width: 100% !important;
        }

        .shadow-sm { box-shadow: none !important; }
        .mt-5 { margin-top: 30px !important; }
        .pt-4 { padding-top: 15px !important; }
    }
</style>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order {{ $purchaseOrder->po_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-light">

<x-app-navigation>
<div class="container py-5">

    <div class="d-flex justify-content-between mb-4 no-print">
        <a href="{{ route('purchase-orders.index') }}"
           class="btn btn-outline-secondary">Back to Purchase Orders</a>

        <button onclick="window.print()" class="btn btn-dark">
            Print / Save PDF
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold">LAUDABLE INTERNATIONAL</h2>
                <p class="mb-1">
                    RAJ HAMEED GILL ROAD, BARA PATHAR ROAD,<br>
                    CHRISTIAN TOWN, SIALKOT, PAKISTAN
                </p>
                <p>Phone: 052-4266214</p>
                <h4 class="mt-4">PURCHASE ORDER</h4>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Vendor Details</h6>
                    <p class="mb-1"><strong>{{ $purchaseOrder->vendor->name }}</strong></p>
                    <p class="mb-1">Phone: {{ $purchaseOrder->vendor->phone ?? '-' }}</p>
                    <p class="mb-1">Factory: {{ $purchaseOrder->vendor->factory_name ?? '-' }}</p>
                    <p>Address: {{ $purchaseOrder->vendor->address ?? '-' }}</p>
                </div>

                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><strong>Order No:</strong> {{ $purchaseOrder->order_no }}</p>
                    <p class="mb-1"><strong>PO No:</strong> {{ $purchaseOrder->po_no }}</p>
                    <p class="mb-1"><strong>Date:</strong> {{ $purchaseOrder->order_date->format('d M Y') }}</p>
                    <p class="mb-1">
                        <strong>Expected Delivery:</strong>
                        {{ $purchaseOrder->expected_delivery_date?->format('d M Y') ?? '-' }}
                    </p>
                    <p><strong>Status:</strong> {{ $purchaseOrder->status }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Item Description</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseOrder->items as $row)
                            <tr>
                                <td class="text-center">
                                    @if($row->image_path)
                                        <img
                                            src="{{ asset('storage/' . $row->image_path) }}"
                                            alt="{{ $row->item->item_code ?? 'PO item' }}"
                                            class="po-item-image"
                                        >
                                    @else
                                        <div class="po-no-image">No image</div>
                                    @endif
                                </td>
                                <td>{{ $row->item->item_code }}</td>
                                <td>{{ $row->item->description }}</td>
                                <td>{{ $row->description }}</td>
                                <td>{{ $row->quantity }}</td>
                                <td>{{ number_format($row->rate, 2) }}</td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-end">Grand Total</th>
                            <th>{{ number_format($purchaseOrder->items->sum('amount'), 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($purchaseOrder->notes)
                <div class="mt-4">
                    <strong>Notes:</strong>
                    <p>{{ $purchaseOrder->notes }}</p>
                </div>
            @endif

            <div class="row mt-5 pt-4">
                <div class="col-6">
                    ______________________<br>
                    Authorized By
                </div>
                <div class="col-6 text-end">
                    ______________________<br>
                    Supplier Signature
                </div>
            </div>

        </div>
    </div>

</div>

</x-app-navigation>
</body>
</html>
