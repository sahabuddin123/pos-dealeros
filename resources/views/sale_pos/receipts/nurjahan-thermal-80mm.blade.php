@php
    $meta = \App\Support\NurjahanReceiptHelper::meta($receipt_details);
    $lines = $receipt_details->lines ?? [];
@endphp
@include('sale_pos.receipts.partial.nurjahan_fonts')
<style type="text/css">
.nj-pos80 {
    font-family: 'Hind Siliguri', 'Noto Sans Bengali', Arial, sans-serif;
    width: 100%;
    max-width: 302px;
    margin: 0 auto;
    padding: 8px 10px 12px;
    background: #FFFFFF;
    color: #000000;
    font-size: 11px;
    line-height: 1.32;
    font-variant-numeric: tabular-nums;
    box-sizing: border-box;
    overflow: hidden;
}
.nj-pos80 * { box-sizing: border-box; }
.nj-pos80-ctr { text-align: center; }
.nj-pos80-title {
    font-size: 16px;
    font-weight: 700;
    line-height: 1.15;
    margin: 2px 0;
}
.nj-pos80-pill {
    display: inline-block;
    background: #000000;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 12px;
    border-radius: 999px;
    margin: 4px 0;
}
.nj-pos80-dash {
    border-top: 1px dashed #000000;
    margin: 5px 0;
}
.nj-pos80-kv {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 6px;
    font-size: 10.5px;
}
.nj-pos80-item-head {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #000000;
    border-bottom: 1px solid #000000;
    padding: 3px 0;
    font-size: 10.5px;
    font-weight: 700;
    margin-top: 4px;
}
.nj-pos80-item {
    padding: 4px 0;
    border-bottom: 1px dotted #666666;
}
.nj-pos80-item-name {
    font-weight: 700;
    font-size: 11px;
    word-break: break-word;
}
.nj-pos80-item-sub {
    font-size: 9.5px;
    color: #222222;
}
.nj-pos80-item-calc {
    display: flex;
    justify-content: space-between;
    font-size: 10.5px;
    margin-top: 1px;
}
.nj-pos80-tot {
    width: 100%;
    border-collapse: collapse;
    margin-top: 4px;
}
.nj-pos80-tot td {
    padding: 2px 0;
    font-size: 11px;
}
.nj-pos80-tot td:last-child {
    text-align: right;
    font-weight: 700;
    white-space: nowrap;
}
.nj-pos80-duebox {
    border: 1.5px solid #000000;
    padding: 4px 6px;
    margin: 5px 0;
    display: flex;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
}
@media print {
    @page { size: 80mm auto; margin: 2mm; }
    .nj-pos80 { width: 72mm; max-width: 72mm; padding: 2px 4px; }
    .nj-pos80-pill {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

<div class="nj-pos80">
    <div class="nj-pos80-ctr">
        <div style="font-size:9.5px; font-weight:600;">বিসমিল্লাহির রাহমানির রাহীম</div>
        @if(!empty($receipt_details->logo))
            <img src="{{ $receipt_details->logo }}" alt="Logo" style="max-height:42px; width:auto; margin:2px auto;"><br>
        @endif
        <div class="nj-pos80-title">{{ $meta['title'] }}</div>
        <div style="font-size:10.5px; font-weight:700;">{{ $meta['proprietor'] }}</div>
        <div style="font-size:10px;">{{ $meta['address'] }}</div>
        <div style="font-size:10px; font-weight:600;">মোবাইল: {{ $meta['phones'] }}</div>
        <div><span class="nj-pos80-pill">{{ $meta['heading'] }}</span></div>
    </div>

    <div class="nj-pos80-dash"></div>
    <div class="nj-pos80-kv">
        <span><strong>নং:</strong> {{ $receipt_details->invoice_no }}</span>
        <span><strong>তারিখ:</strong> {{ $receipt_details->invoice_date }}</span>
    </div>
    <div class="nj-pos80-kv" style="margin-top:2px;">
        <span><strong>ক্রেতা:</strong> {{ $meta['customer_name'] }}</span>
        @if(!empty($receipt_details->customer_mobile))
            <span>{{ $receipt_details->customer_mobile }}</span>
        @endif
    </div>
    @if(!empty($receipt_details->sales_person))
        <div style="font-size:10px;"><strong>ক্যাশিয়ার:</strong> {{ $receipt_details->sales_person }}</div>
    @endif

    <div class="nj-pos80-item-head">
        <span>পণ্যের বিবরণ / পরিমাণ × দর</span>
        <span>মোট টাকা</span>
    </div>

    @forelse($lines as $idx => $line)
        <div class="nj-pos80-item">
            <div class="nj-pos80-item-name">{{ $idx + 1 }}. {{ $line['name'] ?? '' }} {{ $line['variation'] ?? '' }}</div>
            @if(!empty($line['sub_sku']) || !empty($line['lot_number']) || !empty($line['product_expiry']))
                <div class="nj-pos80-item-sub">
                    @if(!empty($line['sub_sku'])){{ $line['sub_sku'] }}@endif
                    @if(!empty($line['lot_number'])) · ব্যাচ:{{ $line['lot_number'] }}@endif
                    @if(!empty($line['product_expiry'])) · মেয়াদ:{{ $line['product_expiry'] }}@endif
                </div>
            @endif
            <div class="nj-pos80-item-calc">
                <span>
                    {{ $line['quantity'] ?? '' }} {{ $line['units'] ?? '' }} × {{ $line['unit_price_before_discount'] ?? ($line['unit_price_inc_tax'] ?? '') }}
                    @if(!empty($line['total_line_discount']) && $line['total_line_discount'] !== '0.00' && $line['total_line_discount'] !== '৳ 0.00')
                        <small>(-{{ $line['total_line_discount'] }})</small>
                    @endif
                </span>
                <strong>{{ $line['line_total'] ?? '' }}</strong>
            </div>
        </div>
    @empty
        <div class="nj-pos80-ctr" style="padding:6px 0;">কোনো পণ্য নেই</div>
    @endforelse

    <table class="nj-pos80-tot">
        @if(!empty($receipt_details->subtotal) && !empty($receipt_details->discount))
            <tr>
                <td>উপমোট</td>
                <td>{{ $receipt_details->subtotal }}</td>
            </tr>
            <tr>
                <td>ছাড়</td>
                <td>(-) {{ $receipt_details->discount }}</td>
            </tr>
        @endif
        <tr style="border-top:1px solid #000;">
            <td><strong>সর্বমোট বিল</strong></td>
            <td><strong>{{ $receipt_details->total ?? '' }}</strong></td>
        </tr>
        <tr>
            <td>জমা (অগ্রীম)</td>
            <td>{{ !empty($receipt_details->total_paid) ? $receipt_details->total_paid : '৳0.00' }}</td>
        </tr>
        @if(!empty($receipt_details->payments))
            @foreach($receipt_details->payments as $pay)
                <tr>
                    <td style="font-size:10px; color:#222;">· {{ $pay['method'] }}</td>
                    <td style="font-size:10px;">{{ $pay['amount'] }}</td>
                </tr>
            @endforeach
        @endif
    </table>

    <div class="nj-pos80-duebox">
        <span>বাকী টাকা</span>
        <span>{{ !empty($receipt_details->total_due) ? $receipt_details->total_due : '৳0.00' }}</span>
    </div>

    @if(!empty($receipt_details->all_due))
        <div class="nj-pos80-kv">
            <span><strong>সর্বমোট বকেয়া:</strong></span>
            <span><strong>{{ $receipt_details->all_due }}</strong></span>
        </div>
    @endif

    <div style="font-size:10px; margin-top:3px;">
        <strong>কথায়:</strong> {{ $meta['in_words'] }}
    </div>

    <div class="nj-pos80-dash"></div>
    <div class="nj-pos80-ctr">
        @if(!empty($receipt_details->show_barcode))
            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($receipt_details->invoice_no, 'C128', 1.2, 22, [0, 0, 0], false) }}" alt="Barcode" style="margin-bottom:4px; max-width:100%;"><br>
        @endif
        @if(!empty($receipt_details->show_qr_code) && !empty($receipt_details->qr_code_text))
            <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 2.0, 2.0, [0, 0, 0]) }}" alt="QR" style="margin-bottom:4px;"><br>
        @endif
        <div style="font-weight:700; font-size:11px;">ধন্যবাদ, আবার আসবেন!</div>
        <div style="font-size:9px; margin-top:2px;">
            পরিবেশক: ACI · Bayer · Petrochem · Setu · Ispahani · ACME
        </div>
        @if(!empty($receipt_details->footer_text))
            <div style="font-size:9px; margin-top:3px;">{!! $receipt_details->footer_text !!}</div>
        @endif
    </div>
</div>
