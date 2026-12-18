<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>{{ ucfirst($invoice->invoice_type) }} Invoice - {{ $invoice->invoice_no }}</title>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        padding: 18px;
        background: #eeeeee;
        color: #000;
        font-family: "Times New Roman", Times, serif;
    }
    #print-tools {
        width: 210mm;
        margin: 0 auto 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: Arial, sans-serif;
    }
    #print-tools button {
        padding: 8px 17px;
        border: 0;
        background: #173b66;
        color: #fff;
        cursor: pointer;
        font-weight: bold;
    }
    .invoice-sheet {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto 20px;
        padding: 0;
        background: #fff;
        box-shadow: 0 2px 12px #bbb;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .header-table td,
    .products-table th,
    .products-table td {
        border: 1px solid #000;
    }
    .header-table,
    .header-table td,
    .products-table,
    .products-table th,
    .products-table td,
    .products-table tfoot td {
        color: #000000;
    }
    .company-name {
        text-align: center;
        font-size: 54px;
        line-height: .88;
        font-weight: bold;
        padding: 4px 2px 0;
        border-bottom: 0 !important;
    }
    .company-international {
        text-align: center;
        font-size: 21px;
        line-height: 1;
        font-weight: bold;
        padding: 0 2px 3px;
        border-top: 0 !important;
        border-bottom: 0 !important;
    }
    .company-address {
        text-align: center;
        font-family: Arial, sans-serif;
        font-size: 10px;
        padding: 2px 3px 3px;
    }
    .bank-row td {
        font-family: Arial, sans-serif;
        font-size: 10px;
        padding: 3px 4px;
        white-space: nowrap;
    }
    .meta-row td {
        font-family: Arial, sans-serif;
        font-size: 11px;
        padding: 3px 6px;
        height: 21px;
    }
    .section-labels td {
        text-align: center;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
        padding: 2px 4px;
        height: 21px;
    }
    .goods-row td {
        height: 58px;
        vertical-align: middle;
        padding: 5px 7px;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
    }
    .goods-customer {
        text-align: center;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }
    .commercial-title {
        text-align: center;
        font-size: 14px !important;
    }
    .awb-row td {
        text-align: center;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
        height: 21px;
        padding: 2px 4px;
    }
    .terms-row td {
        text-align: center;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
        height: 21px;
        padding: 2px 4px;
    }
    .made-row td {
        text-align: center;
        font-family: Arial, sans-serif;
        font-size: 13px;
        font-weight: bold;
        height: 23px;
        padding: 3px;
    }
    .products-table {
        margin-top: 0;
    }
    .products-table th {
        background: #ffffff;
        color: #000000;
        text-align: center;
        padding: 6px 4px;
        font-family: Arial, sans-serif;
        font-size: 11px;
    }
    .products-table td {
        padding: 6px 5px;
        color: #000000;
        font-size: 11px;
        vertical-align: top;
    }
    .description-cell { overflow-wrap: anywhere; text-align:center;}
    .numeric-cell { text-align: center; }
    .amount-cell { text-align: right; }
    .total-row td {
        font-weight: bold;
        font-size: 11px;
        padding: 7px 5px;
    }
    .remarks {
        border: 1px solid #000;
        border-top: 0;
        padding: 6px;
        font-size: 10px;
    }
@page { size: A4 portrait; margin: 8mm; }
    @media print {
        body { margin: 0 !important; padding: 0 !important; background: #fff !important; }
        #print-tools { display: none !important; }
        .invoice-sheet {
            width: 100% !important;
            min-height: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
        }
    }
</style>
</head>
<body>
<div id="print-tools">
    <strong>{{ strtoupper($invoice->invoice_type) }} INVOICE — {{ $shipment->shipment_no }}</strong>
    <button onclick="window.print()">Print Invoice</button>
</div>

<div class="invoice-sheet">
    <table class="header-table">
        <colgroup>
            <col style="width:50%">
            <col style="width:50%">
        </colgroup>
        <tr>
            <td colspan="2" class="company-name">LAUDABLE</td>
        </tr>
        <tr>
            <td colspan="2" class="company-international">INTERNATIONAL</td>
        </tr>
        <tr>
            <td colspan="2" class="company-address">RAJ HAMEED GILL ROAD, BARA PATHAR, CHRISTIAN TOWN, SIALKOT PAKISTAN</td>
        </tr>
        <tr class="bank-row">
            <td>Banks: HABIB BANK LTD. PARIS ROAD BRANCH, SIALKOT.</td>
            <td>Bank AL-HABIB, PARIS ROAD, SIALKOT</td>
        </tr>
        <tr class="meta-row">
            <td><strong>INV.</strong> &nbsp; {{ $invoice->invoice_no }}</td>
            <td><strong>F.I.NO.</strong> &nbsp; {{ $invoice->fi_no }}</td>
        </tr>
        <tr class="meta-row">
            <td><strong>DATED.</strong> &nbsp; {{ $invoice->invoice_date ? \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d.m.Y') : '' }}</td>
            <td></td>
        </tr>
        <tr class="section-labels">
            <td>GOODS ADDRESSED TO:</td>
            <td>GOODS ADDRESSED TO:</td>
        </tr>
        <tr class="goods-row">
            <td class="goods-customer">
                {{ $invoice->customer_name }}<br>
                {{ $invoice->customer_address }}
            </td>
            <td class="commercial-title">
                @switch($invoice->invoice_type)
                    @case('performa') PERFORMA INVOICE @break
                    @case('bank') BANK INVOICE @break
                    @case('customer') CUSTOMER INVOICE @break
                    @default INVOICE
                @endswitch
            </td>
        </tr>
        <tr class="awb-row">
            <td>A.W.B.NO. {{ $invoice->awb_no }}</td>
            <td>Destination</td>
        </tr>
        <tr class="awb-row">
            <td>DATED. {{ $invoice->awb_date ? \Illuminate\Support\Carbon::parse($invoice->awb_date)->format('d.m.Y') : '' }}</td>
            <td>{{ $invoice->destination }}</td>
        </tr>
        <tr class="terms-row">
            <td>H/S.CODE. 9018.9090</td>
            <td>PAYMENT TERMS</td>
        </tr>
        <tr class="terms-row">
            <td style="white-space:pre-line;">{{ $invoice->additional_info }}</td>
            <td>{{ $invoice->payment_terms }}</td>
        </tr>
        <tr class="made-row">
            <td colspan="2">Made by Stainless Steel</td>
        </tr>
    </table>

    <table class="products-table">
        <thead>
            <tr>
                <th style="width:55%">DESCRIPTION</th>
                <th style="width:13%">TOTAL PCS</th>
                <th style="width:15%">EACH USD</th>
                <th style="width:17%">TOTAL USD</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->items as $line)
                <tr>
                    <td class="description-cell">
                        <strong>{{ strtoupper($line->category) }}</strong>
                        @if($line->product_code)
                            @php
                                $productCodes = preg_split('/[\\r\\n,]+/', (string) $line->product_code);
                                $productCodes = array_values(array_unique(array_filter(array_map('trim', $productCodes))));
                            @endphp
                            <div style="margin-top:3px;"><strong>Codes:</strong> {{ implode(', ', $productCodes) }}</div>
                        @endif
                        @if($line->lot_no)
                            <div style="margin-top:3px;"><strong>LOT NO:</strong> {{ $line->lot_no }}</div>
                        @endif
                        
                    </td>
                    <td class="numeric-cell">{{ number_format((float) $line->quantity, 0) }}</td>
                    <td class="amount-cell">{{ number_format((float) $line->unit_price, 6) }}</td>
                    <td class="amount-cell">{{ number_format((float) $line->line_total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:12px;">No invoice categories found.</td>
                </tr>
            @endforelse
        </tbody>
        @php
            $grandTotal = (float) $invoice->items->sum('line_total');
            $totalQuantity = (float) $invoice->items->sum('quantity');
            $currencyCode = strtoupper($invoice->currency ?: 'USD');

            $numberToWords = function (int $number) use (&$numberToWords): string {
                $ones = [
                    0 => 'ZERO', 1 => 'ONE', 2 => 'TWO', 3 => 'THREE', 4 => 'FOUR',
                    5 => 'FIVE', 6 => 'SIX', 7 => 'SEVEN', 8 => 'EIGHT', 9 => 'NINE',
                    10 => 'TEN', 11 => 'ELEVEN', 12 => 'TWELVE', 13 => 'THIRTEEN',
                    14 => 'FOURTEEN', 15 => 'FIFTEEN', 16 => 'SIXTEEN',
                    17 => 'SEVENTEEN', 18 => 'EIGHTEEN', 19 => 'NINETEEN'
                ];
                $tens = [
                    2 => 'TWENTY', 3 => 'THIRTY', 4 => 'FORTY', 5 => 'FIFTY',
                    6 => 'SIXTY', 7 => 'SEVENTY', 8 => 'EIGHTY', 9 => 'NINETY'
                ];

                if ($number < 20) return $ones[$number];
                if ($number < 100) {
                    return $tens[intdiv($number, 10)] . (($number % 10) ? ' ' . $ones[$number % 10] : '');
                }
                if ($number < 1000) {
                    return $ones[intdiv($number, 100)] . ' HUNDRED' .
                        (($number % 100) ? ' ' . $numberToWords($number % 100) : '');
                }
                foreach ([1000000000 => 'BILLION', 1000000 => 'MILLION', 1000 => 'THOUSAND'] as $value => $label) {
                    if ($number >= $value) {
                        return $numberToWords(intdiv($number, $value)) . ' ' . $label .
                            (($number % $value) ? ' ' . $numberToWords($number % $value) : '');
                    }
                }
                return (string) $number;
            };

            $wholeAmount = (int) floor($grandTotal);
            $centsAmount = (int) round(($grandTotal - $wholeAmount) * 100);
            if ($centsAmount === 100) {
                $wholeAmount++;
                $centsAmount = 0;
            }

            $amountInWords = $currencyCode . '. ' . $numberToWords($wholeAmount);
            if ($centsAmount > 0) {
                $amountInWords .= ' AND ' . $numberToWords($centsAmount) . ' CENTS';
            }
            $amountInWords .= ' ONLY';
        @endphp
        <tfoot>
            <tr class="total-row">
                <td style="width:55%;text-align:right;">TOTAL VALUE C &amp; F BY AIR</td>
                <td class="numeric-cell">{{ number_format($totalQuantity, 0) }}</td>
                <td class="numeric-cell">{{ $currencyCode }}</td>
                <td class="amount-cell">{{ number_format($grandTotal, 2) }}</td>
            </tr>
            <tr>
                <td colspan="4" style="border:1px solid #000;padding:6px 5px;text-align:left;font-family:Arial,sans-serif;font-size:10px;font-weight:bold;text-transform:uppercase;">
                    {{ $amountInWords }}
                </td>
            </tr>
            <tr>
                <td colspan="4" style="border:1px solid #000;padding:5px;text-align:center;font-family:Arial,sans-serif;font-size:10px;">
                    CERTIFIED IS TRUE &amp; CORRECT.
                </td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->remarks)
        <div class="remarks"><strong>Remarks:</strong> {{ $invoice->remarks }}</div>
    @endif
</div>
</body>
</html>
