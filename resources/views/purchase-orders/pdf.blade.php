<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order {{ $purchaseOrder->po_no }}</title>

    <style>
        @page { size: A4 portrait; margin: 12mm; }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            font-size: 10px;
        }

        .header { text-align: center; margin-bottom: 22px; }
        .company-name { font-size: 22px; font-weight: bold; margin-bottom: 8px; }
        .company-address { font-size: 9px; line-height: 1.6; }
        .po-title { font-size: 18px; font-weight: bold; margin-top: 20px; }

        .details { width: 100%; margin-top: 18px; margin-bottom: 18px; }
        .details td { width: 50%; vertical-align: top; line-height: 1.8; }
        .right { text-align: right; }
        .section-title { font-weight: bold; font-size: 11px; margin-bottom: 6px; }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            table-layout: fixed;
        }

        .items th, .items td {
            border: 1px solid #777;
            padding: 5px 4px;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .items th { background-color: #eeeeee; font-weight: bold; }
        .items .number { text-align: right; }
        .item-image { width: 92px; height: 92px; object-fit: contain; }
        .no-image { color: #888; font-size: 9px; text-align: center; }
        .grand-total { background-color: #eeeeee; font-weight: bold; }
        .notes { margin-top: 18px; line-height: 1.6; }
        .signatures { width: 100%; margin-top: 55px; }
        .signatures td { width: 50%; vertical-align: top; }
        .signature-right { text-align: right; }
        .signature-line {
            display: inline-block;
            width: 145px;
            border-top: 1px solid #222;
            padding-top: 7px;
        }
        tr { page-break-inside: avoid; }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-name">LAUDABLE INTERNATIONAL</div>
        <div class="company-address">
            RAJ HAMEED GILL ROAD, BARA PATHAR ROAD,<br>
            CHRISTIAN TOWN, SIALKOT, PAKISTAN<br>
            Phone: 052-4266214
        </div>
        <div class="po-title">PURCHASE ORDER</div>
    </div>

    <hr>

    <table class="details">
        <tr>
            <td>
                <div class="section-title">Vendor Details</div>
                <strong>{{ $purchaseOrder->vendor->name }}</strong><br>
                Phone: {{ $purchaseOrder->vendor->phone ?? '-' }}<br>
                Factory: {{ $purchaseOrder->vendor->factory_name ?? '-' }}<br>
                Address: {{ $purchaseOrder->vendor->address ?? '-' }}
            </td>

            <td class="right">
                <strong>Order No:</strong> {{ $purchaseOrder->order_no }}<br>
                <strong>PO No:</strong> {{ $purchaseOrder->po_no }}<br>
                <strong>Date:</strong> {{ $purchaseOrder->order_date->format('d M Y') }}<br>
                <strong>Expected Delivery:</strong>
                {{ $purchaseOrder->expected_delivery_date?->format('d M Y') ?? '-' }}<br>
                <strong>Status:</strong> {{ $purchaseOrder->status }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 18%;">Image</th>
                <th style="width: 12%;">Item Code</th>
                <th style="width: 16%;">Item Name</th>
                <th style="width: 24%;">Item Description</th>
                <th style="width: 8%;" class="number">Qty</th>
                <th style="width: 10%;" class="number">Rate</th>
                <th style="width: 12%;" class="number">Amount</th>
            </tr>
        </thead>

        <tbody>
            @foreach($purchaseOrder->items as $row)
                <tr>
                    <td style="text-align: center;">
                        @if($row->image_path)
                            @php
                                $imageFullPath = public_path('storage/' . $row->image_path);
                            @endphp

                            @if(file_exists($imageFullPath))
                                <img src="{{ $imageFullPath }}" class="item-image" alt="Item image">
                            @else
                                <span class="no-image">Image unavailable</span>
                            @endif
                        @else
                            <span class="no-image">No image</span>
                        @endif
                    </td>
                    <td>{{ $row->item->item_code }}</td>
                    <td>{{ $row->item->description }}</td>
                    <td>{{ $row->description }}</td>
                    <td class="number">{{ $row->quantity }}</td>
                    <td class="number">{{ number_format($row->rate, 2) }}</td>
                    <td class="number">{{ number_format($row->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="grand-total">
                <td colspan="6" class="number">Grand Total</td>
                <td class="number">{{ number_format($purchaseOrder->items->sum('amount'), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($purchaseOrder->notes)
        <div class="notes">
            <strong>Notes:</strong><br>
            {{ $purchaseOrder->notes }}
        </div>
    @endif

    <table class="signatures">
        <tr>
            <td><span class="signature-line">Authorized By</span></td>
            <td class="signature-right"><span class="signature-line">Supplier Signature</span></td>
        </tr>
    </table>
</body>
</html>
