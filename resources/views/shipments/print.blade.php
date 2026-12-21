<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing List - {{ $shipment->shipment_no }}</title>
</head>
<body style="margin:0;padding:18px;background:#e9ecef;color:#111;font-family:'Times New Roman',Times,serif;">

<div id="print-toolbar" style="max-width:1100px;margin:0 auto 16px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
    <div style="font-size:14px;"><strong>Packing List:</strong> {{ $shipment->shipment_no }} — {{ $pages->count() }} page(s), maximum 20 product rows per page</div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" onclick="window.print()" style="border:0;border-radius:5px;padding:10px 16px;color:#fff;background:#173b66;font-weight:bold;cursor:pointer;">Print Complete Packing List</button>
        @foreach($pages as $pageIndex => $pageItems)
            <button type="button" onclick="printPackingPage({{ $pageIndex + 1 }})" style="border:0;border-radius:5px;padding:10px 16px;color:#fff;background:#495057;font-weight:bold;cursor:pointer;">Print Page {{ $pageIndex + 1 }}</button>
        @endforeach
    </div>
</div>

@php
    $runningQuantity = 0;
    $runningCartons = 0;
@endphp

@forelse($pages as $pageIndex => $pageItems)
    @php
        $broughtForwardQuantity = $runningQuantity;
        $broughtForwardCartons = $runningCartons;
        $pageQuantity = $pageItems->sum('quantity');
        $pageCartons = $pageItems->sum('total_cartons');
        $pageNumber = $pageIndex + 1;
        $totalPages = $pages->count();
        $runningQuantity += $pageQuantity;
        $runningCartons += $pageCartons;
    @endphp

    <div id="packing-page-{{ $pageNumber }}" class="packing-page" style="width:760px;min-height:1040px;margin:0 auto 20px;padding:24px 26px;background:#fff;box-sizing:border-box;box-shadow:0 2px 12px rgba(0,0,0,.14);page-break-after:always;">

        <div style="text-align:center;font-family:'Times New Roman',Times,serif;font-size:21px;font-weight:800;letter-spacing:1.2px;border:1px solid #111;border-bottom:0;padding:5px 4px 2px;margin:0;">LAUDABLE INTERNATIONAL</div>

        <div style="text-align:center;font-size:10px;font-weight:600;border-left:1px solid #111;border-right:1px solid #111;padding:2px 4px 4px;margin-bottom:0;">
            RAJ HAMEED GILL ROAD, BARA PATHAR, CHRISTIAN TOWN, SIALKOT PAKISTAN
        </div>

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;margin:0 0 12px;font-size:11px;font-weight:600;">
            <tr>
                <td style="width:50%;border:1px solid #222;padding:5px 3px;">Banks: HABIB BANK LTD. PARIS ROAD BRANCH, SIALKOT.</td>
                <td style="width:50%;border:1px solid #222;padding:5px 3px;text-align:right;">BANK AL-HABIB, PARIS ROAD BRANCH, SIALKOT.</td>
            </tr>
        </table>

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;margin:0 0 5px;font-family:'Times New Roman',Times,serif;">
            <tr>
                <td style="width:34%;font-size:10px;font-weight:bold;vertical-align:middle;border:1px solid #222;padding:7px 5px;">Invoice Number: {{ $shipment->invoice_no ?: '________________' }}</td>
                <td style="width:32%;text-align:center;font-size:18px;font-weight:800;letter-spacing:1px;vertical-align:middle;border:1px solid #222;padding:7px 5px;">PACKING LIST</td>
                <td style="width:34%;text-align:right;font-size:10px;font-weight:bold;vertical-align:middle;border:1px solid #222;padding:7px 5px;">DESTINATION: {{ $shipment->destination ?: '________________' }}</td>
            </tr>
        </table>

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;margin:0 0 4px;font-size:10px;">
            <tr>
                <td style="width:34%;padding:4px 5px;border:1px solid #222;"><strong>DATED:</strong> {{ $shipment->invoice_date ? \Illuminate\Support\Carbon::parse($shipment->invoice_date)->format('d-m-Y') : '________________' }}</td>
                <td style="width:32%;padding:4px 5px;text-align:center;border:1px solid #222;"></td>
                <td style="width:34%;padding:4px 5px;text-align:right;border:1px solid #222;"><strong>Page:</strong> {{ $pageNumber }} of {{ $totalPages }}</td>
            </tr>
            <tr>
                <td style="padding:4px 5px;border:1px solid #222;"><strong>A.W.B. No.:</strong> {{ $shipment->awb_no ?: '________________' }}</td>
                <td style="padding:4px 5px;text-align:center;border:1px solid #222;"></td>
                <td style="padding:4px 5px;text-align:right;border:1px solid #222;"><strong>DATED:</strong> {{ $shipment->awb_date ? \Illuminate\Support\Carbon::parse($shipment->awb_date)->format('d-m-Y') : '________________' }}</td>
            </tr>
        </table>

        <table style="width:100%;border-collapse:collapse;table-layout:fixed;margin-top:10px;font-family:'Times New Roman',Times,serif;table-layout:fixed;width:100%;">
            <colgroup>
                <col style="width:7%;">
                <col style="width:8%;">
                <col style="width:5%;">
                <col style="width:20%;">
                <col style="width:32%;">
                <col style="width:16%;">
                <col style="width:12%;">
            </colgroup>
            <thead>
                <tr>
                    <th style="width:7%;border:1px solid #222;padding:8px 5px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Lot No.</th>
                    <th style="width:8%;border:1px solid #222;padding:5px 1px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Model No.</th>
                    <th style="width:5%;border:1px solid #222;padding:5px 1px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Qty</th>
                    <th style="width:20%;border:1px solid #222;padding:5px 2px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Category</th>
                    <th style="width:32%;border:1px solid #222;padding:5px 2px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Description</th>
                    <th style="width:16%;border:1px solid #222;padding:5px 1px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Carton No.</th>
                    <th style="width:12%;border:1px solid #222;padding:5px 2px;background:#ededed;text-align:center;font-size:13px;font-weight:bold;">Number of Cartons</th>
                </tr>
            </thead>
            <tbody>
                @if($pageIndex > 0)
                    <tr>
                        <td colspan="2" style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:left; background:#e8eef5;">BF Quantity</td>
                        <td style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:center;background:#e8eef5;">{{ rtrim(rtrim(number_format((float)$broughtForwardQuantity,2,'.',''),'0'),'.') }}</td>
                        <td colspan="3" style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;background:#e8eef5;"></td>
                        <td style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:center;background:#e8eef5;">{{ rtrim(rtrim(number_format((float)$broughtForwardCartons,2,'.',''),'0'),'.') }}</td>
                    </tr>
                @endif
                @foreach($pageItems as $line)
                    <tr>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;">{{ $line->lot_no }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;">{{ $line->item?->item_code ?? $line->item?->code ?? '' }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;text-align:center;">{{ rtrim(rtrim(number_format((float)$line->quantity,2,'.',''),'0'),'.') }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;">{{ $line->category ?: $line->item?->category }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;">{{ $line->description }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;text-align:center;">{{ $line->carton_no }}</td>
                        <td style="border:1px solid #222;padding:4px 3px;font-size:13px;font-weight:bold;text-align:center;">{{ $line->total_cartons !== null ? rtrim(rtrim(number_format((float)$line->total_cartons,2,'.',''),'0'),'.') : '' }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="2" style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:right;background:#e8eef5;">Total Quantity</td>
                    <td style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:center;background:#e8eef5;">{{ rtrim(rtrim(number_format((float)$runningQuantity,2,'.',''),'0'),'.') }}</td>
                    <td colspan="3" style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:right;background:#e8eef5;">Total Cartons</td>
                    <td style="border:1px solid #222;padding:5px 3px;font-size:13px;font-weight:bold;text-align:center;background:#e8eef5;">{{ rtrim(rtrim(number_format((float)$runningCartons,2,'.',''),'0'),'.') }}</td>
                </tr>
            </tbody>
        </table>

    </div>
@empty
    <div style="text-align:center;padding:40px;background:#fff;">No Packing List items have been saved for this shipment.</div>
@endforelse

<script>
function printPackingPage(pageNumber) {
    const pages = document.querySelectorAll('.packing-page');
    const toolbar = document.getElementById('print-toolbar');

    pages.forEach(function(page) {
        page.dataset.originalDisplay = page.style.display;
        page.style.display = page.id === 'packing-page-' + pageNumber ? 'block' : 'none';
    });

    toolbar.style.display = 'none';

    window.onafterprint = function() {
        pages.forEach(function(page) {
            page.style.display = page.dataset.originalDisplay || '';
            delete page.dataset.originalDisplay;
        });
        toolbar.style.display = 'flex';
        window.onafterprint = null;
    };

    window.print();
}
</script>

<style>
@page { size: A4 portrait; margin: 8mm; }
@media print {
 html, body { width:100% !important; margin:0 !important; padding:0 !important; background:#fff !important; }
 #print-toolbar { display:none !important; }
 .packing-page { width:194mm !important; height:281mm !important; min-height:281mm !important; max-height:281mm !important; margin:0 !important; padding:2mm !important; box-sizing:border-box !important; overflow:hidden !important; box-shadow:none !important; page-break-inside:avoid !important; break-inside:avoid !important; page-break-after:always !important; break-after:page !important; }
 .packing-page:last-of-type { page-break-after:auto !important; break-after:auto !important; }
 .packing-page table { width:100% !important; table-layout:fixed !important; border-collapse:collapse !important; }
 .packing-page table tr { page-break-inside:avoid !important; break-inside:avoid !important; }
 .packing-page table:nth-of-type(4) th { padding:3px 2px !important; font-size:13px !important; font-weight:bold !important; line-height:1.15 !important; }
 .packing-page table:nth-of-type(4) tbody td { padding:3px 2px !important; font-size:13px !important; font-weight:bold !important; line-height:1.15 !important; vertical-align:middle !important; overflow-wrap:anywhere !important; word-break:break-word !important; }
}
</style>

</body>
</html>
