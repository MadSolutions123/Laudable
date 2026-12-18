
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $goodsReceipt->grn_no }} | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .document {
            background: #fff;
            max-width: 1000px;
            margin: auto;
            padding: 35px;
            border: 1px solid #ddd;
        }

        .company-header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .company-header h2 {
            font-weight: 800;
            letter-spacing: 1px;
        }

        .company-header p {
            margin-bottom: 4px;
        }

        .table th,
        .table td {
            border: 1px solid #999 !important;
            padding: 9px;
        }

        .table thead th {
            background: #eee !important;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            html, body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 11px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .document {
                width: 100% !important;
                max-width: 100% !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
            }

            .row {
                display: flex !important;
                flex-wrap: wrap !important;
            }

            .col-md-6 {
                width: 50% !important;
                flex: 0 0 50% !important;
            }

            .text-md-end {
                text-align: right !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            .table {
                width: 100% !important;
                font-size: 10px !important;
            }

            .table th,
            .table td {
                padding: 6px !important;
                overflow-wrap: anywhere;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>


<body>
<x-app-navigation>
<div class="container py-4">

    <div class="d-flex justify-content-between mb-3 no-print">
        <a href="{{ route('goods-receipts.index') }}"
           class="btn btn-outline-secondary">
            Back to GRN List
        </a>

        <button onclick="window.print()"
                class="btn btn-dark">
            Print / Save PDF
        </button>
    </div>

    <div class="document">

        <div class="company-header">
            <h2>LAUDABLE INTERNATIONAL</h2>

            <p>
                RAJ HAMEED GILL ROAD, BARA PATHAR ROAD,
                CHRISTIAN TOWN, SIALKOT, PAKISTAN
            </p>

            <p>Phone: 052-4266214</p>

            <h4 class="fw-bold mt-4">
                GOODS RECEIVING NOTE
            </h4>
        </div>

        <div class="row mb-4">

            <div class="col-md-6">
                <h6 class="fw-bold">Supplier Details</h6>

                <p class="mb-1">
                    <strong>
                        {{ $goodsReceipt->purchaseOrder->vendor?->name }}
                    </strong>
                </p>

                <p class="mb-1">
                    Factory:
                    {{ $goodsReceipt->purchaseOrder->vendor?->factory_name ?? '-' }}
                </p>

                <p class="mb-1">
                    Phone:
                    {{ $goodsReceipt->purchaseOrder->vendor?->phone ?? '-' }}
                </p>

                <p>
                    Address:
                    {{ $goodsReceipt->purchaseOrder->vendor?->address ?? '-' }}
                </p>
            </div>

            <div class="col-md-6 text-md-end">
                <p class="mb-1">
                    <strong>GRN No:</strong>
                    {{ $goodsReceipt->grn_no }}
                </p>

                <p class="mb-1">
                    <strong>PO No:</strong>
                    {{ $goodsReceipt->purchaseOrder->po_no }}
                </p>

                <p class="mb-1">
                    <strong>Receipt Date:</strong>
                    {{ $goodsReceipt->receipt_date->format('d M Y') }}
                </p>

                <p class="mb-1">
                    <strong>Delivery Challan:</strong>
                    {{ $goodsReceipt->delivery_challan_no ?? '-' }}
                </p>

                <p>
                    <strong>Received By:</strong>
                    {{ $goodsReceipt->received_by ?? '-' }}
                </p>
            </div>

        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Received</th>
                        <th>Accepted</th>
                        <th>Faulty</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($goodsReceipt->items as $row)
                        <tr>
                            <td>
                                {{ $row->purchaseOrderItem?->item?->item_code }}
                            </td>

                            <td>
                                {{ $row->purchaseOrderItem?->item?->description }}
                            </td>

                            <td>{{ $row->received_qty }}</td>
                            <td>{{ $row->accepted_qty }}</td>
                            <td>{{ $row->faulty_qty }}</td>
                            <td>{{ $row->remarks ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2" class="text-end">
                            Total
                        </td>

                        <td>
                            {{ $goodsReceipt->items->sum('received_qty') }}
                        </td>

                        <td>
                            {{ $goodsReceipt->items->sum('accepted_qty') }}
                        </td>

                        <td>
                            {{ $goodsReceipt->items->sum('faulty_qty') }}
                        </td>

                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($goodsReceipt->remarks)
            <div class="mt-4">
                <strong>General Remarks:</strong>
                <p>{{ $goodsReceipt->remarks }}</p>
            </div>
        @endif

        <div class="row mt-5 pt-4">
            <div class="col-md-6">
                __________________________
                <br>
                Received By
            </div>

            <div class="col-md-6 text-md-end">
                __________________________
                <br>
                Checked / Approved By
            </div>
        </div>

    </div>

</div>
<x-app-navigation>
</body>
</html>
